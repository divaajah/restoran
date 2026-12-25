<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AktifitasController extends Controller
{
    public function index(Request $request): View
    {
        $query = Transaksi::query()->with('user')->orderByDesc('tanggal_transaksi');

        $aktifitas = $query->when($request->tanggal, fn ($q) => $q->whereDate('tanggal_transaksi', $request->tanggal))
            ->when(! $request->tanggal, fn ($q) => $q->whereDate('tanggal_transaksi', today()))
            ->limit(200)
            ->get();

        return view('pos.aktifitas.index', compact('aktifitas'));
    }

    public function export(Request $request): Response
    {
        $tanggal = $request->tanggal ?? today()->toDateString();

        $data = Transaksi::query()->with('user')->orderByDesc('tanggal_transaksi')
            ->whereDate('tanggal_transaksi', $tanggal)
            ->get();

        // Build CSV content
        $rows   = [];
        $rows[] = implode(',', ['No', 'Waktu', 'Kode Transaksi', 'Kasir', 'Tipe Penjualan', 'Total Bayar', 'Diskon', 'Metode Bayar', 'Status']);

        foreach ($data as $i => $t) {
            $rows[] = implode(',', [
                $i + 1,
                $t->tanggal_transaksi->format('H:i:s'),
                $t->kode_transaksi,
                $t->user?->nama ?? '-',
                $t->tipe_penjualan ?? '-',
                $t->total_bayar,
                $t->diskon,
                ucfirst($t->metode_bayar),
                ucfirst($t->status),
            ]);
        }

        $csv      = implode("\n", $rows);
        $filename = 'aktivitas-pos-' . $tanggal . '.csv';

        return response($csv, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
