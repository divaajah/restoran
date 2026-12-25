<?php

namespace App\Http\Controllers\Gudang\Concerns;

use App\Models\BahanBaku;
use App\Models\Kategori;
use App\Models\UnitUsaha;
use Illuminate\Support\Collection;

trait GudangHelpers
{
    protected function units(): Collection
    {
        return UnitUsaha::query()->where('status', 1)->orderBy('nama_unit')->get();
    }

    protected function bahanOptions(): Collection
    {
        return BahanBaku::query()
            ->with('kategori')
            ->where('status', 1)
            ->orderBy('nama_item')
            ->get();
    }

    protected function kategoriBahanOptions(): Collection
    {
        return Kategori::query()
            ->where('status', 1)
            ->where(function ($q) {
                $q->where('fungsi', 'bahan')->orWhere('fungsi', 'umum');
            })
            ->orderBy('nama_kategori')
            ->get();
    }
}
