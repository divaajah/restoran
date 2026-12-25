<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Master\Concerns\HandlesMasterCrud;
use App\Models\TipePenjualan;
use Illuminate\Database\Eloquent\Model;

class TipePenjualanController extends Controller
{
    use HandlesMasterCrud;

    protected function modelClass(): string
    {
        return TipePenjualan::class;
    }

    protected function title(): string
    {
        return 'Tipe Penjualan';
    }

    protected function routePrefix(): string
    {
        return 'master.tipe-penjualan';
    }

    protected function primaryKey(): string
    {
        return 'id_tipe';
    }

    protected function searchColumns(): array
    {
        return ['nama_tipe', 'kategori', 'keterangan'];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'nama_tipe', 'label' => 'Type Sales', 'required' => true],
            ['name' => 'kategori', 'label' => 'Kategori', 'type' => 'select', 'options' => [
                '' => '- Pilih -',
                'Take Away' => 'Take Away',
                'Dine In' => 'Dine In',
            ]],
            ['name' => 'keterangan', 'label' => 'Keterangan', 'type' => 'textarea'],
        ];
    }

    protected function storeRules(): array
    {
        return [
            'nama_tipe' => ['required', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
        ];
    }

    protected function updateRules(Model $model): array
    {
        return $this->storeRules();
    }
}
