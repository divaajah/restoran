<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Gudang\Concerns\GudangHelpers;
use App\Models\PembelianBahan;
use App\Models\PembelianBahanDetail;
use App\Models\Supplier;
use App\Services\StockGudangService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class PembelianBahanController extends Controller
{
    use GudangHelpers;

    public function __construct(
        private readonly StockGudangService $stockService
    ) {}

    public function index(Request $request): View
    {
        $items = PembelianBahan::query()
            ->with(['unit', 'supplier', 'user'])
            ->when($request->unit, fn ($q) => $q->where('id_unit', $request->unit))
            ->when($request->q, fn ($q) => $q->where('nomor', 'like', '%'.$request->q.'%'))
            ->orderByDesc('tanggal')
            ->paginate(15)
            ->withQueryString();

        return view('gudang.pembelian.index', [
            'items' => $items,
            'units' => $this->units(),
        ]);
    }

    public function export(Request $request): Response
    {
        $query = PembelianBahan::query()
            ->with(['unit', 'supplier', 'user'])
            ->when($request->unit, fn ($q) => $q->where('id_unit', $request->unit))
            ->when($request->q, fn ($q) => $q->where('nomor', 'like', '%'.$request->q.'%'))
            ->orderByDesc('tanggal');

        $items = $query->get();
        
        $data = [
            'items' => $items,
            'request' => $request,
            'generatedAt' => now(),
            'generatedBy' => Auth::user()->nama,
        ];

        $pdf = Pdf::loadView('laporan.pdf.pembelian-bahan', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-pembelian-bahan-'.date('Ymd-His').'.pdf');
    }

    public function create(): View
    {
        return view('gudang.pembelian.form', [
            'units' => $this->units(),
            'bahans' => $this->bahanOptions(),
            'suppliers' => Supplier::query()->where('status', 1)->orderBy('nama_supplier')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'id_unit' => ['nullable', 'integer', 'exists:tb_unit_usaha,id_unit'],
            'id_supplier' => ['nullable', 'integer', 'exists:tb_supplier,id_supplier'],
            'diskon' => ['nullable', 'numeric', 'min:0'],
            'biaya' => ['nullable', 'numeric', 'min:0'],
            'pembayaran' => ['required', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_bahan' => ['required', 'integer', 'exists:tb_bahan_baku,id_bahan'],
            'items.*.qty' => ['required', 'numeric', 'min:0.001'],
            'items.*.harga_satuan' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($validated) {
            $subtotal = 0;
            foreach ($validated['items'] as $row) {
                $subtotal += round($row['qty'] * $row['harga_satuan'], 2);
            }
            $diskon = (float) ($validated['diskon'] ?? 0);
            $biaya = (float) ($validated['biaya'] ?? 0);
            $total = max(0, $subtotal - $diskon + $biaya);

            $header = PembelianBahan::create([
                'nomor' => $this->stockService->generateNomor('BL', 'tb_pembelian_bahan'),
                'tanggal' => $validated['tanggal'],
                'id_unit' => $validated['id_unit'] ?? null,
                'id_supplier' => $validated['id_supplier'] ?? null,
                'diskon' => $diskon,
                'biaya' => $biaya,
                'total' => $total,
                'pembayaran' => $validated['pembayaran'],
                'id_user' => Auth::user()->id_user,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            foreach ($validated['items'] as $row) {
                $lineSub = round($row['qty'] * $row['harga_satuan'], 2);
                PembelianBahanDetail::create([
                    'id_pembelian' => $header->id_pembelian,
                    'id_bahan' => $row['id_bahan'],
                    'qty' => $row['qty'],
                    'harga_satuan' => $row['harga_satuan'],
                    'subtotal' => $lineSub,
                ]);
                $this->stockService->tambahMasuk(
                    (int) $row['id_bahan'],
                    (float) $row['qty'],
                    null,
                    (float) $row['harga_satuan']
                );
            }
        });

        return redirect()->route('gudang.pembelian.index')->with('success', 'Pembelian tersimpan & stok masuk terhitung.');
    }

    public function edit(int $id): View
    {
        $pembelian = PembelianBahan::with('details')->findOrFail($id);
        return view('gudang.pembelian.form', [
            'item' => $pembelian,
            'units' => $this->units(),
            'bahans' => $this->bahanOptions(),
            'suppliers' => Supplier::query()->where('status', 1)->orderBy('nama_supplier')->get(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $pembelian = PembelianBahan::with('details')->findOrFail($id);

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'id_unit' => ['nullable', 'integer', 'exists:tb_unit_usaha,id_unit'],
            'id_supplier' => ['nullable', 'integer', 'exists:tb_supplier,id_supplier'],
            'diskon' => ['nullable', 'numeric', 'min:0'],
            'biaya' => ['nullable', 'numeric', 'min:0'],
            'pembayaran' => ['required', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_bahan' => ['required', 'integer', 'exists:tb_bahan_baku,id_bahan'],
            'items.*.qty' => ['required', 'numeric', 'min:0.001'],
            'items.*.harga_satuan' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($validated, $pembelian) {
            // Revert stok lama
            foreach ($pembelian->details as $oldRow) {
                $this->stockService->kurangiMasuk(
                    (int) $oldRow->id_bahan,
                    (float) $oldRow->qty,
                    null
                );
            }

            // Hapus detail lama
            $pembelian->details()->delete();

            // Hitung ulang total
            $subtotal = 0;
            foreach ($validated['items'] as $row) {
                $subtotal += round($row['qty'] * $row['harga_satuan'], 2);
            }
            $diskon = (float) ($validated['diskon'] ?? 0);
            $biaya = (float) ($validated['biaya'] ?? 0);
            $total = max(0, $subtotal - $diskon + $biaya);

            // Update header
            $pembelian->update([
                'tanggal' => $validated['tanggal'],
                'id_unit' => $validated['id_unit'] ?? null,
                'id_supplier' => $validated['id_supplier'] ?? null,
                'diskon' => $diskon,
                'biaya' => $biaya,
                'total' => $total,
                'pembayaran' => $validated['pembayaran'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            // Insert detail baru dan update stok
            foreach ($validated['items'] as $row) {
                $lineSub = round($row['qty'] * $row['harga_satuan'], 2);
                PembelianBahanDetail::create([
                    'id_pembelian' => $pembelian->id_pembelian,
                    'id_bahan' => $row['id_bahan'],
                    'qty' => $row['qty'],
                    'harga_satuan' => $row['harga_satuan'],
                    'subtotal' => $lineSub,
                ]);
                $this->stockService->tambahMasuk(
                    (int) $row['id_bahan'],
                    (float) $row['qty'],
                    null,
                    (float) $row['harga_satuan']
                );
            }
        });

        return redirect()->route('gudang.pembelian.index')->with('success', 'Pembelian berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $pembelian = PembelianBahan::with('details')->findOrFail($id);

        DB::transaction(function () use ($pembelian) {
            // Revert stok lama
            foreach ($pembelian->details as $oldRow) {
                $this->stockService->kurangiMasuk(
                    (int) $oldRow->id_bahan,
                    (float) $oldRow->qty,
                    null
                );
            }

            // Hapus pembelian (cascade delete detail)
            $pembelian->delete();
        });

        return redirect()->route('gudang.pembelian.index')->with('success', 'Pembelian berhasil dihapus & stok direvert.');
    }
}
