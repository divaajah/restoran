<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\Pegawai;
use App\Models\UnitUsaha;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class HrDataSeeder extends Seeder
{
    public function run(): void
    {
        $outlet = UnitUsaha::query()->where('nama_unit', 'Ikan Bakar Udin Dollar')->first();

        $pegawais = [
            ['no_pegawai' => '0203-22', 'nama_pegawai' => 'Kusmono', 'jabatan' => 'Steward'],
            ['no_pegawai' => '0204-22', 'nama_pegawai' => 'Sutrisno', 'jabatan' => 'C Service'],
            ['no_pegawai' => '0205-22', 'nama_pegawai' => 'Herman', 'jabatan' => 'Runner'],
            ['no_pegawai' => '0206-22', 'nama_pegawai' => 'Bambang', 'jabatan' => 'Assisten Koki'],
            ['no_pegawai' => '0207-22', 'nama_pegawai' => 'Joko', 'jabatan' => 'Koki Bakaran'],
            ['no_pegawai' => '0208-22', 'nama_pegawai' => 'Agus', 'jabatan' => 'Steward'],
            ['no_pegawai' => '0209-22', 'nama_pegawai' => 'Dedi', 'jabatan' => 'Runner'],
            ['no_pegawai' => '0210-22', 'nama_pegawai' => 'Rudi', 'jabatan' => 'C Service'],
        ];

        foreach ($pegawais as $row) {
            $pegawai = Pegawai::query()->firstOrCreate(
                ['no_pegawai' => $row['no_pegawai']],
                [
                    ...$row,
                    'id_unit' => $outlet?->id_unit,
                    'no_hp' => '08'.rand(1000000000, 9999999999),
                    'status' => 1,
                ]
            );

            if (! Absensi::query()->where('id_pegawai', $pegawai->id_pegawai)->exists()) {
                $jamMasuk = Carbon::createFromTime(10, rand(0, 15), rand(0, 59));
                $batas = Carbon::createFromTime(10, 0, 0);
                $telat = $jamMasuk->gt($batas) ? (int) $batas->diffInMinutes($jamMasuk) : 0;

                Absensi::create([
                    'id_pegawai' => $pegawai->id_pegawai,
                    'tanggal' => Carbon::today()->subDays(rand(0, 5)),
                    'jam_masuk' => $jamMasuk->format('H:i:s'),
                    'jam_keluar' => null,
                    'telat_menit' => $telat,
                    'status' => 'accepted',
                ]);
            }
        }
    }
}
