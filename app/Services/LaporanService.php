<?php

namespace App\Services;

use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LaporanService
{
    public function getSalesSummary(Carbon $start, Carbon $end, ?int $userId = null): array
    {
        $query = Transaksi::query()
            ->where('status', 'selesai')
            ->whereDate('tanggal_transaksi', '>=', $start)
            ->whereDate('tanggal_transaksi', '<=', $end);

        if ($userId !== null) {
            $query->where('id_user', $userId);
        }

        $totalTransaksi = (clone $query)->count();
        $totalPendapatan = (float) (clone $query)->sum('total_bayar');

        $totalItemTerjual = DetailTransaksi::query()
            ->whereIn('id_transaksi', function ($sub) use ($start, $end, $userId) {
                $sub->select('id_transaksi')
                    ->from('tb_transaksi')
                    ->where('status', 'selesai')
                    ->whereDate('tanggal_transaksi', '>=', $start)
                    ->whereDate('tanggal_transaksi', '<=', $end);
                if ($userId !== null) {
                    $sub->where('id_user', $userId);
                }
            })
            ->sum('jumlah');

        return [
            'total_transaksi' => $totalTransaksi,
            'total_pendapatan' => $totalPendapatan,
            'rata_rata_transaksi' => $totalTransaksi > 0 ? round($totalPendapatan / $totalTransaksi, 2) : 0,
            'total_item_terjual' => (int) $totalItemTerjual,
        ];
    }

    public function getTopMenus(Carbon $start, Carbon $end, int $limit = 10, ?int $userId = null): Collection
    {
        return DetailTransaksi::query()
            ->join('tb_menu', 'tb_detail_transaksi.id_menu', '=', 'tb_menu.id_menu')
            ->join('tb_kategori', 'tb_menu.id_kategori', '=', 'tb_kategori.id_kategori')
            ->join('tb_transaksi', 'tb_detail_transaksi.id_transaksi', '=', 'tb_transaksi.id_transaksi')
            ->where('tb_transaksi.status', 'selesai')
            ->whereDate('tb_transaksi.tanggal_transaksi', '>=', $start)
            ->whereDate('tb_transaksi.tanggal_transaksi', '<=', $end)
            ->when($userId !== null, fn ($q) => $q->where('tb_transaksi.id_user', $userId))
            ->select(
                'tb_menu.id_menu',
                'tb_menu.nama_menu',
                'tb_kategori.nama_kategori',
                DB::raw('SUM(tb_detail_transaksi.jumlah) as total_terjual'),
                DB::raw('SUM(tb_detail_transaksi.subtotal) as total_pendapatan')
            )
            ->groupBy('tb_menu.id_menu', 'tb_menu.nama_menu', 'tb_kategori.nama_kategori')
            ->orderByDesc('total_terjual')
            ->limit($limit)
            ->get();
    }

    public function getSalesByDate(Carbon $start, Carbon $end, ?int $userId = null): array
    {
        $rows = Transaksi::query()
            ->where('status', 'selesai')
            ->whereDate('tanggal_transaksi', '>=', $start)
            ->whereDate('tanggal_transaksi', '<=', $end)
            ->when($userId !== null, fn ($q) => $q->where('id_user', $userId))
            ->select(
                DB::raw('DATE(tanggal_transaksi) as tanggal'),
                DB::raw('SUM(total_bayar) as total')
            )
            ->groupBy(DB::raw('DATE(tanggal_transaksi)'))
            ->orderBy('tanggal')
            ->get();

        return [
            'labels' => $rows->map(fn ($r) => Carbon::parse($r->tanggal)->format('d/m'))->toArray(),
            'data' => $rows->map(fn ($r) => (float) $r->total)->toArray(),
        ];
    }

    public function getSalesByPayment(Carbon $start, Carbon $end, ?int $userId = null): array
    {
        $metodeLabels = [
            'tunai' => 'Tunai',
            'transfer' => 'Transfer',
            'qris' => 'QRIS',
            'debit' => 'Debit',
            'kredit' => 'Kredit',
        ];

        $rows = Transaksi::query()
            ->where('status', 'selesai')
            ->whereDate('tanggal_transaksi', '>=', $start)
            ->whereDate('tanggal_transaksi', '<=', $end)
            ->when($userId !== null, fn ($q) => $q->where('id_user', $userId))
            ->select('metode_bayar', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('metode_bayar')
            ->get();

        return [
            'labels' => $rows->map(fn ($r) => $metodeLabels[$r->metode_bayar] ?? ucfirst($r->metode_bayar))->toArray(),
            'data' => $rows->pluck('jumlah')->map(fn ($v) => (int) $v)->toArray(),
        ];
    }

    public function getTransaksiDetail(Carbon $start, Carbon $end, ?int $userId = null): Collection
    {
        return Transaksi::query()
            ->with('user')
            ->where('status', 'selesai')
            ->whereDate('tanggal_transaksi', '>=', $start)
            ->whereDate('tanggal_transaksi', '<=', $end)
            ->when($userId !== null, fn ($q) => $q->where('id_user', $userId))
            ->orderByDesc('tanggal_transaksi')
            ->get();
    }
}
