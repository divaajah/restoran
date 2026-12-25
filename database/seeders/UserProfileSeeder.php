<?php

namespace Database\Seeders;

use App\Models\UnitUsaha;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserProfileSeeder extends Seeder
{
    public function run(): void
    {
        $outlet = UnitUsaha::query()->where('nama_unit', 'Ikan Bakar Udin Dollar')->first();
        $gudang = UnitUsaha::query()->where('nama_unit', 'GUDANG PUSAT')->first();

        $profiles = [
            'manajer@restoran.com' => [
                'username' => 'manajerudin',
                'nama' => 'Siti Manajer',
                'jabatan' => 'Manager Operasional',
                'alamat' => 'Jl. Melati No. 12, Jakarta',
                'telpon' => '081298765432',
                'tanggal_masuk' => '2021-03-01',
                'keterangan' => 'Manajer outlet dan laporan',
                'units' => [
                    [$outlet, 'Manager Outlet'],
                    [$gudang, 'Manager Gudang'],
                ],
            ],
            'kasir@restoran.com' => [
                'username' => 'kasir1',
                'nama' => 'Andi Kasir',
                'jabatan' => 'Kasir',
                'alamat' => 'Jl. Mawar No. 5, Jakarta',
                'telpon' => '081211223344',
                'tanggal_masuk' => '2022-06-10',
                'keterangan' => 'Kasir shift pagi',
                'units' => [
                    [$outlet, 'Kasir Outlet'],
                ],
            ],
        ];

        foreach ($profiles as $email => $data) {
            $user = User::query()->where('email', $email)->first();
            if (! $user) {
                continue;
            }

            $units = $data['units'];
            unset($data['units']);

            $user->update($data);

            $sync = [];
            foreach ($units as [$unit, $jabatan]) {
                if ($unit) {
                    $sync[$unit->id_unit] = ['jabatan' => $jabatan];
                }
            }
            $user->unitUsahas()->sync($sync);
        }
    }
}
