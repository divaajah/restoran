<?php

namespace Database\Seeders;

use App\Models\DetailTransaksi;
use App\Models\Menu;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        $menus = Menu::all();
        $metodeBayar = ['tunai', 'transfer', 'qris', 'debit', 'kredit'];
        $kodeCounterPerDay = [];

        for ($i = 1; $i <= 50; $i++) {
            $tanggal = Carbon::createFromTimestamp(
                random_int(
                    Carbon::parse('2024-01-01')->timestamp,
                    Carbon::parse('2024-12-31 23:59:59')->timestamp
                )
            );

            $dateKey = $tanggal->format('Ymd');
            $kodeCounterPerDay[$dateKey] = ($kodeCounterPerDay[$dateKey] ?? 0) + 1;
            $kodeTransaksi = sprintf(
                'TRX-%s-%04d',
                $dateKey,
                $kodeCounterPerDay[$dateKey]
            );

            $jumlahItem = random_int(2, 5);
            $selectedMenus = $this->pickRandomMenus($menus, $jumlahItem);

            $totalHarga = 0;
            $details = [];

            foreach ($selectedMenus as $menu) {
                $jumlah = random_int(1, 3);
                $subtotal = round($menu->harga * $jumlah, 2);
                $totalHarga += $subtotal;

                $details[] = [
                    'id_menu' => $menu->id_menu,
                    'nama_menu' => $menu->nama_menu,
                    'harga_satuan' => $menu->harga,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal,
                ];
            }

            $diskon = 0;
            $totalBayar = round($totalHarga - $diskon, 2);
            $metode = $metodeBayar[array_rand($metodeBayar)];

            $uangBayar = null;
            $kembalian = null;

            if ($metode === 'tunai') {
                $uangBayar = $totalBayar + (random_int(0, 5) * 1000);
                $kembalian = round($uangBayar - $totalBayar, 2);
            }

            $transaksi = Transaksi::create([
                'kode_transaksi' => $kodeTransaksi,
                'id_user' => 3,
                'total_harga' => $totalHarga,
                'diskon' => $diskon,
                'total_bayar' => $totalBayar,
                'metode_bayar' => $metode,
                'uang_bayar' => $uangBayar,
                'kembalian' => $kembalian,
                'status' => 'selesai',
                'tanggal_transaksi' => $tanggal,
            ]);

            foreach ($details as $detail) {
                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_menu' => $detail['id_menu'],
                    'nama_menu' => $detail['nama_menu'],
                    'harga_satuan' => $detail['harga_satuan'],
                    'jumlah' => $detail['jumlah'],
                    'subtotal' => $detail['subtotal'],
                    'created_at' => $tanggal,
                ]);
            }
        }
    }

    /**
     * @param  Collection<int, Menu>  $menus
     * @return Collection<int, Menu>
     */
    private function pickRandomMenus(Collection $menus, int $count): Collection
    {
        return $menus->random(min($count, $menus->count()));
    }
}
