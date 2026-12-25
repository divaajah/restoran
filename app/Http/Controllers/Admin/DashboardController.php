<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PermintaanBahan;
use App\Models\StokBahan;
use App\Services\DashboardService;
use App\Services\StockGudangService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService,
        private readonly StockGudangService $stockGudangService,
    ) {}

    public function index(): View
    {
        $user = Auth::user();
        $role = $user->role ?? '';
        $isFullDashboard = in_array($role, ['manajer', 'kasir'], true);
        $isGudangDashboard = $role === 'gudang';

        $data = [
            'role' => $role,
            'isFullDashboard' => $isFullDashboard,
            'isGudangDashboard' => $isGudangDashboard,
            'user' => $user,
        ];

        if ($isGudangDashboard) {
            $this->stockGudangService->syncSemuaBahan();
            $stoks = StokBahan::query()->get();
            $data += [
                'stokKritis' => $stoks->filter(fn ($s) => $s->isBelowLimit())->count(),
                'permintaanPending' => PermintaanBahan::query()->whereIn('status', ['pending', 'approved'])->count(),
                'totalNilaiStok' => $stoks->sum(fn ($s) => $s->total_hpp),
                'totalBahan' => $stoks->count(),
            ];
        } elseif ($isFullDashboard) {
            $user->load('unitUsahas');

            $data += [
                'summary' => $this->dashboardService->getSummary(),
                'topMenus' => $this->dashboardService->getTopMenus(),
                'chartData' => $this->dashboardService->getChartData(),
                'trends' => $this->dashboardService->getTrends(),
                'recentTransactions' => $this->dashboardService->getRecentTransactions(),
                'outletUnits' => $user->unitUsahas,
            ];
        } else {
            $data['kasirSummary'] = $this->dashboardService->getKasirSummary();
        }

        return view('dashboard.index', $data);
    }
}
