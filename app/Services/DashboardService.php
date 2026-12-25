<?php

namespace App\Services;

use App\Models\DetailTransaksi;
use App\Models\Menu;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    private const HARI_LABEL = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

    public function getSummary(): array
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        return [
            'total_transaksi_hari_ini' => Transaksi::query()
                ->where('status', 'selesai')
                ->whereDate('tanggal_transaksi', $today)
                ->count(),
            'total_penjualan_hari_ini' => (float) Transaksi::query()
                ->where('status', 'selesai')
                ->whereDate('tanggal_transaksi', $today)
                ->sum('total_bayar'),
            'total_penjualan_bulan_ini' => (float) Transaksi::query()
                ->where('status', 'selesai')
                ->whereBetween('tanggal_transaksi', [$startOfMonth, $endOfMonth])
                ->sum('total_bayar'),
            'total_menu_aktif' => Menu::query()
                ->where('status', 'tersedia')
                ->count(),
            'total_menu_habis' => Menu::query()
                ->where('status', 'habis')
                ->count(),
            'total_transaksi_bulan_ini' => Transaksi::query()
                ->where('status', 'selesai')
                ->whereBetween('tanggal_transaksi', [$startOfMonth, $endOfMonth])
                ->count(),
            'transaksi_pending' => Transaksi::query()
                ->where('status', 'pending')
                ->count(),
            'transaksi_dibatalkan_hari_ini' => Transaksi::query()
                ->where('status', 'dibatalkan')
                ->whereDate('tanggal_transaksi', $today)
                ->count(),
        ];
    }

    public function getKasirSummary(): array
    {
        $today = Carbon::today();

        return [
            'transaksi_hari_ini' => Transaksi::query()
                ->where('status', 'selesai')
                ->whereDate('tanggal_transaksi', $today)
                ->count(),
            'penjualan_hari_ini' => (float) Transaksi::query()
                ->where('status', 'selesai')
                ->whereDate('tanggal_transaksi', $today)
                ->sum('total_bayar'),
        ];
    }

    public function getTopMenus(int $limit = 5): array
    {
        return DetailTransaksi::query()
            ->join('tb_menu', 'tb_detail_transaksi.id_menu', '=', 'tb_menu.id_menu')
            ->select(
                'tb_menu.nama_menu',
                DB::raw('SUM(tb_detail_transaksi.jumlah) as total_terjual'),
                DB::raw('SUM(tb_detail_transaksi.subtotal) as total_pendapatan')
            )
            ->groupBy('tb_menu.id_menu', 'tb_menu.nama_menu')
            ->orderByDesc('total_terjual')
            ->limit($limit)
            ->get()
            ->map(fn ($row) => [
                'nama_menu' => $row->nama_menu,
                'total_terjual' => (int) $row->total_terjual,
                'total_pendapatan' => (float) $row->total_pendapatan,
            ])
            ->all();
    }

    public function getChartData(): array
    {
        $labels = [];
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = self::HARI_LABEL[$date->dayOfWeek];
            $data[] = (float) Transaksi::query()
                ->where('status', 'selesai')
                ->whereDate('tanggal_transaksi', $date)
                ->sum('total_bayar');
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    /**
     * Tren 7 hari untuk sparkline kartu KPI + perbandingan periode sebelumnya.
     * Semua angka diambil dari transaksi berstatus selesai.
     */
    public function getTrends(): array
    {
        $today = Carbon::today();
        $start = $today->copy()->subDays(13);

        $rows = Transaksi::query()
            ->where('status', 'selesai')
            ->whereDate('tanggal_transaksi', '>=', $start)
            ->selectRaw('DATE(tanggal_transaksi) as tanggal, COUNT(*) as jumlah, SUM(total_bayar) as nilai')
            ->groupBy('tanggal')
            ->get()
            ->keyBy(fn ($row) => (string) $row->tanggal);

        $transaksiHarian = [];
        $penjualanHarian = [];

        for ($i = 13; $i >= 0; $i--) {
            $key = $today->copy()->subDays($i)->toDateString();
            $row = $rows->get($key);
            $transaksiHarian[] = (int) ($row->jumlah ?? 0);
            $penjualanHarian[] = (float) ($row->nilai ?? 0);
        }

        $lastMonthStart = Carbon::now()->subMonthNoOverflow()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonthNoOverflow()->endOfMonth();

        $penjualanBulanLalu = (float) Transaksi::query()
            ->where('status', 'selesai')
            ->whereBetween('tanggal_transaksi', [$lastMonthStart, $lastMonthEnd])
            ->sum('total_bayar');

        $penjualanBulanIni = (float) Transaksi::query()
            ->where('status', 'selesai')
            ->whereBetween('tanggal_transaksi', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->sum('total_bayar');

        return [
            // 7 hari terakhir untuk sparkline
            'transaksi' => array_slice($transaksiHarian, 7),
            'penjualan' => array_slice($penjualanHarian, 7),
            // Perbandingan 7 hari terakhir vs 7 hari sebelumnya
            'delta_transaksi' => self::percentChange(
                array_sum(array_slice($transaksiHarian, 0, 7)),
                array_sum(array_slice($transaksiHarian, 7)),
            ),
            'delta_penjualan' => self::percentChange(
                array_sum(array_slice($penjualanHarian, 0, 7)),
                array_sum(array_slice($penjualanHarian, 7)),
            ),
            // Bulan ini vs bulan lalu
            'delta_penjualan_bulan' => self::percentChange($penjualanBulanLalu, $penjualanBulanIni),
        ];
    }

    /**
     * Persentase perubahan; null bila tidak ada pembanding.
     */
    private static function percentChange(float $before, float $after): ?float
    {
        if ($before <= 0.0) {
            return null;
        }

        return round((($after - $before) / $before) * 100, 1);
    }

    public function getRecentTransactions(int $limit = 5): Collection
    {
        return Transaksi::query()
            ->with('user')
            ->orderByDesc('tanggal_transaksi')
            ->limit($limit)
            ->get();
    }
}
