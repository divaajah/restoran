<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Master\Concerns\HandlesMasterCrud;
use App\Models\BahanBaku;
use App\Models\Kategori;
use App\Services\StockGudangService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BahanBakuController extends Controller
{
    use HandlesMasterCrud;

    protected function modelClass(): string
    {
        return BahanBaku::class;
    }

    protected function title(): string
    {
        return 'Bahan Baku';
    }

    protected function routePrefix(): string
    {
        return 'master.bahan-baku';
    }

    protected function primaryKey(): string
    {
        return 'id_bahan';
    }

    protected function searchColumns(): array
    {
        return ['nama_item', 'satuan', 'pembelian', 'lokasi'];
    }

    public function index(): \Illuminate\View\View
    {
        $model = $this->modelClass();
        $query = $model::query()->with('kategori');

        if ($q = request('q')) {
            $query->where(function ($builder) use ($q) {
                foreach ($this->searchColumns() as $column) {
                    $builder->orWhere($column, 'like', "%{$q}%");
                }
            });
        }

        $items = $query->orderBy('nama_item')->paginate(15)->withQueryString();

        return view('master.index', [
            'title' => $this->title(),
            'routePrefix' => $this->routePrefix(),
            'primaryKey' => $this->primaryKey(),
            'helpText' => 'Item di sini otomatis muncul di Permintaan, Produksi, Pembelian, dan Stock Gudang. Tambah kategori bahan di menu Kategori Bahan (fungsi: Bahan) jika perlu.',
            'items' => $items,
            'columns' => [
                ['key' => 'nama_item', 'label' => 'Item'],
                ['key' => 'kategori.nama_kategori', 'label' => 'Kategori'],
                ['key' => 'satuan', 'label' => 'Satuan'],
                ['key' => 'pembelian', 'label' => 'Pembelian'],
                ['key' => 'lokasi', 'label' => 'Lokasi'],
                ['key' => 'tipe_transaksi', 'label' => 'Transaksi'],
            ],
            'formFields' => $this->formFields(),
            'searchQuery' => request('q', ''),
        ]);
    }

    protected function formFields(): array
    {
        $kategoriOptions = ['' => '- Pilih Kategori -'] + Kategori::query()
            ->where('status', 1)
            ->where(function ($q) {
                $q->where('fungsi', 'bahan')
                  ->orWhere('fungsi', 'umum')
                  ->orWhere('fungsi', 'item');
            })
            ->orderBy('nama_kategori')
            ->pluck('nama_kategori', 'id_kategori')
            ->all();

        return [
            ['name' => 'nama_item', 'label' => 'Item', 'required' => true],
            ['name' => 'id_kategori', 'label' => 'Kategori', 'type' => 'select', 'options' => $kategoriOptions],
            ['name' => 'satuan', 'label' => 'Satuan', 'required' => true],
            ['name' => 'pembelian', 'label' => 'Pembelian', 'type' => 'select', 'options' => [
                'Semua' => 'Semua',
                'Luar Storehouse' => 'Luar Storehouse',
            ]],
            ['name' => 'lokasi', 'label' => 'Lokasi', 'type' => 'select', 'options' => [
                'Outlet' => 'Outlet',
                'Semua' => 'Semua',
            ]],
            ['name' => 'tipe_transaksi', 'label' => 'Transaksi', 'required' => true],
        ];
    }

    protected function storeRules(): array
    {
        return [
            'nama_item' => ['required', 'string', 'max:150', 'unique:tb_bahan_baku,nama_item'],
            'id_kategori' => ['nullable', 'integer', 'exists:tb_kategori,id_kategori'],
            'satuan' => ['required', 'string', 'max:50'],
            'pembelian' => ['required', 'string', 'max:50'],
            'lokasi' => ['required', 'string', 'max:50'],
            'tipe_transaksi' => ['required', 'string', 'max:80'],
        ];
    }

    protected function updateRules(Model $model): array
    {
        return [
            'nama_item' => ['required', 'string', 'max:150', 'unique:tb_bahan_baku,nama_item,'.$model->id_bahan.',id_bahan'],
            'id_kategori' => ['nullable', 'integer', 'exists:tb_kategori,id_kategori'],
            'satuan' => ['required', 'string', 'max:50'],
            'pembelian' => ['required', 'string', 'max:50'],
            'lokasi' => ['required', 'string', 'max:50'],
            'tipe_transaksi' => ['required', 'string', 'max:80'],
        ];
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->storeRules());
        $bahan = BahanBaku::create([...$validated, 'status' => 1]);
        app(StockGudangService::class)->getOrCreate($bahan->id_bahan, null);

        return redirect()
            ->route($this->routePrefix().'.index')
            ->with('success', $this->title().' berhasil ditambahkan. Item sudah bisa dipilih di form gudang.');
    }
}
