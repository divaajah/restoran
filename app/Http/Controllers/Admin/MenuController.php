<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $query = Menu::query()->with('kategori');

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $menus = $query->orderByDesc('id_menu')->paginate(10)->withQueryString();
        $kategoris = Kategori::query()->where('status', 1)->orderBy('nama_kategori')->get();

        return view('menu.index', compact('menus', 'kategoris'));
    }

    public function create(): View
    {
        $kategoris = Kategori::query()->where('status', 1)->orderBy('nama_kategori')->get();

        return view('menu.create', compact('kategoris'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_menu' => ['required', 'string', 'max:150'],
            'id_kategori' => ['required', 'exists:tb_kategori,id_kategori'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'numeric', 'min:0'],
            'satuan' => ['required', 'string', 'max:20'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'status' => ['required', 'in:tersedia,habis,nonaktif'],
        ]);

        $nextId = (Menu::max('id_menu') ?? 0) + 1;
        $validated['kode_menu'] = 'M'.str_pad((string) $nextId, 3, '0', STR_PAD_LEFT);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('menu', 'public');
        }

        Menu::create($validated);

        return redirect()
            ->route('menu.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu): View
    {
        $kategoris = Kategori::query()->where('status', 1)->orderBy('nama_kategori')->get();

        return view('menu.edit', compact('menu', 'kategoris'));
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'nama_menu' => ['required', 'string', 'max:150'],
            'id_kategori' => ['required', 'exists:tb_kategori,id_kategori'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'numeric', 'min:0'],
            'satuan' => ['required', 'string', 'max:20'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'status' => ['required', 'in:tersedia,habis,nonaktif'],
        ]);

        if ($request->hasFile('foto')) {
            if ($menu->foto) {
                Storage::disk('public')->delete($menu->foto);
            }
            $validated['foto'] = $request->file('foto')->store('menu', 'public');
        }

        $menu->update($validated);

        return redirect()
            ->route('menu.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        if ($menu->detailTransaksi()->exists()) {
            return back()->with('error', 'Menu tidak bisa dihapus karena sudah digunakan di transaksi.');
        }

        if ($menu->foto) {
            Storage::disk('public')->delete($menu->foto);
        }

        $menu->delete();

        return redirect()
            ->route('menu.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
