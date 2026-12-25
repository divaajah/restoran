<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index(): View
    {
        $kategoris = Kategori::query()
            ->withCount('menu')
            ->when(request('q'), fn ($q) => $q->where('nama_kategori', 'like', '%'.request('q').'%')
                ->orWhere('fungsi', 'like', '%'.request('q').'%'))
            ->orderBy('nama_kategori')
            ->paginate(15)
            ->withQueryString();

        return view('kategori.index', compact('kategoris'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('tb_kategori', 'nama_kategori')->where(function ($q) use ($request) {
                    return $q->where('fungsi', $request->input('fungsi'));
                }),
            ],
            'fungsi' => ['required', 'string', 'in:menu,bahan,umum,item'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        Kategori::create([
            ...$validated,
            'status' => 1,
        ]);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('tb_kategori', 'nama_kategori')
                    ->where(fn($q) => $q->where('fungsi', $request->input('fungsi')))
                    ->ignore($kategori->id_kategori, 'id_kategori'),
            ],
            'fungsi' => ['required', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
        ]);

        $kategori->update($validated);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        if ($kategori->menu()->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki menu.');
        }

        $kategori->delete();

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer']
        ]);

        try {
            // Cek apakah ada kategori yang punya menu
            $hasMenu = Kategori::whereIn('id_kategori', $request->ids)->has('menu')->exists();
            
            if ($hasMenu) {
                return redirect()->route('kategori.index')->with('error', 'Beberapa kategori tidak bisa dihapus karena masih memiliki menu atau bahan.');
            }

            Kategori::whereIn('id_kategori', $request->ids)->delete();

            return redirect()
                ->route('kategori.index')
                ->with('success', count($request->ids) . ' Kategori berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()
                ->route('kategori.index')
                ->with('error', 'Terjadi kesalahan saat menghapus data.');
        }
    }
}
