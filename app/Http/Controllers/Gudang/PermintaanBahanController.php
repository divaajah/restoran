<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Gudang\Concerns\GudangHelpers;
use App\Models\PermintaanBahan;
use App\Models\PermintaanBahanDetail;
use App\Services\StockGudangService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PermintaanBahanController extends Controller
{
    use GudangHelpers;

    public function __construct(
        private readonly StockGudangService $stockService
    ) {}

    public function index(Request $request): View
    {
        $items = PermintaanBahan::query()
            ->with(['unit', 'user'])
            ->when($request->unit, fn ($q) => $q->where('id_unit', $request->unit))
            ->when($request->q, fn ($q) => $q->where('nomor', 'like', '%'.$request->q.'%'))
            ->orderByDesc('tanggal')
            ->paginate(15)
            ->withQueryString();

        return view('gudang.permintaan.index', [
            'items' => $items,
            'units' => $this->units(),
        ]);
    }

    public function create(): View
    {
        return view('gudang.permintaan.form', [
            'permintaan' => null,
            'units' => $this->units(),
            'bahans' => $this->bahanOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'id_unit' => ['required', 'integer', 'exists:tb_unit_usaha,id_unit'],
            'factory' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_bahan' => ['required', 'integer', 'exists:tb_bahan_baku,id_bahan'],
            'items.*.qty_diminta' => ['required', 'numeric', 'min:0.001'],
        ]);

        DB::transaction(function () use ($validated) {
            $header = PermintaanBahan::create([
                'nomor' => $this->stockService->generateNomor('PB', 'tb_permintaan_bahan'),
                'tanggal' => $validated['tanggal'],
                'id_unit' => $validated['id_unit'],
                'factory' => $validated['factory'] ?? null,
                'id_user' => Auth::user()->id_user,
                'keterangan' => $validated['keterangan'] ?? null,
                'status' => 'pending',
            ]);

            foreach ($validated['items'] as $row) {
                PermintaanBahanDetail::create([
                    'id_permintaan' => $header->id_permintaan,
                    'id_bahan' => $row['id_bahan'],
                    'qty_diminta' => $row['qty_diminta'],
                    'qty_disetujui' => 0,
                ]);
            }
        });

        return redirect()->route('gudang.permintaan.index')->with('success', 'Permintaan bahan baku berhasil dibuat.');
    }

    public function edit(int $id): View
    {
        $permintaan = PermintaanBahan::query()->with('details')->findOrFail($id);

        if (strtolower(trim($permintaan->status)) !== 'pending') {
            abort(403, 'Hanya permintaan dengan status pending yang dapat diedit.');
        }

        return view('gudang.permintaan.form', [
            'permintaan' => $permintaan,
            'units' => $this->units(),
            'bahans' => $this->bahanOptions(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $permintaan = PermintaanBahan::query()->findOrFail($id);

        if (strtolower(trim($permintaan->status)) !== 'pending') {
            return back()->with('error', 'Hanya permintaan dengan status pending yang dapat diedit.');
        }

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'id_unit' => ['required', 'integer', 'exists:tb_unit_usaha,id_unit'],
            'factory' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_bahan' => ['required', 'integer', 'exists:tb_bahan_baku,id_bahan'],
            'items.*.qty_diminta' => ['required', 'numeric', 'min:0.001'],
        ]);

        DB::transaction(function () use ($permintaan, $validated) {
            $permintaan->update([
                'tanggal' => $validated['tanggal'],
                'id_unit' => $validated['id_unit'],
                'factory' => $validated['factory'] ?? null,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $permintaan->details()->delete();

            foreach ($validated['items'] as $row) {
                PermintaanBahanDetail::create([
                    'id_permintaan' => $permintaan->id_permintaan,
                    'id_bahan' => $row['id_bahan'],
                    'qty_diminta' => $row['qty_diminta'],
                    'qty_disetujui' => 0,
                ]);
            }
        });

        return redirect()->route('gudang.permintaan.index')->with('success', 'Permintaan bahan baku berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $permintaan = PermintaanBahan::query()->findOrFail($id);

        if (! in_array(strtolower(trim($permintaan->status)), ['pending', 'selesai'], true)) {
            return back()->with('error', 'Hanya permintaan dengan status pending atau selesai yang dapat dihapus.');
        }

        DB::transaction(function () use ($permintaan) {
            $permintaan->details()->delete();
            $permintaan->delete();
        });

        return redirect()->route('gudang.permintaan.index')->with('success', 'Permintaan bahan baku berhasil dihapus.');
    }

    public function show(int $id): View
    {
        $permintaan = PermintaanBahan::query()
            ->with(['details.bahan', 'unit', 'user'])
            ->findOrFail($id);

        return view('gudang.permintaan.show', compact('permintaan'));
    }

    public function approve(Request $request, int $id): RedirectResponse
    {
        $permintaan = PermintaanBahan::query()->with('details')->findOrFail($id);

        $validated = $request->validate([
            'items' => ['required', 'array'],
            'items.*.id_detail' => ['required', 'integer'],
            'items.*.qty_disetujui' => ['required', 'numeric', 'min:0'],
        ]);

        foreach ($validated['items'] as $row) {
            PermintaanBahanDetail::query()
                ->where('id_permintaan', $permintaan->id_permintaan)
                ->where('id_detail', $row['id_detail'])
                ->update(['qty_disetujui' => $row['qty_disetujui']]);
        }

        $permintaan->update(['status' => 'approved']);

        return back()->with('success', 'Permintaan disetujui.');
    }

    public function selesai(int $id): RedirectResponse
    {
        $permintaan = PermintaanBahan::query()->with('details')->findOrFail($id);

        if ($permintaan->status === 'selesai') {
            return back()->with('error', 'Permintaan sudah diselesaikan.');
        }

        DB::transaction(function () use ($permintaan) {
            foreach ($permintaan->details as $detail) {
                // Setujui semua qty sesuai permintaan secara otomatis
                $qty = (float) $detail->qty_diminta;
                $detail->update(['qty_disetujui' => $qty]);
                
                if ($qty > 0) {
                    $this->stockService->tambahKeluar(
                        $detail->id_bahan,
                        $qty,
                        $permintaan->id_unit
                    );
                }
            }
            $permintaan->update(['status' => 'selesai']);
        });

        return back()->with('success', 'Stok berhasil dikurangi sesuai permintaan.');
    }
}
