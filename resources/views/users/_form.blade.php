@php
    $isEdit = $isEdit ?? false;
    $user = $user ?? null;
@endphp

<div>
    <label for="nama" class="mb-1 block text-sm font-medium text-gray-700">Nama</label>
    <input type="text" name="nama" id="nama" value="{{ old('nama', $user?->nama) }}" required
        class="w-full rounded-lg border border-gray-300 px-4 py-2">
    @error('nama')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

<div>
    <label for="email" class="mb-1 block text-sm font-medium text-gray-700">Email</label>
    <input type="email" name="email" id="email" value="{{ old('email', $user?->email) }}" required
        class="w-full rounded-lg border border-gray-300 px-4 py-2">
    @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

<div>
    <label for="password" class="mb-1 block text-sm font-medium text-gray-700">
        Password {{ $isEdit ? '(kosongkan jika tidak diubah)' : '' }}
    </label>
    <input type="password" name="password" id="password" {{ $isEdit ? '' : 'required' }}
        class="w-full rounded-lg border border-gray-300 px-4 py-2">
    @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

<div>
    <label for="password_confirmation" class="mb-1 block text-sm font-medium text-gray-700">Konfirmasi Password</label>
    <input type="password" name="password_confirmation" id="password_confirmation"
        class="w-full rounded-lg border border-gray-300 px-4 py-2">
</div>

<div>
    <label for="role" class="mb-1 block text-sm font-medium text-gray-700">Role</label>
    <select name="role" id="role" required class="w-full rounded-lg border border-gray-300 px-4 py-2">
        <option value="manajer" @selected(old('role', $user?->role) === 'manajer')>Manajer</option>
        <option value="kasir" @selected(old('role', $user?->role) === 'kasir')>Kasir</option>
        <option value="gudang" @selected(old('role', $user?->role) === 'gudang')>Gudang</option>
    </select>
    @error('role')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

<div>
    <label class="flex items-center gap-2">
        <input type="hidden" name="status" value="0">
        <input type="checkbox" name="status" value="1"
            @checked(old('status', $user?->status ?? 1))
            class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
        <span class="text-sm font-medium text-gray-700">Akun Aktif</span>
    </label>
</div>

<hr class="my-6 border-gray-200">

<h3 class="mb-4 text-lg font-bold text-gray-900">Data Profil Tambahan</h3>

<div>
    <label for="jabatan" class="mb-1 block text-sm font-medium text-gray-700">Jabatan</label>
    <input type="text" name="jabatan" id="jabatan" value="{{ old('jabatan', $user?->jabatan) }}"
        class="w-full rounded-lg border border-gray-300 px-4 py-2">
    @error('jabatan')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

<div>
    <label for="unit_usaha_ids" class="mb-1 block text-sm font-medium text-gray-700">Unit Usaha</label>
    <select name="unit_usaha_ids[]" id="unit_usaha_ids" multiple class="w-full rounded-lg border border-gray-300 px-4 py-2" style="height: 120px;">
        @php $selectedUnits = old('unit_usaha_ids', $user ? $user->unitUsahas->pluck('id_unit')->toArray() : []); @endphp
        @foreach($unitUsahas as $unit)
            <option value="{{ $unit->id_unit }}" @selected(in_array($unit->id_unit, $selectedUnits))>{{ $unit->nama_unit }}</option>
        @endforeach
    </select>
    <p class="mt-1 text-xs text-gray-500">Tahan tombol Ctrl (Windows) atau Command (Mac) untuk memilih lebih dari satu.</p>
    @error('unit_usaha_ids')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

<div>
    <label for="alamat" class="mb-1 block text-sm font-medium text-gray-700">Alamat</label>
    <textarea name="alamat" id="alamat" rows="2" class="w-full rounded-lg border border-gray-300 px-4 py-2">{{ old('alamat', $user?->alamat) }}</textarea>
    @error('alamat')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

<div>
    <label for="telpon" class="mb-1 block text-sm font-medium text-gray-700">Telpon</label>
    <input type="text" name="telpon" id="telpon" value="{{ old('telpon', $user?->telpon) }}" pattern="[0-9+\-\s()]+"
        class="w-full rounded-lg border border-gray-300 px-4 py-2">
    @error('telpon')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

<div>
    <label for="tanggal_masuk" class="mb-1 block text-sm font-medium text-gray-700">Tanggal Masuk</label>
    <input type="date" name="tanggal_masuk" id="tanggal_masuk" value="{{ old('tanggal_masuk', $user?->tanggal_masuk?->format('Y-m-d')) }}"
        class="w-full rounded-lg border border-gray-300 px-4 py-2">
    @error('tanggal_masuk')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

<div>
    <label for="keterangan" class="mb-1 block text-sm font-medium text-gray-700">Keterangan</label>
    <textarea name="keterangan" id="keterangan" rows="2" class="w-full rounded-lg border border-gray-300 px-4 py-2">{{ old('keterangan', $user?->keterangan) }}</textarea>
    @error('keterangan')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>
