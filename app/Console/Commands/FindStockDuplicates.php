<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FindStockDuplicates extends Command
{
    protected $signature = 'stock:find-duplicates';

    protected $description = 'Find duplicate stock rows in tb_stok_bahan grouped by id_bahan';

    public function handle()
    {
        $duplicates = DB::table('tb_stok_bahan')
            ->select('id_bahan', DB::raw('count(*) as cnt'), DB::raw('sum(qty_masuk) as masuk'), DB::raw('sum(qty_keluar) as keluar'), DB::raw('sum(qty_waste) as waste'))
            ->groupBy('id_bahan')
            ->having('cnt', '>', 1)
            ->orderByDesc('cnt')
            ->get();

        if ($duplicates->isEmpty()) {
            $this->info('No duplicate stock rows found.');
            return 0;
        }

        foreach ($duplicates as $d) {
            $bahan = DB::table('tb_bahan_baku')->where('id_bahan', $d->id_bahan)->value('nama_item') ?? '(unknown)';
            $this->line("\nBahan: {$bahan} (id_bahan={$d->id_bahan}) — rows={$d->cnt}, masuk={$d->masuk}, keluar={$d->keluar}, waste={$d->waste}");

            $rows = DB::table('tb_stok_bahan')->where('id_bahan', $d->id_bahan)->get();
            $this->table(
                ['id_stok','id_unit','qty_masuk','qty_keluar','qty_waste','updated_at'], 
                $rows->map(fn($r) => [
                    'id_stok' => $r->id_stok,
                    'id_unit' => $r->id_unit,
                    'qty_masuk' => $r->qty_masuk,
                    'qty_keluar' => $r->qty_keluar,
                    'qty_waste' => $r->qty_waste,
                    'updated_at' => $r->updated_at,
                ])->toArray()
            );
        }

        $this->info("\nScan complete. Review above duplicates and confirm if you want to merge or remove them.");
        return 0;
    }
}
