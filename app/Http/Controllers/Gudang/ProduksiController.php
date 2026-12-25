<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Gudang\Concerns\GudangHelpers;
use App\Models\BahanBaku;
use App\Models\Produksi;
use App\Models\ProduksiDetail;
use App\Services\StockGudangService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProduksiController extends Controller
{
    use GudangHelpers;

    public function __construct(
        private readonly StockGudangService $stockService
    ) {}

    public function index(Request $request): View
    {
        $items = Produksi::query()
            ->with(['unit', 'kategori', 'user'])
            ->when($request->unit, fn ($q) => $q->where('id_unit', $request->unit))
            ->when($request->shift, fn ($q) => $q->where('shift', $request->shift))
            ->when($request->q, fn ($q) => $q->where('nomor', 'like', '%'.$request->q.'%'))
            ->orderByDesc('tanggal')
            ->paginate(15)
            ->withQueryString();

        return view('gudang.produksi.index', [
            'items' => $items,
            'units' => $this->units(),
        ]);
    }

    public function create(): View
    {
        return view('gudang.produksi.form', [
            'units' => $this->units(),
            'bahans' => $this->bahanOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'id_unit' => ['nullable', 'integer', 'exists:tb_unit_usaha,id_unit'],
            'shift' => ['required', 'in:pagi,sore,all'],
            'keterangan' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_bahan' => ['required', 'integer', 'exists:tb_bahan_baku,id_bahan'],
            'items.*.qty' => ['required', 'numeric', 'min:0.001'],
        ]);

        DB::transaction(function () use ($validated) {
            $firstBahan = BahanBaku::findOrFail($validated['items'][0]['id_bahan']);
            $header = Produksi::create([
                'nomor' => $this->stockService->generateNomor('PR', 'tb_produksi'),
                'tanggal' => $validated['tanggal'],
                'id_unit' => $validated['id_unit'] ?? null,
                'shift' => $validated['shift'],
                'id_kategori' => $firstBahan->id_kategori,
                'id_user' => Auth::user()->id_user,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            foreach ($validated['items'] as $row) {
                ProduksiDetail::create([
                    'id_produksi' => $header->id_produksi,
                    'id_bahan' => $row['id_bahan'],
                    'qty' => $row['qty'],
                ]);
                $this->stockService->tambahKeluar(
                    (int) $row['id_bahan'],
                    (float) $row['qty'],
                    null
                );
            }
        });

        return redirect()->route('gudang.produksi.index')->with('success', 'Produksi tersimpan & stok terupdate.');
    }

    public function edit(int $id): View
    {
        $produksi = Produksi::with('details')->findOrFail($id);
        return view('gudang.produksi.form', [
            'item' => $produksi,
            'units' => $this->units(),
            'bahans' => $this->bahanOptions(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $produksi = Produksi::with('details')->findOrFail($id);

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'id_unit' => ['nullable', 'integer', 'exists:tb_unit_usaha,id_unit'],
            'shift' => ['required', 'in:pagi,sore,all'],
            'keterangan' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_bahan' => ['required', 'integer', 'exists:tb_bahan_baku,id_bahan'],
            'items.*.qty' => ['required', 'numeric', 'min:0.001'],
        ]);

        DB::transaction(function () use ($validated, $produksi) {
            // Revert stok keluar
            foreach ($produksi->details as $oldRow) {
                $this->stockService->kurangiKeluar(
                    (int) $oldRow->id_bahan,
                    (float) $oldRow->qty,
                    null
                );
            }

            // Hapus detail lama
            $produksi->details()->delete();

            $firstBahan = BahanBaku::findOrFail($validated['items'][0]['id_bahan']);

            // Update header
            $produksi->update([
                'tanggal' => $validated['tanggal'],
                'id_unit' => $validated['id_unit'] ?? null,
                'shift' => $validated['shift'],
                'id_kategori' => $firstBahan->id_kategori,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            // Insert detail baru & potong stok
            foreach ($validated['items'] as $row) {
                ProduksiDetail::create([
                    'id_produksi' => $produksi->id_produksi,
                    'id_bahan' => $row['id_bahan'],
                    'qty' => $row['qty'],
                ]);
                $this->stockService->tambahKeluar(
                    (int) $row['id_bahan'],
                    (float) $row['qty'],
                    null
                );
            }
        });

        return redirect()->route('gudang.produksi.index')->with('success', 'Produksi berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $produksi = Produksi::with('details')->findOrFail($id);

        DB::transaction(function () use ($produksi) {
            // Revert stok keluar
            foreach ($produksi->details as $oldRow) {
                $this->stockService->kurangiKeluar(
                    (int) $oldRow->id_bahan,
                    (float) $oldRow->qty,
                    null
                );
            }

            // Hapus produksi (cascade)
            $produksi->delete();
        });

        return redirect()->route('gudang.produksi.index')->with('success', 'Produksi berhasil dihapus & stok dikembalikan.');
    }
}
