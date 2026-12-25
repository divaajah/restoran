<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Models\Transaksi;
use App\Models\UnitUsaha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class ShiftController extends Controller
{
    public function index(): View
    {
        $shift = Shift::query()
            ->with(['unitUsaha', 'user'])
            ->where('id_user', Auth::id())
            ->where('status', 'open')
            ->latest('waktu_mulai')
            ->first();

        $penjualan = 0;
        $pesanan = 0;
        $paymentSummary = collect();
        $totalRefund = 0;

        if ($shift) {
            $transaksiIds = Transaksi::query()
                ->where('id_user', Auth::id())
                ->where('status', 'selesai')
                ->where('tanggal_transaksi', '>=', $shift->waktu_mulai)
                ->pluck('id_transaksi');

            $penjualan = (float) Transaksi::query()
                ->where('id_transaksi', 'in', $transaksiIds) // just use the calculated ones
                ->sum('total_bayar');
                
            $penjualan = (float) Transaksi::query()
                ->where('id_user', Auth::id())
                ->where('status', 'selesai')
                ->where('tanggal_transaksi', '>=', $shift->waktu_mulai)
                ->sum('total_bayar');

            // Total refund (voided transactions)
            $totalRefund = (float) Transaksi::query()
                ->where('id_user', Auth::id())
                ->where('status', 'void')
                ->where('tanggal_transaksi', '>=', $shift->waktu_mulai)
                ->sum('total_bayar');

            $paymentSummary = \App\Models\TransaksiPembayaran::query()
                ->whereIn('id_transaksi', $transaksiIds)
                ->selectRaw('jenis, count(*) as count, sum(nominal) as total')
                ->groupBy('jenis')
                ->get();
        }

        return view('pos.shift.index', [
            'shift' => $shift,
            'penjualan' => $penjualan,
            'pesanan' => $shift?->total_pesanan ?? 0,
            'kasKecil' => $shift?->total_kas_kecil ?? 0,
            'paymentSummary' => $paymentSummary,
            'totalRefund' => $totalRefund,
            'units' => UnitUsaha::query()->where('status', 1)->get(),
        ]);
    }

    public function buka(Request $request): RedirectResponse
    {
        if (Shift::query()->where('id_user', Auth::id())->where('status', 'open')->exists()) {
            return back()->with('error', 'Anda masih memiliki shift yang terbuka.');
        }

        $validated = $request->validate([
            'id_unit' => ['nullable', 'integer', 'exists:tb_unit_usaha,id_unit'],
            'saldo_awal' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string'],
        ]);

        Shift::create([
            ...$validated,
            'id_user' => Auth::id(),
            'waktu_mulai' => now(),
            'status' => 'open',
        ]);

        return redirect()->route('pos.shift.index')->with('success', 'Shift berhasil dibuka.');
    }

    public function tutup(Request $request): RedirectResponse
    {
        $shift = Shift::query()
            ->where('id_user', Auth::id())
            ->where('status', 'open')
            ->firstOrFail();

        $validated = $request->validate([
            'saldo_akhir' => ['required', 'numeric', 'min:0'],
            'keterangan_tutup' => ['nullable', 'string'],
        ]);

        $penjualan = (float) Transaksi::query()
            ->where('id_user', Auth::id())
            ->where('status', 'selesai')
            ->where('tanggal_transaksi', '>=', $shift->waktu_mulai)
            ->sum('total_bayar');

        $shift->update([
            'waktu_selesai' => now(),
            'saldo_akhir' => $validated['saldo_akhir'],
            'penjualan' => $penjualan,
            'keterangan' => trim(($shift->keterangan ?? '')."\n".($validated['keterangan_tutup'] ?? '')),
            'status' => 'closed',
        ]);

        return redirect()->route('pos.shift.index')->with('success', 'Shift berhasil ditutup.');
    }

    public function cetak(): Response
    {
        $shift = Shift::query()
            ->with(['unitUsaha', 'user'])
            ->where('id_user', Auth::id())
            ->where('status', 'open')
            ->latest('waktu_mulai')
            ->firstOrFail();

        $transaksiIds = Transaksi::query()
            ->where('id_user', Auth::id())
            ->where('status', 'selesai')
            ->where('tanggal_transaksi', '>=', $shift->waktu_mulai)
            ->pluck('id_transaksi');

        $penjualan = (float) Transaksi::query()
            ->whereIn('id_transaksi', $transaksiIds)
            ->sum('total_bayar');

        $totalRefund = (float) Transaksi::query()
            ->where('id_user', Auth::id())
            ->where('status', 'dibatalkan')
            ->where('tanggal_transaksi', '>=', $shift->waktu_mulai)
            ->sum('total_bayar');

        $paymentSummary = \App\Models\TransaksiPembayaran::query()
            ->whereIn('id_transaksi', $transaksiIds)
            ->selectRaw('jenis, count(*) as count, sum(nominal) as total')
            ->groupBy('jenis')
            ->get();
            
        $itemsSold = \App\Models\DetailTransaksi::query()
            ->whereIn('id_transaksi', $transaksiIds)
            ->selectRaw('nama_menu, sum(jumlah) as qty, sum(subtotal) as total')
            ->groupBy('nama_menu')
            ->get();

        $data = [
            'shift' => $shift,
            'penjualan' => $penjualan,
            'totalRefund' => $totalRefund,
            'paymentSummary' => $paymentSummary,
            'itemsSold' => $itemsSold,
            'generatedAt' => now(),
            'generatedBy' => Auth::user()->nama,
        ];

        $pdf = Pdf::loadView('pos.shift.pdf', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download('shift-saat-ini-'.date('Ymd-His').'.pdf');
    }
}
