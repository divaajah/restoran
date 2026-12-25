<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(Request $request): View
    {
        $items = Supplier::query()
            ->where('status', 1)
            ->when($request->q, fn ($q) => $q->where('nama_supplier', 'like', '%'.$request->q.'%'))
            ->orderBy('nama_supplier')
            ->paginate(15)
            ->withQueryString();

        return view('gudang.supplier.index', compact('items'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_supplier' => ['required', 'string', 'max:150'],
            'telpon' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string'],
            'keterangan' => ['nullable', 'string'],
        ]);

        Supplier::create([...$validated, 'status' => 1]);

        return back()->with('success', 'Supplier ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $supplier = Supplier::query()->findOrFail($id);
        $validated = $request->validate([
            'nama_supplier' => ['required', 'string', 'max:150'],
            'telpon' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $supplier->update($validated);

        return back()->with('success', 'Supplier diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        Supplier::query()->findOrFail($id)->update(['status' => 0]);

        return back()->with('success', 'Supplier dinonaktifkan.');
    }
}
