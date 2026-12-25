<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Services\LaporanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class PosLaporanController extends Controller
{
    public function __construct(
        private readonly LaporanService $laporanService
    ) {}

    public function penjualan(Request $request): View
    {
        [$start, $end] = $this->resolveDateRange($request);
        $userId = $this->scopedUserId();

        return view('pos.laporan.penjualan', $this->buildReportData($start, $end, $userId));
    }

    public function exportPenjualan(Request $request): Response
    {
        [$start, $end] = $this->resolveDateRange($request);
        $userId = $this->scopedUserId();

        $data = $this->buildReportData($start, $end, $userId);
        $data['generatedAt'] = now();
        $data['generatedBy'] = Auth::user()->nama;

        $pdf = Pdf::loadView('laporan.pdf.penjualan', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-penjualan-pos-'.date('Ymd-His').'.pdf');
    }

    public function shift(Request $request): View
    {
        $query = Shift::query()
            ->with(['user', 'unitUsaha'])
            ->where('status', 'closed')
            ->orderByDesc('waktu_selesai');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('waktu_mulai', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('waktu_mulai', '<=', $request->tanggal_selesai);
        }

        $userId = $this->scopedUserId();
        if ($userId !== null) {
            $query->where('id_user', $userId);
        }

        $shifts = $query->paginate(15)->withQueryString();

        return view('pos.laporan.shift', compact('shifts'));
    }

    public function exportShift(Request $request): Response
    {
        $query = Shift::query()
            ->with(['user', 'unitUsaha'])
            ->where('status', 'closed')
            ->orderByDesc('waktu_selesai');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('waktu_mulai', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('waktu_mulai', '<=', $request->tanggal_selesai);
        }

        $userId = $this->scopedUserId();
        if ($userId !== null) {
            $query->where('id_user', $userId);
        }

        $shifts = $query->get();
        
        $data = [
            'shifts' => $shifts,
            'request' => $request,
            'generatedAt' => now(),
            'generatedBy' => Auth::user()->nama,
        ];

        $pdf = Pdf::loadView('laporan.pdf.shift', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-shift-'.date('Ymd-His').'.pdf');
    }

    private function scopedUserId(): ?int
    {
        // Kasir dan manager harus melihat laporan penjualan outlet penuh,
        // bukan hanya transaksi pribadi kasir.
        return null;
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

    private function buildReportData(Carbon $start, Carbon $end, ?int $userId): array
    {
        return [
            'tanggalMulai' => $start->copy()->startOfDay(),
            'tanggalSelesai' => $end->copy()->startOfDay(),
            'summary' => $this->laporanService->getSalesSummary($start, $end, $userId),
            'topMenus' => $this->laporanService->getTopMenus($start, $end, 10, $userId),
            'chartByDate' => $this->laporanService->getSalesByDate($start, $end, $userId),
            'chartByPayment' => $this->laporanService->getSalesByPayment($start, $end, $userId),
            'transaksis' => $this->laporanService->getTransaksiDetail($start, $end, $userId),
            'isPosLaporan' => true,
        ];
    }
}
