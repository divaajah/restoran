@extends('layouts.app')

@section('title', 'Pengaturan Pengguna')
@section('page-title', 'Pengaturan Pengguna')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" action="{{ route('users.index') }}" class="flex items-end gap-3">
            <div>
                <label for="role" class="mb-1 block text-xs font-medium text-gray-600">Filter Role</label>
                <select name="role" id="role" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    <option value="">Semua Role</option>
                    <option value="manajer" @selected(request('role') === 'manajer')>Manajer</option>
                    <option value="kasir" @selected(request('role') === 'kasir')>Kasir</option>
                    <option value="gudang" @selected(request('role') === 'gudang')>Gudang</option>
                </select>
            </div>
            <button type="submit" class="rounded-lg bg-gray-700 px-4 py-2 text-sm text-white hover:bg-gray-800">Filter</button>
        </form>
        <a href="{{ route('users.create') }}"
class="inline-flex itemst-center gap-2 rounded-lg bg-[#1565c0] px-4 py-2 text-sm font-semibold text-white"> <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Tambah User</button></a>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Nama</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Email</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Role</th>
                        <th class="px-4 py-3 text-center font-medium text-gray-600">Status</th>
                        <th class="px-4 py-3 text-center font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($users as $user)
                        @php
                            $roleBadge = match ($user->role) {
                                'manajer' => 'bg-blue-100 text-blue-700',
                                'kasir' => 'bg-green-100 text-green-700',
                                default => 'bg-gray-100 text-gray-600',
                            };
                        @endphp
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $user->nama }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $user->email }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-1 text-xs font-medium capitalize {{ $roleBadge }}">{{ $user->role }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if ($user->status)
                                    <span class="rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Aktif</span>
                                @else
                                    <span class="rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-700">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex flex-wrap items-center justify-center gap-2">
                                    <a href="{{ route('users.edit', $user) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                                    <form method="POST" action="{{ route('users.toggle-status', $user) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-orange-600 hover:text-orange-800">
                                            {{ $user->status ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    @if (Auth::id() !== $user->id_user)
                                        <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline" onsubmit="return confirm('Hapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="border-t border-gray-100 px-4 py-3">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
