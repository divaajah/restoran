<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\UnitUsaha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(Request $request): View
    {
        $pesanans = Pesanan::query()
            ->with(['unitUsaha', 'user'])
            ->when($request->unit, fn ($q) => $q->where('id_unit', $request->unit))
            ->when($request->q, fn ($q) => $q->where(function ($b) use ($request) {
                $term = '%'.$request->q.'%';
                $b->where('kode_pesanan', 'like', $term)
                    ->orWhere('customer', 'like', $term);
            }))
            ->orderByDesc('tanggal_pesan')
            ->paginate(15)
            ->withQueryString();

        return view('pos.pesanan.index', [
            'pesanans' => $pesanans,
            'units' => UnitUsaha::query()->where('status', 1)->orderBy('nama_unit')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer' => ['required', 'string', 'max:100'],
            'tagihan' => ['required', 'numeric', 'min:0'],
            'id_unit' => ['nullable', 'integer', 'exists:tb_unit_usaha,id_unit'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $prefix = 'PESANAN-IBUD-'.now()->format('md');
        $seq = Pesanan::query()->where('kode_pesanan', 'like', $prefix.'%')->count() + 1;

        Pesanan::create([
            ...$validated,
            'kode_pesanan' => sprintf('%s-%02d', $prefix, $seq),
            'id_user' => Auth::user()?->id_user,
            'tanggal_pesan' => today(),
            'status' => 'open',
        ]);

        return redirect()->route('pos.pesanan.index')->with('success', 'Pesanan berhasil ditambahkan.');
    }

    public function updateStatus(int $id, string $status): RedirectResponse
    {
        $pesanan = Pesanan::query()->findOrFail($id);
        $pesanan->update(['status' => $status]);

        return back()->with('success', 'Status pesanan diperbarui.');
    }
}
