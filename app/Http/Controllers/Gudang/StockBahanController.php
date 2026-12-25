<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Gudang\Concerns\GudangHelpers;
use App\Models\Kategori;
use App\Models\StokBahan;
use App\Services\StockGudangService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class StockBahanController extends Controller
{
    use GudangHelpers;

    public function __construct(
        private readonly StockGudangService $stockService
    ) {}

    public function index(Request $request): View
    {
        $this->stockService->syncSemuaBahan($request->filled('unit') ? (int) $request->unit : null);

        $query = StokBahan::query()
            ->with(['bahan.kategori', 'unit'])
            ->when($request->unit, fn ($q) => $q->where('id_unit', $request->unit))
            ->when($request->kategori, function ($q) use ($request) {
                $q->whereHas('bahan', fn ($b) => $b->where('id_kategori', $request->kategori));
            })
            ->when($request->q, function ($q) use ($request) {
                $term = '%'.$request->q.'%';
                $q->whereHas('bahan', fn ($b) => $b->where('nama_item', 'like', $term));
            });

        $items = $query->get()->sortBy(fn ($s) => $s->bahan?->nama_item)->values();
        $totalHpp = $items->sum(fn ($s) => $s->total_hpp);
        $lowStockCount = $items->filter(fn ($s) => $s->isBelowLimit())->count();

        return view('gudang.stock-bahan.index', [
            'items' => $items,
            'totalHpp' => $totalHpp,
            'lowStockCount' => $lowStockCount,
            'units' => $this->units(),
            'kategoris' => Kategori::query()->where('status', 1)->orderBy('nama_kategori')->get(),
            'tanggal' => $request->get('tanggal', today()->format('Y-m-d')),
        ]);
    }

    public function export(Request $request): Response
    {
        $this->stockService->syncSemuaBahan($request->filled('unit') ? (int) $request->unit : null);

        $query = StokBahan::query()
            ->with(['bahan.kategori', 'unit'])
            ->when($request->unit, fn ($q) => $q->where('id_unit', $request->unit))
            ->when($request->kategori, function ($q) use ($request) {
                $q->whereHas('bahan', fn ($b) => $b->where('id_kategori', $request->kategori));
            })
            ->when($request->q, function ($q) use ($request) {
                $term = '%'.$request->q.'%';
                $q->whereHas('bahan', fn ($b) => $b->where('nama_item', 'like', $term));
            });

        $items = $query->get()->sortBy(fn ($s) => $s->bahan?->nama_item)->values();
        
        $data = [
            'items' => $items,
            'request' => $request,
            'generatedAt' => now(),
            'generatedBy' => Auth::user()->nama,
        ];

        $pdf = Pdf::loadView('laporan.pdf.stock-bahan', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-stock-bahan-'.date('Ymd-His').'.pdf');
    }

    public function updateLimit(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'limit_stok' => ['required', 'numeric', 'min:0'],
            'hpp' => ['nullable', 'numeric', 'min:0'],
        ]);

        $stok = StokBahan::query()->findOrFail($id);
        $stok->update($validated);
        $this->stockService->recalculate($stok);

        return back()->with('success', 'Limit/HPP diperbarui.');
    }
}
