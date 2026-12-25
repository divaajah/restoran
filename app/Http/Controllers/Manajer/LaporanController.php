<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Services\LaporanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class LaporanController extends Controller
{
    public function __construct(
        private readonly LaporanService $laporanService
    ) {}

    public function index(Request $request): View
    {
        [$start, $end] = $this->resolveDateRange($request);

        return view('laporan.index', $this->buildReportData($start, $end));
    }

    public function exportPenjualan(Request $request): Response
    {
        [$start, $end] = $this->resolveDateRange($request);

        $data = $this->buildReportData($start, $end);
        $data['generatedAt'] = now();
        $data['generatedBy'] = Auth::user()->nama;

        $pdf = Pdf::loadView('laporan.pdf.penjualan', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-penjualan-'.date('Ymd-His').'.pdf');
    }

    private function resolveDateRange(Request $request): array
    {
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            return [
                Carbon::parse($request->tanggal_mulai)->startOfDay(),
                Carbon::parse($request->tanggal_selesai)->endOfDay(),
            ];
        }

        return [
            Carbon::now()->startOfMonth(),
            Carbon::now()->endOfDay(),
        ];
    }

    private function buildReportData(Carbon $start, Carbon $end): array
    {
        return [
            'tanggalMulai' => $start->copy()->startOfDay(),
            'tanggalSelesai' => $end->copy(),
            'summary' => $this->laporanService->getSalesSummary($start, $end),
            'topMenus' => $this->laporanService->getTopMenus($start, $end, 10),
            'chartByDate' => $this->laporanService->getSalesByDate($start, $end),
            'chartByPayment' => $this->laporanService->getSalesByPayment($start, $end),
            'transaksis' => $this->laporanService->getTransaksiDetail($start, $end),
        ];
    }
}
