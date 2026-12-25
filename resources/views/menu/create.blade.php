@extends('layouts.app')

@section('title', 'Tambah Menu')
@section('page-title', 'Tambah Menu')

@section('content')
    <div class="mx-auto max-w-2xl rounded-xl bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('menu.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label for="nama_menu" class="mb-1 block text-sm font-medium text-gray-700">Nama Menu</label>
                <input type="text" name="nama_menu" id="nama_menu" value="{{ old('nama_menu') }}" required
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-orange-500 focus:ring-orange-500">
                @error('nama_menu')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="id_kategori" class="mb-1 block text-sm font-medium text-gray-700">Kategori</label>
                <select name="id_kategori" id="id_kategori" required class="w-full rounded-lg border border-gray-300 px-4 py-2">
                    <option value="">Pilih Kategori</option>
                    @foreach ($kategoris as $kat)
                        <option value="{{ $kat->id_kategori }}" @selected(old('id_kategori') == $kat->id_kategori)>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
                @error('id_kategori')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="deskripsi" class="mb-1 block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="3" class="w-full rounded-lg border border-gray-300 px-4 py-2">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="harga" class="mb-1 block text-sm font-medium text-gray-700">Harga (Rp)</label>
                    <input type="number" name="harga" id="harga" value="{{ old('harga') }}" min="0" step="1" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2">
                    @error('harga')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="satuan" class="mb-1 block text-sm font-medium text-gray-700">Satuan</label>
                    <input type="text" name="satuan" id="satuan" value="{{ old('satuan', 'Porsi') }}" placeholder="Porsi, Gelas, dll" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2">
                    @error('satuan')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label for="foto" class="mb-1 block text-sm font-medium text-gray-700">Foto</label>
                <input type="file" name="foto" id="foto" accept="image/*" class="w-full text-sm" onchange="previewImage(event)">
                <img id="fotoPreview" src="#" alt="Preview" class="mt-3 hidden h-32 w-32 rounded-lg object-cover">
                @error('foto')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="status" class="mb-1 block text-sm font-medium text-gray-700">Status</label>
                <select name="status" id="status" required class="w-full rounded-lg border border-gray-300 px-4 py-2">
                    <option value="tersedia" @selected(old('status', 'tersedia') === 'tersedia')>Tersedia</option>
                    <option value="habis" @selected(old('status') === 'habis')>Habis</option>
                    <option value="nonaktif" @selected(old('status') === 'nonaktif')>Nonaktif</option>
                </select>
                @error('status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-orange-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-orange-600">Simpan</button>
                <a href="{{ route('menu.index') }}" class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function previewImage(event) {
        const preview = document.getElementById('fotoPreview');
        const file = event.target.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        }
    }
</script>
@endpush
