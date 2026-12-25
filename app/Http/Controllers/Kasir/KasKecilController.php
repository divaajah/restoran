<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\KasKecil;
use App\Models\Shift;
use App\Models\UnitUsaha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KasKecilController extends Controller
{
    public function index(Request $request): View
    {
        $items = KasKecil::query()
            ->when($request->unit, fn ($q) => $q->where('id_unit', $request->unit))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        $saldo = KasKecil::query()
            ->when($request->unit, fn ($q) => $q->where('id_unit', $request->unit))
            ->sum('nominal');

        return view('pos.kas-kecil.index', [
            'items' => $items,
            'saldo' => $saldo,
            'units' => UnitUsaha::query()->where('status', 1)->get(),
            'banks' => Bank::query()->where('status', 1)->orderBy('nama_bank')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_transaksi' => ['required', 'string', 'max:150'],
            'bank' => ['nullable', 'string', 'max:80'],
            'akun' => ['nullable', 'string', 'max:80'],
            'nominal' => ['required', 'numeric'],
            'keterangan' => ['nullable', 'string'],
            'id_unit' => ['nullable', 'integer', 'exists:tb_unit_usaha,id_unit'],
        ]);

        $shift = Shift::query()->where('id_user', Auth::id())->where('status', 'open')->first();

        KasKecil::create([
            ...$validated,
            'id_shift' => $shift?->id_shift,
            'id_user' => Auth::id(),
        ]);

        if ($shift) {
            $shift->increment('total_kas_kecil', abs($validated['nominal']));
        }

        return redirect()->route('pos.kas-kecil.index')->with('success', 'Data kas kecil disimpan.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = KasKecil::findOrFail($id);

        if ($item->shift) {
            $item->shift->decrement('total_kas_kecil', abs($item->nominal));
        }

        $item->delete();

        return redirect()->route('pos.kas-kecil.index')->with('success', 'Data kas kecil dihapus.');
    }
}
