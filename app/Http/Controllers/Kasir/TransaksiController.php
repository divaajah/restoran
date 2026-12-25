<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\DetailTransaksi;
use App\Models\Menu;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class TransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $query = Transaksi::query()->with('user')->orderByDesc('tanggal_transaksi');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_transaksi', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q) use ($search) {
                      $q->where('nama', 'like', "%{$search}%");
                  });
            });
        }

        $transaksis = $query->paginate(15)->withQueryString();

        return view('transaksi.index', compact('transaksis'));
    }

    public function export(Request $request): Response
    {
        $query = Transaksi::query()->with('user')->orderByDesc('tanggal_transaksi');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_transaksi', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q) use ($search) {
                      $q->where('nama', 'like', "%{$search}%");
                  });
            });
        }

        $transaksis = $query->get();
        
        $data = [
            'transaksis' => $transaksis,
            'request' => $request,
            'generatedAt' => now(),
            'generatedBy' => Auth::user()->nama,
        ];

        $pdf = Pdf::loadView('laporan.pdf.transaksi', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-transaksi-'.date('Ymd-His').'.pdf');
    }

    public function create(): View
    {
        $menuByKategori = Menu::query()
            ->with('kategori')
            ->where('status', 'tersedia')
            ->orderBy('nama_menu')
            ->get()
            ->groupBy(fn (Menu $menu) => $menu->kategori?->nama_kategori ?? 'Lainnya');

        return view('transaksi.create', compact('menuByKategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_menu' => ['required', 'exists:tb_menu,id_menu'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'metode_bayar' => ['required', 'in:tunai,transfer,qris,debit,kredit'],
            'uang_bayar' => ['nullable', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string'],
        ]);

        $menuIds = collect($validated['items'])->pluck('id_menu')->unique();
        $menus = Menu::query()->whereIn('id_menu', $menuIds)->where('status', 'tersedia')->get()->keyBy('id_menu');

        if ($menus->count() !== $menuIds->count()) {
            return back()->withInput()->with('error', 'Beberapa menu tidak tersedia atau tidak valid.');
        }

        $totalHarga = 0;
        $detailRows = [];

        foreach ($validated['items'] as $item) {
            $menu = $menus[$item['id_menu']];
            $jumlah = (int) $item['jumlah'];
            $subtotal = round($menu->harga * $jumlah, 2);
            $totalHarga += $subtotal;

            $detailRows[] = [
                'id_menu' => $menu->id_menu,
                'nama_menu' => $menu->nama_menu,
                'harga_satuan' => $menu->harga,
                'jumlah' => $jumlah,
                'subtotal' => $subtotal,
            ];
        }

        $diskon = 0;
        $totalBayar = round($totalHarga - $diskon, 2);

        if ($validated['metode_bayar'] === 'tunai') {
            $request->validate([
                'uang_bayar' => ['required', 'numeric', 'min:'.$totalBayar],
            ]);
        }

        $uangBayar = $validated['metode_bayar'] === 'tunai'
            ? round((float) $validated['uang_bayar'], 2)
            : null;

        $kembalian = $validated['metode_bayar'] === 'tunai'
            ? round($uangBayar - $totalBayar, 2)
            : null;

        $kodeTransaksi = sprintf(
            'TRX-%s-%s',
            now()->format('Ymd'),
            str_pad(
                (string) (Transaksi::query()->whereDate('tanggal_transaksi', today())->count() + 1),
                4,
                '0',
                STR_PAD_LEFT
            )
        );

        $transaksi = DB::transaction(function () use (
            $validated,
            $kodeTransaksi,
            $totalHarga,
            $diskon,
            $totalBayar,
            $uangBayar,
            $kembalian,
            $detailRows
        ) {
            $transaksi = Transaksi::create([
                'kode_transaksi' => $kodeTransaksi,
                'id_user' => Auth::user()->id_user,
                'total_harga' => $totalHarga,
                'diskon' => $diskon,
                'total_bayar' => $totalBayar,
                'metode_bayar' => $validated['metode_bayar'],
                'uang_bayar' => $uangBayar,
                'kembalian' => $kembalian,
                'catatan' => $validated['catatan'] ?? null,
                'status' => 'selesai',
                'tanggal_transaksi' => now(),
            ]);

            foreach ($detailRows as $detail) {
                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_menu' => $detail['id_menu'],
                    'nama_menu' => $detail['nama_menu'],
                    'harga_satuan' => $detail['harga_satuan'],
                    'jumlah' => $detail['jumlah'],
                    'subtotal' => $detail['subtotal'],
                    'created_at' => now(),
                ]);
            }

            return $transaksi;
        });

        return redirect()
            ->route('transaksi.show', $transaksi->id_transaksi)
            ->with('success', 'Transaksi berhasil disimpan.');
    }

    public function show(int $id): View
    {
        $transaksi = Transaksi::query()
            ->with(['detailTransaksi.menu', 'user'])
            ->findOrFail($id);

        if (Auth::user()->role === 'kasir' && $transaksi->id_user !== Auth::user()->id_user) {
            abort(403, 'Akses ditolak');
        }

        return view('transaksi.show', compact('transaksi'));
    }

    public function void(int $id): RedirectResponse
    {
        $transaksi = Transaksi::query()->findOrFail($id);

        if ($transaksi->status === 'dibatalkan') {
            return back()->with('error', 'Transaksi sudah dibatalkan sebelumnya.');
        }

        $transaksi->update(['status' => 'dibatalkan']);

        return back()->with('success', 'Transaksi '.$transaksi->kode_transaksi.' berhasil dibatalkan.');
    }
}
