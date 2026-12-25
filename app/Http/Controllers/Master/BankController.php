<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Master\Concerns\HandlesMasterCrud;
use App\Models\Bank;
use Illuminate\Database\Eloquent\Model;

class BankController extends Controller
{
    use HandlesMasterCrud;

    protected function modelClass(): string
    {
        return Bank::class;
    }

    protected function title(): string
    {
        return 'Bank';
    }

    protected function routePrefix(): string
    {
        return 'master.bank';
    }

    protected function primaryKey(): string
    {
        return 'id_bank';
    }

    protected function searchColumns(): array
    {
        return ['nama_bank', 'fungsi', 'keterangan'];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'nama_bank', 'label' => 'Bank', 'required' => true],
            ['name' => 'fungsi', 'label' => 'Fungsi', 'type' => 'select', 'required' => true, 'options' => [
                'kasir' => 'Kasir',
                'office' => 'Office',
            ]],
            ['name' => 'keterangan', 'label' => 'Keterangan', 'type' => 'textarea'],
        ];
    }

    protected function storeRules(): array
    {
        return [
            'nama_bank' => ['required', 'string', 'max:100'],
            'fungsi' => ['required', 'in:kasir,office'],
            'keterangan' => ['nullable', 'string'],
        ];
    }

    protected function updateRules(Model $model): array
    {
        return $this->storeRules();
    }
}
