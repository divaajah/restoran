@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')
    <div x-data="profilePage()" x-init="init()" class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Kolom kiri --}}
        <div class="lg:col-span-1">
            <div class="rounded-xl bg-white p-6 shadow-sm">
                <div class="flex flex-col items-center text-center">
                    <div class="relative">
                        <img :src="profile.foto_url || defaultAvatar" alt="Foto Profil"
                            class="h-[100px] w-[100px] rounded-full border-4 border-blue-500 object-cover shadow-md">
                    </div>
                    <h2 class="mt-4 text-lg font-bold text-gray-900" x-text="profile.nama"></h2>
                    <p class="text-sm text-blue-600" x-text="profile.username ? '@' + profile.username : ''"></p>
                </div>

                <hr class="my-5 border-gray-100">

                <nav class="space-y-3 text-sm">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Jabatan</p>
                        <p class="mt-1 font-medium text-gray-800" x-text="profile.jabatan || '-'"></p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Unit Usaha</p>
                        <template x-if="profile.unit_usahas && profile.unit_usahas.length">
                            <ul class="mt-2 space-y-2">
                                <template x-for="unit in profile.unit_usahas" :key="unit.nama_unit + unit.jabatan">
                                    <li class="rounded-lg bg-blue-50 px-3 py-2 text-gray-800" x-text="unit.label"></li>
                                </template>
                            </ul>
                        </template>
                        <p x-show="!profile.unit_usahas || !profile.unit_usahas.length" class="mt-1 text-gray-500">-</p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Alamat</p>
                        <p class="mt-1 text-gray-700" x-text="profile.alamat || '-'"></p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Telpon</p>
                        <p class="mt-1 text-gray-700" x-text="profile.telpon || '-'"></p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Email</p>
                        <p class="mt-1 text-gray-700" x-text="profile.email || '-'"></p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Tanggal Masuk</p>
                        <p class="mt-1 text-gray-700" x-text="profile.tanggal_masuk_label || '-'"></p>
                    </div>
                </nav>
            </div>
        </div>

        {{-- Kolom kanan --}}
        <div class="lg:col-span-2">
            <div class="rounded-xl bg-white p-6 shadow-sm">
                <div class="mb-6 flex items-center justify-between border-b border-gray-100 pb-4">
                    <h2 class="text-xl font-bold text-gray-900">Data Profile</h2>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <p class="text-xs font-medium uppercase text-gray-400">No</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900" x-text="profile.no"></p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase text-gray-400">Username</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900" x-text="profile.username || '-'"></p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase text-gray-400">Nama</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900" x-text="profile.nama"></p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase text-gray-400">Keterangan</p>
                        <p class="mt-1 text-gray-700" x-text="profile.keterangan || '-'"></p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase text-gray-400">Jabatan</p>
                        <p class="mt-1 text-gray-700" x-text="profile.jabatan || '-'"></p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-xs font-medium uppercase text-gray-400">Alamat</p>
                        <p class="mt-1 text-gray-700" x-text="profile.alamat || '-'"></p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase text-gray-400">Telpon</p>
                        <p class="mt-1 text-gray-700" x-text="profile.telpon || '-'"></p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase text-gray-400">Email</p>
                        <p class="mt-1 text-gray-700" x-text="profile.email || '-'"></p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase text-gray-400">Tgl Masuk</p>
                        <p class="mt-1 text-gray-700" x-text="profile.tanggal_masuk_label || '-'"></p>
                    </div>
                </div>

                <div class="mt-8 flex justify-end">
                    <button type="button" @click="openModal()"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
                        Edit Data
                    </button>
                </div>
            </div>
        </div>

        {{-- Modal Edit --}}
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" @keydown.escape.window="closeModal()">
            <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-xl bg-white shadow-2xl" @click.outside="closeModal()">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h3 class="text-lg font-bold text-gray-900">Edit Data Profil</h3>
                </div>

                <form @submit.prevent="submitForm" class="space-y-4 px-6 py-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Nama</label>
                        <input type="text" x-model="form.nama" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Jabatan</label>
                        <input type="text" x-model="form.jabatan" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Alamat</label>
                        <textarea x-model="form.alamat" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></textarea>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Telpon</label>
                        <input type="text" x-model="form.telpon" pattern="[0-9+\-\s()]+" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" x-model="form.email" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Tanggal Masuk</label>
                        <input type="date" x-model="form.tanggal_masuk" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Keterangan</label>
                        <textarea x-model="form.keterangan" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></textarea>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Foto Profil</label>
                        <input type="file" accept="image/*" @change="previewFoto" class="w-full text-sm">
                        <img x-show="fotoPreview" :src="fotoPreview" class="mt-3 h-24 w-24 rounded-full border-2 border-blue-400 object-cover">
                    </div>

                    <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
                        <button type="button" @click="closeModal()" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Batal</button>
                        <button type="submit" :disabled="saving"
                            class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 disabled:opacity-60">
                            <svg x-show="saving" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <span x-text="saving ? 'Menyimpan...' : 'Simpan'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function profilePage() {
        return {
            showModal: false,
            saving: false,
            fotoFile: null,
            fotoPreview: null,
            defaultAvatar: 'https://ui-avatars.com/api/?name=User&background=2563eb&color=fff&size=100',
            profile: @json($profileData),
            form: {},

            init() {
                this.resetForm();
            },

            resetForm() {
                this.form = {
                    nama: this.profile.nama,
                    jabatan: this.profile.jabatan || '',
                    alamat: this.profile.alamat || '',
                    telpon: this.profile.telpon || '',
                    email: this.profile.email,
                    keterangan: this.profile.keterangan || '',
                    tanggal_masuk: this.profile.tanggal_masuk || '',
                };
            },

            openModal() {
                this.resetForm();
                this.fotoPreview = this.profile.foto_url || null;
                this.fotoFile = null;
                this.showModal = true;
            },

            closeModal() {
                this.showModal = false;
            },

            previewFoto(event) {
                const file = event.target.files[0];
                if (file) {
                    this.fotoFile = file;
                    this.fotoPreview = URL.createObjectURL(file);
                }
            },

            async submitForm() {
                this.saving = true;
                try {
                    const response = await fetch('{{ route('profile.update') }}', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify(this.form),
                    });

                    const result = await response.json();
                    if (!response.ok) throw result;

                    if (this.fotoFile) {
                        const fotoData = new FormData();
                        fotoData.append('foto_profil', this.fotoFile);
                        const fotoRes = await fetch('{{ route('profile.foto') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                            },
                            body: fotoData,
                        });
                        const fotoResult = await fotoRes.json();
                        if (!fotoRes.ok) throw fotoResult;
                        this.applyProfile(fotoResult.data);
                    } else {
                        this.applyProfile(result.data);
                    }

                    Swal.fire({ icon: 'success', title: 'Berhasil', text: result.message, timer: 2000, showConfirmButton: false });
                    this.closeModal();
                } catch (err) {
                    const msg = err.message || (err.errors ? Object.values(err.errors).flat().join(', ') : 'Gagal menyimpan data.');
                    Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
                } finally {
                    this.saving = false;
                }
            },

            applyProfile(data) {
                this.profile = data;
                this.resetForm();
            },
        };
    }
</script>
<style>[x-cloak] { display: none !important; }</style>
@endpush
