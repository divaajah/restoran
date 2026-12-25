<?php

namespace Database\Seeders;

use App\Models\UnitUsaha;
use Illuminate\Database\Seeder;

class UnitUsahaSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['nama_unit' => 'Ikan Bakar Udin Dollar', 'deskripsi' => 'Outlet restoran utama', 'status' => 1],
            ['nama_unit' => 'GUDANG PUSAT', 'deskripsi' => 'Pusat distribusi dan gudang', 'status' => 1],
        ];

        foreach ($units as $unit) {
            UnitUsaha::create($unit);
        }
    }
}
