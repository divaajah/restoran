<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Gudang\Concerns\GudangHelpers;
use App\Models\ItemOut;
use App\Models\ItemOutDetail;
use App\Services\StockGudangService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ItemOutController extends Controller
{
    use GudangHelpers;

    public function __construct(
        private readonly StockGudangService $stockService
    ) {}

    public function index(Request $request): View
    {
        $items = ItemOut::query()
            ->with(['unit', 'user'])
            ->when($request->unit, fn ($q) => $q->where('id_unit', $request->unit))
            ->when($request->q, fn ($q) => $q->where('nomor', 'like', '%'.$request->q.'%'))
            ->orderByDesc('tanggal')
            ->paginate(15)
            ->withQueryString();

        return view('gudang.item-out.index', [
            'items' => $items,
            'units' => $this->units(),
        ]);
    }

    public function create(): View
    {
        return view('gudang.item-out.form', [
            'units' => $this->units(),
            'bahans' => $this->bahanOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'id_unit' => ['nullable', 'integer', 'exists:tb_unit_usaha,id_unit'],
            'keterangan' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_bahan' => ['required', 'integer', 'exists:tb_bahan_baku,id_bahan'],
            'items.*.qty' => ['required', 'numeric', 'min:0.001'],
        ]);

        DB::transaction(function () use ($validated) {
            $header = ItemOut::create([
                'nomor' => $this->stockService->generateNomor('IO', 'tb_item_out'),
                'tanggal' => $validated['tanggal'],
                'id_unit' => $validated['id_unit'] ?? null,
                'id_user' => Auth::user()->id_user,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            foreach ($validated['items'] as $row) {
                ItemOutDetail::create([
                    'id_item_out' => $header->id_item_out,
                    'id_bahan' => $row['id_bahan'],
                    'qty' => $row['qty'],
                ]);
                $this->stockService->tambahWaste(
                    (int) $row['id_bahan'],
                    (float) $row['qty'],
                    null
                );
            }
        });

        return redirect()->route('gudang.item-out.index')->with('success', 'Item Out tersimpan & stok terupdate.');
    }

    public function edit(int $id): View
    {
        $itemOut = ItemOut::with('details')->findOrFail($id);
        return view('gudang.item-out.form', [
            'item' => $itemOut,
            'units' => $this->units(),
            'bahans' => $this->bahanOptions(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $itemOut = ItemOut::with('details')->findOrFail($id);

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'id_unit' => ['nullable', 'integer', 'exists:tb_unit_usaha,id_unit'],
            'keterangan' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_bahan' => ['required', 'integer', 'exists:tb_bahan_baku,id_bahan'],
            'items.*.qty' => ['required', 'numeric', 'min:0.001'],
        ]);

        DB::transaction(function () use ($validated, $itemOut) {
            // Revert stok waste
            foreach ($itemOut->details as $oldRow) {
                $this->stockService->kurangiWaste(
                    (int) $oldRow->id_bahan,
                    (float) $oldRow->qty,
                    null
                );
            }

            // Hapus detail lama
            $itemOut->details()->delete();

            // Update header
            $itemOut->update([
                'tanggal' => $validated['tanggal'],
                'id_unit' => $validated['id_unit'] ?? null,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            // Insert detail baru & catat waste stok
            foreach ($validated['items'] as $row) {
                ItemOutDetail::create([
                    'id_item_out' => $itemOut->id_item_out,
                    'id_bahan' => $row['id_bahan'],
                    'qty' => $row['qty'],
                ]);
                $this->stockService->tambahWaste(
                    (int) $row['id_bahan'],
                    (float) $row['qty'],
                    null
                );
            }
        });

        return redirect()->route('gudang.item-out.index')->with('success', 'Item Out berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $itemOut = ItemOut::with('details')->findOrFail($id);

        DB::transaction(function () use ($itemOut) {
            // Revert stok waste
            foreach ($itemOut->details as $oldRow) {
                $this->stockService->kurangiWaste(
                    (int) $oldRow->id_bahan,
                    (float) $oldRow->qty,
                    null
                );
            }

            // Hapus data (cascade)
            $itemOut->delete();
        });

        return redirect()->route('gudang.item-out.index')->with('success', 'Item Out berhasil dihapus & stok dikembalikan.');
    }
}
