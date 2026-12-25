<?php

namespace App\Services;

use App\Models\BahanBaku;
use App\Models\StokBahan;
use Illuminate\Support\Facades\DB;

class StockGudangService
{
    public function getOrCreate(int $idBahan, ?int $idUnit = null): StokBahan
    {
        return StokBahan::query()->firstOrCreate(
            ['id_bahan' => $idBahan, 'id_unit' => $idUnit],
            [
                'hpp' => 0,
                'limit_stok' => 3,
                'stok_last' => 0,
                'qty_masuk' => 0,
                'qty_keluar' => 0,
                'qty_waste' => 0,
                'qty_stok' => 0,
                'tanggal_snapshot' => today(),
            ]
        );
    }

    public function recalculate(StokBahan $stok): StokBahan
    {
        $stok->qty_stok = round(
            (float) $stok->stok_last + (float) $stok->qty_masuk - (float) $stok->qty_keluar - (float) $stok->qty_waste,
            3
        );
        
        if ($stok->qty_stok <= 0) {
            $stok->hpp = 0;
        }

        $stok->save();

        return $stok;
    }

    public function tambahMasuk(int $idBahan, float $qty, ?int $idUnit = null, ?float $hppBaru = null): StokBahan
    {
        return DB::transaction(function () use ($idBahan, $qty, $idUnit, $hppBaru) {
            $stok = $this->getOrCreate($idBahan, $idUnit);

            if ($hppBaru !== null && $hppBaru > 0) {
                $totalQty = max(0.001, (float) $stok->qty_stok + $qty);
                $stok->hpp = round(
                    (((float) $stok->hpp * (float) $stok->qty_stok) + ($hppBaru * $qty)) / $totalQty,
                    2
                );
            }

            $stok->qty_masuk = round((float) $stok->qty_masuk + $qty, 3);

            return $this->recalculate($stok);
        });
    }

    public function kurangiMasuk(int $idBahan, float $qty, ?int $idUnit = null): StokBahan
    {
        return DB::transaction(function () use ($idBahan, $qty, $idUnit) {
            $stok = $this->getOrCreate($idBahan, $idUnit);
            
            // Mengurangi qty_masuk, jangan sampai minus di bawah 0 jika terjadi anomali data
            $stok->qty_masuk = max(0, round((float) $stok->qty_masuk - $qty, 3));

            return $this->recalculate($stok);
        });
    }

    public function tambahKeluar(int $idBahan, float $qty, ?int $idUnit = null): StokBahan
    {
        return DB::transaction(function () use ($idBahan, $qty, $idUnit) {
            $stok = $this->getOrCreate($idBahan, $idUnit);
            $stok->qty_keluar = round((float) $stok->qty_keluar + $qty, 3);

            return $this->recalculate($stok);
        });
    }

    public function kurangiKeluar(int $idBahan, float $qty, ?int $idUnit = null): StokBahan
    {
        return DB::transaction(function () use ($idBahan, $qty, $idUnit) {
            $stok = $this->getOrCreate($idBahan, $idUnit);
            $stok->qty_keluar = max(0, round((float) $stok->qty_keluar - $qty, 3));

            return $this->recalculate($stok);
        });
    }

    public function tambahWaste(int $idBahan, float $qty, ?int $idUnit = null): StokBahan
    {
        return DB::transaction(function () use ($idBahan, $qty, $idUnit) {
            $stok = $this->getOrCreate($idBahan, $idUnit);
            $stok->qty_waste = round((float) $stok->qty_waste + $qty, 3);

            return $this->recalculate($stok);
        });
    }

    public function kurangiWaste(int $idBahan, float $qty, ?int $idUnit = null): StokBahan
    {
        return DB::transaction(function () use ($idBahan, $qty, $idUnit) {
            $stok = $this->getOrCreate($idBahan, $idUnit);
            $stok->qty_waste = max(0, round((float) $stok->qty_waste - $qty, 3));

            return $this->recalculate($stok);
        });
    }

    public function sesuaikanOpname(int $idBahan, float $qtyFisik, ?int $idUnit = null): StokBahan
    {
        return DB::transaction(function () use ($idBahan, $qtyFisik, $idUnit) {
            $stok = $this->getOrCreate($idBahan, $idUnit);

            // Reset semua qty dan set stok ke nilai fisik hasil opname
            $stok->stok_last = $qtyFisik;
            $stok->qty_masuk = 0;
            $stok->qty_keluar = 0;
            $stok->qty_waste = 0;
            $stok->qty_stok = $qtyFisik;
            $stok->tanggal_snapshot = today();
            $stok->save();

            return $stok;
        });
    }

    public function syncSemuaBahan(?int $idUnit = null): void
    {
        BahanBaku::query()->where('status', 1)->each(function (BahanBaku $bahan) use ($idUnit) {
            $this->getOrCreate($bahan->id_bahan, $idUnit);
        });
    }

    public function generateNomor(string $prefix, string $table): string
    {
        $date = now()->format('ymd');
        $base = $prefix.'-'.$date.'-';
        $last = DB::table($table)
            ->where('nomor', 'like', $base.'%')
            ->orderByDesc('nomor')
            ->value('nomor');

        $seq = $last ? ((int) substr($last, -2)) + 1 : 1;

        return $base.str_pad((string) $seq, 2, '0', STR_PAD_LEFT);
    }
}

