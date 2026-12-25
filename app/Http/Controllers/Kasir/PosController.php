<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\DetailTransaksi;
use App\Models\Diskon;
use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\TipePenjualan;
use App\Models\Transaksi;
use App\Models\TransaksiPembayaran;
use App\Models\UnitUsaha;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(): View
    {
        $menus = Menu::query()
            ->with('kategori')
            ->where('status', 'tersedia')
            ->whereHas('kategori', function ($q) {
                $q->where('status', 1);
            })
            ->orderBy('nama_menu')
            ->get();

        $kategoriMenu = $menus
            ->groupBy(fn (Menu $m) => $m->kategori?->nama_kategori ?? 'Lainnya')
            ->map(fn ($items, $nama) => [
                'nama' => $nama,
                'items' => $items->map(fn (Menu $m) => [
                    'id_menu' => $m->id_menu,
                    'nama' => $m->nama_menu,
                    'harga' => (float) $m->harga,
                    'harga_asli' => (float) $m->harga,
                ])->values()->all(),
            ])
            ->sortKeys()
            ->values()
            ->all();

        $diskons = Diskon::query()->where('status', 1)->orderBy('nama_diskon')->get();

        $tipePenjualan = TipePenjualan::query()->where('status', 1)->orderBy('nama_tipe')->get();

        $units = UnitUsaha::query()->where('status', 1)->orderBy('nama_unit')->get();

        $pelanggan = Pelanggan::query()->where('status', 1)->orderBy('nama_pelanggan')->get();

        // Jenis pembayaran di kasir diambil dari master Bank (fungsi: kasir)
        $banks = Bank::query()->where('status', 1)->where('fungsi', 'kasir')->orderBy('id_bank')->get();

        $nomorNota = $this->generateNomorNota();

        $posData = [
            'nomorNota' => $nomorNota,
            'kasir' => Auth::user()?->nama,
            'banks' => $banks->map(fn ($b) => [
                'id' => $b->id_bank,
                'nama' => $b->nama_bank,
                'tunai' => str_contains(mb_strtolower($b->nama_bank), 'tunai'),
            ])->values(),
            'units' => $units->map(fn ($u) => ['id' => $u->id_unit, 'nama' => $u->nama_unit]),
            'pelanggan' => $pelanggan->map(fn ($p) => [
                'id' => $p->id_pelanggan,
                'nama' => $p->nama_pelanggan,
                'telpon' => $p->telpon,
            ]),
            'tipeOrder' => $tipePenjualan->isNotEmpty()
                ? $tipePenjualan->pluck('nama_tipe')->all()
                : ['DINE IN', 'Gofood', 'Grabfood', 'ShopeeFood', 'Take Away'],
            'diskons' => $diskons->map(fn ($d) => [
                'id_diskon' => $d->id_diskon,
                'nama' => $d->nama_diskon,
                'tipe' => $d->tipe,
                'nilai' => (float) $d->nilai,
            ]),
            'kategoriMenu' => $kategoriMenu,
        ];

        return view('pos.index', compact('posData'));
    }

    public function storePelanggan(Request $request): JsonResponse
    {
        $payload = $request->isJson()
            ? $request->json()->all()
            : $request->all();

        if (! empty($payload['nama']) && empty($payload['nama_pelanggan'])) {
            $payload['nama_pelanggan'] = $payload['nama'];
        }

        $request->merge($payload);

        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'telpon' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $pelanggan = Pelanggan::create([...$validated, 'status' => 1]);

        return response()->json([
            'success' => true,
            'pelanggan' => [
                'id' => $pelanggan->id_pelanggan,
                'nama' => $pelanggan->nama_pelanggan,
                'telpon' => $pelanggan->telpon,
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Kompatibilitas form lama (metode_bayar + uang_bayar tunggal)
        // → diubah menjadi satu baris pembayaran.
        if (! $request->has('payments') && $request->filled('metode_bayar')) {
            $request->merge([
                'payments' => [[
                    'jenis' => ucfirst((string) $request->input('metode_bayar')),
                    'nominal' => $request->input('uang_bayar') ?: $request->input('total_bayar', 0),
                ]],
            ]);
        }

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_menu' => ['required', 'exists:tb_menu,id_menu'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'items.*.harga_satuan' => ['nullable', 'numeric', 'min:0'],
            'items.*.catatan' => ['nullable', 'string', 'max:255'],
            'payments' => ['required', 'array', 'min:1'],
            'payments.*.jenis' => ['required', 'string', 'max:50'],
            'payments.*.id_bank' => ['nullable', 'integer', 'exists:tb_bank,id_bank'],
            'payments.*.nominal' => ['required', 'numeric', 'min:1'],
            'payments.*.nomor_transaksi' => ['nullable', 'string', 'max:100'],
            'payments.*.nomor_bukti' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string'],
            'id_pelanggan' => ['nullable', 'integer', 'exists:tb_pelanggan,id_pelanggan'],
            'nama_pelanggan' => ['nullable', 'string', 'max:100'],
            'id_unit' => ['nullable', 'integer', 'exists:tb_unit_usaha,id_unit'],
            'tipe_penjualan' => ['nullable', 'string', 'max:50'],
            'diskon_nominal' => ['nullable', 'numeric', 'min:0'],
            'nomor_nota' => ['nullable', 'string', 'max:30'],
        ]);

        $menuIds = collect($validated['items'])->pluck('id_menu')->unique();
        $menus = Menu::query()->whereIn('id_menu', $menuIds)->where('status', 'tersedia')->get()->keyBy('id_menu');

        if ($menus->count() !== $menuIds->count()) {
            return redirect()->route('pos.kasir')->with('error', 'Beberapa menu tidak tersedia.');
        }

        $totalHarga = 0;
        $detailRows = [];

        foreach ($validated['items'] as $item) {
            $menu = $menus[$item['id_menu']];
            $jumlah = (int) $item['jumlah'];
            $hargaSatuan = isset($item['harga_satuan'])
                ? round((float) $item['harga_satuan'], 2)
                : round((float) $menu->harga, 2);
            $subtotal = round($hargaSatuan * $jumlah, 2);
            $totalHarga += $subtotal;

            $detailRows[] = [
                'id_menu' => $menu->id_menu,
                'nama_menu' => $menu->nama_menu,
                'harga_satuan' => $hargaSatuan,
                'jumlah' => $jumlah,
                'subtotal' => $subtotal,
                'catatan_item' => $item['catatan'] ?? null,
            ];
        }

        $diskon = round((float) ($validated['diskon_nominal'] ?? 0), 2);
        $totalBayar = round(max(0, $totalHarga - $diskon), 2);

        // Rincian pembayaran: total harus menutup tagihan
        $payments = collect($validated['payments'])
            ->map(fn (array $p) => [
                'jenis' => $p['jenis'],
                'id_bank' => $p['id_bank'] ?? null,
                'nominal' => round((float) $p['nominal'], 2),
                'nomor_transaksi' => $p['nomor_transaksi'] ?? null,
                'nomor_bukti' => $p['nomor_bukti'] ?? null,
            ]);

        $uangBayar = round((float) $payments->sum('nominal'), 2);

        if ($uangBayar < $totalBayar) {
            return back()->with('error', 'Total pembayaran kurang dari tagihan. Tambahkan pembayaran terlebih dahulu.');
        }

        $kembalian = round($uangBayar - $totalBayar, 2);

        // Kolom tb_transaksi.metode_bayar hanya menampung satu nilai —
        // pakai metode dengan nominal terbesar sebagai metode utama.
        $metodeUtama = $this->mapMetodeBayar($payments->sortByDesc('nominal')->first()['jenis'] ?? 'Tunai');

        $kodeTransaksi = $validated['nomor_nota'] ?? $this->generateNomorNota();

        // Pelanggan boleh diketik langsung di layar pembayaran (walk-in)
        $idPelanggan = $validated['id_pelanggan'] ?? null;
        if (! $idPelanggan && ! empty($validated['nama_pelanggan'])) {
            $idPelanggan = Pelanggan::query()->firstOrCreate(
                ['nama_pelanggan' => trim($validated['nama_pelanggan'])],
                ['status' => 1],
            )->id_pelanggan;
        }

        $transaksi = DB::transaction(function () use (
            $validated,
            $kodeTransaksi,
            $totalHarga,
            $diskon,
            $totalBayar,
            $uangBayar,
            $kembalian,
            $detailRows,
            $payments,
            $metodeUtama,
            $idPelanggan
        ) {
            $transaksi = Transaksi::create([
                'kode_transaksi' => $kodeTransaksi,
                'id_user' => Auth::user()->id_user,
                'id_pelanggan' => $idPelanggan,
                'tipe_penjualan' => $validated['tipe_penjualan'] ?? 'DINE IN',
                'id_unit' => $validated['id_unit'] ?? null,
                'total_harga' => $totalHarga,
                'diskon' => $diskon,
                'total_bayar' => $totalBayar,
                'metode_bayar' => $metodeUtama,
                'uang_bayar' => $uangBayar,
                'kembalian' => $kembalian,
                'catatan' => $validated['catatan'] ?? null,
                'status' => 'selesai',
                'tanggal_transaksi' => now(),
            ]);

            foreach ($detailRows as $detail) {
                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    ...$detail,
                    'created_at' => now(),
                ]);
            }

            foreach ($payments as $payment) {
                TransaksiPembayaran::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    ...$payment,
                ]);
            }

            // Create Pesanan so it appears in Dashboard Pesanan
            $prefixPesan = 'PESANAN-IBUD-'.now()->format('md');
            $seqPesan = \App\Models\Pesanan::query()->where('kode_pesanan', 'like', $prefixPesan.'%')->count() + 1;
            
            $namaCustomer = 'Walk-in Customer';
            if (!empty($validated['nama_pelanggan'])) {
                $namaCustomer = trim($validated['nama_pelanggan']);
            } elseif ($idPelanggan) {
                $pelanggan = Pelanggan::find($idPelanggan);
                if ($pelanggan) {
                    $namaCustomer = $pelanggan->nama_pelanggan;
                }
            }

            \App\Models\Pesanan::create([
                'kode_pesanan' => sprintf('%s-%02d', $prefixPesan, $seqPesan),
                'id_unit' => $validated['id_unit'] ?? null,
                'id_user' => Auth::user()->id_user,
                'customer' => $namaCustomer,
                'tanggal_pesan' => now(),
                'tagihan' => $totalBayar,
                'keterangan' => $validated['catatan'] ?? null,
                'status' => 'open',
            ]);

            return $transaksi;
        });

        return redirect()
            ->route('pos.struk', $transaksi->id_transaksi)
            ->with('success', 'Transaksi '.$kodeTransaksi.' berhasil disimpan.');
    }

    /**
     * Struk siap cetak (thermal 58mm) — dibuka otomatis setelah transaksi disimpan.
     */
    public function struk(int $id): View
    {
        $transaksi = Transaksi::query()
            ->with(['user', 'pelanggan', 'detailTransaksi', 'pembayarans'])
            ->where('id_transaksi', $id)
            ->firstOrFail();

        return view('pos.struk', compact('transaksi'));
    }

    /**
     * Nama jenis pembayaran dari master bank → enum tb_transaksi.metode_bayar.
     */
    private function mapMetodeBayar(string $jenis): string
    {
        $jenis = mb_strtolower($jenis);

        return match (true) {
            str_contains($jenis, 'tunai') => 'tunai',
            str_contains($jenis, 'qris') => 'qris',
            str_contains($jenis, 'debit') => 'debit',
            str_contains($jenis, 'kredit') => 'kredit',
            default => 'transfer',
        };
    }

    private function generateNomorNota(): string
    {
        $prefix = 'IBUD-'.now()->format('md');
        $seq = Transaksi::query()
            ->where('kode_transaksi', 'like', $prefix.'-%')
            ->count() + 1;

        return sprintf('%s-%02d', $prefix, $seq);
    }
}
