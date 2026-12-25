<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Master\Concerns\HandlesMasterCrud;
use App\Models\Diskon;
use Illuminate\Database\Eloquent\Model;

class DiskonController extends Controller
{
    use HandlesMasterCrud;

    protected function modelClass(): string
    {
        return Diskon::class;
    }

    protected function title(): string
    {
        return 'Diskon';
    }

    protected function routePrefix(): string
    {
        return 'master.diskon';
    }

    protected function primaryKey(): string
    {
        return 'id_diskon';
    }

    protected function searchColumns(): array
    {
        return ['nama_diskon', 'keterangan'];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'nama_diskon', 'label' => 'Nama Diskon', 'required' => true],
            ['name' => 'tipe', 'label' => 'Tipe', 'type' => 'select', 'required' => true, 'options' => [
                'persen' => 'Persen (%)',
                'nominal' => 'Nominal (Rp)',
            ]],
            ['name' => 'nilai', 'label' => 'Nilai', 'type' => 'number', 'step' => '0.01', 'required' => true],
            ['name' => 'keterangan', 'label' => 'Keterangan', 'type' => 'textarea'],
        ];
    }

    protected function storeRules(): array
    {
        return [
            'nama_diskon' => ['required', 'string', 'max:100'],
            'tipe' => ['required', 'in:persen,nominal'],
            'nilai' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string'],
        ];
    }

    protected function updateRules(Model $model): array
    {
        return $this->storeRules();
    }
}
