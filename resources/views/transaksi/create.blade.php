@extends('layouts.app')

@section('title', 'Transaksi Baru')
@section('page-title', 'Transaksi Baru')

@section('content')
    @php
        $menuData = $menuByKategori->map(fn ($menus, $kategori) => [
            'kategori' => $kategori,
            'menus' => $menus->map(fn ($m) => [
                'id_menu' => $m->id_menu,
                'nama_menu' => $m->nama_menu,
                'harga' => (float) $m->harga,
            ])->values(),
        ])->values();
    @endphp

    <form method="POST" action="{{ route('transaksi.store') }}" x-data="transaksiCart(@js($menuData))" @submit="prepareSubmit">
        @csrf

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div class="rounded-xl bg-white p-6 shadow-sm">
                    <h2 class="mb-4 text-lg font-semibold text-gray-800">Pilih Menu</h2>

                    @forelse ($menuByKategori as $namaKategori => $menus)
                        <div class="mb-6">
                            <h3 class="mb-3 border-b border-orange-100 pb-2 text-sm font-semibold uppercase tracking-wide text-orange-600">{{ $namaKategori }}</h3>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                                @foreach ($menus as $menu)
                                    <div class="rounded-lg border border-gray-200 p-4 transition hover:border-orange-300 hover:shadow-sm">
                                        <p class="font-medium text-gray-900">{{ $menu->nama_menu }}</p>
                                        <p class="mt-1 text-sm font-semibold text-orange-600">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                                        <button type="button"
                                            @click="addItem({{ $menu->id_menu }}, @js($menu->nama_menu), {{ (float) $menu->harga }})"
                                            class="mt-3 w-full rounded-lg bg-orange-500 px-3 py-1.5 text-sm font-medium text-white hover:bg-orange-600">
                                            + Tambah
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-400">Tidak ada menu tersedia.</p>
                    @endforelse
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="sticky top-6 rounded-xl bg-white p-6 shadow-sm">
                    <h2 class="mb-4 text-lg font-semibold text-gray-800">Keranjang</h2>

                    <template x-if="cart.length === 0">
                        <p class="py-6 text-center text-sm text-gray-400">Keranjang masih kosong.</p>
                    </template>

                    <div class="max-h-64 space-y-3 overflow-y-auto">
                        <template x-for="(item, index) in cart" :key="item.id_menu">
                            <div class="rounded-lg border border-gray-100 bg-gray-50 p-3">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="text-sm font-medium text-gray-900" x-text="item.nama_menu"></p>
                                    <button type="button" @click="removeItem(index)" class="text-red-500 hover:text-red-700">&times;</button>
                                </div>
                                <p class="mt-1 text-xs text-gray-500" x-text="formatRupiah(item.harga) + ' / item'"></p>
                                <div class="mt-2 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <button type="button" @click="decrement(index)" class="flex h-7 w-7 items-center justify-center rounded bg-gray-200 text-gray-700 hover:bg-gray-300">-</button>
                                        <span class="w-8 text-center text-sm font-medium" x-text="item.jumlah"></span>
                                        <button type="button" @click="increment(index)" class="flex h-7 w-7 items-center justify-center rounded bg-orange-500 text-white hover:bg-orange-600">+</button>
                                    </div>
                                    <span class="text-sm font-semibold text-orange-600" x-text="formatRupiah(item.harga * item.jumlah)"></span>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="mt-4 border-t border-gray-200 pt-4">
                        <div class="flex justify-between text-sm font-semibold text-gray-800">
                            <span>Total</span>
                            <span class="text-orange-600" x-text="formatRupiah(totalHarga)"></span>
                        </div>
                    </div>

                    <div class="mt-4 space-y-4">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Metode Bayar</label>
                            <select name="metode_bayar" x-model="metodeBayar" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                                <option value="tunai">Tunai</option>
                                <option value="transfer">Transfer</option>
                                <option value="qris">QRIS</option>
                                <option value="debit">Debit</option>
                                <option value="kredit">Kredit</option>
                            </select>
                        </div>

                        <div x-show="metodeBayar === 'tunai'" x-cloak>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Uang Bayar</label>
                            <input type="number" name="uang_bayar" x-model.number="uangBayar" min="0" step="100"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                            <p class="mt-2 text-sm text-gray-600">
                                Kembalian: <span class="font-semibold text-green-600" x-text="formatRupiah(kembalian)"></span>
                            </p>
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Catatan</label>
                            <textarea name="catatan" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm" placeholder="Opsional"></textarea>
                        </div>
                    </div>

                    <div id="hidden-items"></div>

                    <button type="submit"
                        :disabled="cart.length === 0"
                        class="mt-4 w-full rounded-lg bg-orange-500 px-4 py-3 text-sm font-semibold text-white hover:bg-orange-600 disabled:cursor-not-allowed disabled:opacity-50">
                        Simpan Transaksi
                    </button>
                    <a href="{{ route('transaksi.index') }}" class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2 text-center text-sm text-gray-700 hover:bg-gray-50">Batal</a>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    function transaksiCart(menuData) {
        return {
            menuData,
            cart: [],
            metodeBayar: 'tunai',
            uangBayar: 0,

            get totalHarga() {
                return this.cart.reduce((sum, item) => sum + (item.harga * item.jumlah), 0);
            },

            get kembalian() {
                if (this.metodeBayar !== 'tunai') return 0;
                return Math.max(0, (this.uangBayar || 0) - this.totalHarga);
            },

            addItem(id_menu, nama_menu, harga) {
                const existing = this.cart.find(i => i.id_menu === id_menu);
                if (existing) {
                    existing.jumlah++;
                } else {
                    this.cart.push({ id_menu, nama_menu, harga, jumlah: 1 });
                }
            },

            removeItem(index) {
                this.cart.splice(index, 1);
            },

            increment(index) {
                this.cart[index].jumlah++;
            },

            decrement(index) {
                if (this.cart[index].jumlah > 1) {
                    this.cart[index].jumlah--;
                } else {
                    this.removeItem(index);
                }
            },

            formatRupiah(value) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(value || 0));
            },

            prepareSubmit(e) {
                if (this.cart.length === 0) {
                    e.preventDefault();
                    Swal.fire({ icon: 'warning', title: 'Keranjang kosong', text: 'Tambahkan minimal 1 menu.' });
                    return;
                }
                if (this.metodeBayar === 'tunai' && (this.uangBayar || 0) < this.totalHarga) {
                    e.preventDefault();
                    Swal.fire({ icon: 'warning', title: 'Uang bayar kurang', text: 'Uang bayar harus mencukupi total.' });
                    return;
                }

                const container = document.getElementById('hidden-items');
                container.innerHTML = '';
                this.cart.forEach((item, index) => {
                    container.innerHTML += `
                        <input type="hidden" name="items[${index}][id_menu]" value="${item.id_menu}">
                        <input type="hidden" name="items[${index}][jumlah]" value="${item.jumlah}">
                    `;
                });
            }
        };
    }
</script>
<style>[x-cloak] { display: none !important; }</style>
@endpush
