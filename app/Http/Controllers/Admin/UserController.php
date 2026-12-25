<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UnitUsaha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()->orderBy('nama');

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->paginate(10)->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        $unitUsahas = UnitUsaha::orderBy('nama_unit')->get();
        return view('users.create', compact('unitUsahas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:tb_users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:manajer,kasir,gudang'],
            'status' => ['nullable', 'boolean'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'telpon' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'tanggal_masuk' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string'],
            'unit_usaha_ids' => ['nullable', 'array'],
            'unit_usaha_ids.*' => ['exists:tb_unit_usaha,id_unit'],
        ]);

        $user = User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status' => $request->boolean('status', true) ? 1 : 0,
            'jabatan' => $validated['jabatan'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'telpon' => $validated['telpon'] ?? null,
            'tanggal_masuk' => $validated['tanggal_masuk'] ?? null,
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        if (isset($validated['unit_usaha_ids'])) {
            $user->unitUsahas()->sync($validated['unit_usaha_ids']);
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        $user->load('unitUsahas');
        $unitUsahas = UnitUsaha::orderBy('nama_unit')->get();
        return view('users.edit', compact('user', 'unitUsahas'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:100',
                'unique:tb_users,email,'.$user->id_user.',id_user',
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:manajer,kasir,gudang'],
            'status' => ['nullable', 'boolean'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'telpon' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'tanggal_masuk' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string'],
            'unit_usaha_ids' => ['nullable', 'array'],
            'unit_usaha_ids.*' => ['exists:tb_unit_usaha,id_unit'],
        ]);

        $data = [
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status' => $request->boolean('status') ? 1 : 0,
            'jabatan' => $validated['jabatan'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'telpon' => $validated['telpon'] ?? null,
            'tanggal_masuk' => $validated['tanggal_masuk'] ?? null,
            'keterangan' => $validated['keterangan'] ?? null,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        if (isset($validated['unit_usaha_ids'])) {
            $user->unitUsahas()->sync($validated['unit_usaha_ids']);
        } else {
            $user->unitUsahas()->sync([]);
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if (Auth::id() === $user->id_user) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil dihapus.');
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        if (Auth::id() === $user->id_user) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $newStatus = $user->status ? 0 : 1;
        $user->update(['status' => $newStatus]);

        $label = $newStatus ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Status user berhasil {$label}.");
    }
}
