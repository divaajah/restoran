<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Gudang\Concerns\GudangHelpers;
use App\Models\Menu;
use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use App\Models\StokBahan;
use App\Services\StockGudangService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StockOpnameController extends Controller
{
    use GudangHelpers;

    public function __construct(
        private readonly StockGudangService $stockService
    ) {}

    public function indexBahan(Request $request): View
    {
        return $this->index($request, 'bahan', 'Stock Opname Bahan Baku', 'gudang.opname-bahan.index');
    }

    public function indexItem(Request $request): View
    {
        return $this->index($request, 'item', 'Stock Opname Item', 'gudang.opname-item.index');
    }

    protected function index(Request $request, string $tipe, string $title, string $routeName): View
    {
        $items = StockOpname::query()
            ->with(['unit', 'user'])
            ->where('tipe', $tipe)
            ->when($request->unit, fn ($q) => $q->where('id_unit', $request->unit))
            ->when($request->q, fn ($q) => $q->where('nomor', 'like', '%'.$request->q.'%'))
            ->orderByDesc('tanggal')
            ->paginate(15)
            ->withQueryString();

        return view('gudang.opname.index', [
            'items' => $items,
            'units' => $this->units(),
            'tipe' => $tipe,
            'title' => $title,
            'createRoute' => $tipe === 'bahan' ? 'gudang.opname-bahan.create' : 'gudang.opname-item.create',
        ]);
    }

    public function createBahan(): View
    {
        return $this->createForm('bahan');
    }

    public function createItem(): View
    {
        return $this->createForm('item');
    }

    protected function createForm(string $tipe): View
    {
        $lines = $tipe === 'bahan'
            ? StokBahan::query()->with('bahan')->get()
            : Menu::query()->where('status', 'tersedia')->orderBy('nama_menu')->get();

        return view('gudang.opname.form', [
            'tipe' => $tipe,
            'units' => $this->units(),
            'lines' => $lines,
            'title' => $tipe === 'bahan' ? 'Stock Opname Bahan Baku' : 'Stock Opname Item',
            'storeRoute' => $tipe === 'bahan' ? 'gudang.opname-bahan.store' : 'gudang.opname-item.store',
        ]);
    }

    public function storeBahan(Request $request): RedirectResponse
    {
        return $this->store($request, 'bahan', 'gudang.opname-bahan.index');
    }

    public function storeItem(Request $request): RedirectResponse
    {
        return $this->store($request, 'item', 'gudang.opname-item.index');
    }

    protected function store(Request $request, string $tipe, string $redirectRoute): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'id_unit' => ['nullable', 'integer', 'exists:tb_unit_usaha,id_unit'],
            'keterangan' => ['nullable', 'string'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.qty_fisik' => ['required', 'numeric', 'min:0'],
            'lines.*.id_bahan' => ['nullable', 'integer', 'exists:tb_bahan_baku,id_bahan'],
            'lines.*.id_menu' => ['nullable', 'integer', 'exists:tb_menu,id_menu'],
        ]);

        DB::transaction(function () use ($validated, $tipe) {
            $header = StockOpname::create([
                'nomor' => $this->stockService->generateNomor('SO', 'tb_stock_opname'),
                'tipe' => $tipe,
                'tanggal' => $validated['tanggal'],
                'id_unit' => $validated['id_unit'] ?? null,
                'id_user' => Auth::user()->id_user,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            foreach ($validated['lines'] as $row) {
                if ($tipe === 'bahan') {
                    $stok = $this->stockService->getOrCreate(
                        (int) $row['id_bahan'],
                        $validated['id_unit'] ?? null
                    );
                    $qtySistem = (float) $stok->qty_stok;
                    $qtyFisik = (float) $row['qty_fisik'];
                    $selisih = round($qtyFisik - $qtySistem, 3);

                    StockOpnameDetail::create([
                        'id_opname' => $header->id_opname,
                        'id_bahan' => $row['id_bahan'],
                        'qty_sistem' => $qtySistem,
                        'qty_fisik' => $qtyFisik,
                        'selisih' => $selisih,
                    ]);

                    $this->stockService->sesuaikanOpname(
                        (int) $row['id_bahan'],
                        $qtyFisik,
                        $validated['id_unit'] ?? null
                    );
                } else {
                    $qtyFisik = (float) $row['qty_fisik'];
                    $qtySistem = (float) ($row['qty_sistem'] ?? 0);
                    StockOpnameDetail::create([
                        'id_opname' => $header->id_opname,
                        'id_menu' => $row['id_menu'],
                        'qty_sistem' => $qtySistem,
                        'qty_fisik' => $qtyFisik,
                        'selisih' => round($qtyFisik - $qtySistem, 3),
                    ]);
                }
            }
        });

        return redirect()->route($redirectRoute)->with('success', 'Stock opname tersimpan.');
    }
}
