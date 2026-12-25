@extends('layouts.pos')

@section('title', 'Kasir POS')

@section('content')
<div class="flex h-full min-h-0 flex-1 flex-col overflow-hidden lg:flex-row" x-data="posKasir(@js($posData))" x-init="initPos()">
    {{-- Sidebar kategori POS: horizontal di mobile, vertikal di desktop --}}
    <aside class="flex max-h-28 flex-shrink-0 flex-row gap-0 overflow-x-auto border-b border-gray-300 bg-[#f5f5f5] lg:max-h-none lg:w-40 lg:flex-col lg:overflow-x-hidden lg:overflow-y-auto lg:border-b-0 lg:border-r xl:w-44">
        <button type="button" @click="setPanel('outlet')"
            :class="activePanel === 'outlet' ? 'bg-[#1e88e5] text-white' : 'bg-white text-gray-700 hover:bg-gray-100'"
            class="min-w-[5.5rem] flex-shrink-0 border-b border-gray-200 px-3 py-2.5 text-left text-xs font-semibold uppercase lg:min-w-0 lg:w-full">Outlet</button>
        <button type="button" @click="setPanel('customer')"
            :class="activePanel === 'customer' ? 'bg-[#1e88e5] text-white' : 'bg-white text-gray-700 hover:bg-gray-100'"
            class="min-w-[5.5rem] flex-shrink-0 border-b border-gray-200 px-3 py-2.5 text-left text-xs font-semibold uppercase lg:min-w-0 lg:w-full">Customer</button>
        <button type="button" @click="setPanel('diskon')"
            :class="activePanel === 'diskon' ? 'bg-[#1e88e5] text-white' : 'bg-white text-gray-700 hover:bg-gray-100'"
            class="min-w-[5.5rem] flex-shrink-0 border-b border-gray-200 px-3 py-2.5 text-left text-xs font-semibold uppercase lg:min-w-0 lg:w-full">Diskon</button>
        <template x-for="kat in data.kategoriMenu" :key="kat.nama">
            <button type="button" @click="setPanel('menu', kat.nama)"
                :class="activePanel === 'menu' && activeKategori === kat.nama ? 'bg-[#1e88e5] text-white' : 'bg-white text-gray-700 hover:bg-gray-100'"
                class="min-w-[5.5rem] flex-shrink-0 border-b border-gray-200 px-3 py-2.5 text-left text-xs font-semibold uppercase lg:min-w-0 lg:w-full" x-text="kat.nama"></button>
        </template>
        <p x-show="data.kategoriMenu.length === 0" class="border-t border-gray-200 px-2 py-3 text-center text-[10px] text-gray-500">
            Belum ada kategori menu. Manajer dapat menambah di Master → Kategori (fungsi: Menu).
        </p>
    </aside>

    {{-- Area produk --}}
    <section class="flex min-w-0 flex-1 flex-col bg-[#eceff1]">
        <div class="flex items-center gap-2 border-b border-gray-300 bg-white p-2">
            <input type="text" x-model="search" placeholder="Cari..."
                class="flex-1 rounded border border-gray-300 px-3 py-2 text-sm">
            <button type="button" class="flex h-9 w-9 items-center justify-center rounded bg-gray-900 text-white">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-3">
            {{-- Panel Outlet --}}
            <div x-show="activePanel === 'outlet'" class="space-y-2">
                <p class="text-sm font-medium text-gray-600">Pilih Outlet</p>
                <template x-for="u in data.units" :key="u.id">
                    <button type="button" @click="idUnit = u.id"
                        :class="idUnit == u.id ? 'ring-2 ring-[#1e88e5]' : ''"
                        class="w-full rounded bg-[#9e9e9e] px-3 py-4 text-center text-xs font-bold uppercase text-white shadow" x-text="u.nama"></button>
                </template>
            </div>

            {{-- Panel Customer --}}
            <div x-show="activePanel === 'customer'" class="space-y-2">
                <button type="button" @click="showPelangganModal = true"
                    class="w-full rounded bg-[#1565c0] px-3 py-2 text-sm font-semibold text-white hover:bg-blue-800">+ Tambah Pelanggan</button>
                <template x-for="p in filteredPelanggan" :key="p.id">
                    <button type="button" @click="pilihPelanggan(p)"
                        :class="idPelanggan == p.id ? 'ring-2 ring-[#1e88e5]' : ''"
                        class="w-full rounded bg-[#9e9e9e] px-2 py-3 text-center text-xs font-bold text-white hover:bg-[#757575]" x-text="p.nama"></button>
                </template>
                <p x-show="filteredPelanggan.length === 0" class="py-6 text-center text-xs text-gray-500">Belum ada pelanggan. Klik tombol di atas untuk menambah.</p>
            </div>

            {{-- Panel Diskon --}}
            <div x-show="activePanel === 'diskon'" class="grid grid-cols-2 gap-2 sm:grid-cols-3 md:grid-cols-4">
                <template x-for="d in data.diskons" :key="d.id_diskon">
                    <button type="button" @click="applyDiskon(d)"
                        class="flex aspect-square items-center justify-center rounded bg-[#9e9e9e] p-2 text-center text-[10px] font-bold uppercase leading-tight text-white shadow hover:bg-[#757575]"
                        x-text="d.nama"></button>
                </template>
            </div>

            {{-- Panel Menu --}}
            <div x-show="activePanel === 'menu'" class="grid grid-cols-2 gap-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5">
                <template x-for="item in filteredMenuItems" :key="item.id_menu">
                    <button type="button" @click="openMenuModal(item)"
                        class="flex aspect-square flex-col items-center justify-center rounded bg-[#9e9e9e] p-2 text-center text-[10px] font-bold uppercase leading-tight text-white shadow hover:bg-[#757575]">
                        <span x-text="item.nama"></span>
                        <span class="mt-1 text-[9px] font-normal normal-case" x-text="formatShort(item.harga)"></span>
                    </button>
                </template>
                <p x-show="filteredMenuItems.length === 0" class="col-span-full py-8 text-center text-sm text-gray-500">Tidak ada menu di kategori ini.</p>
            </div>
        </div>

    </section>

    {{-- Panel kanan: order & bayar --}}
    <aside class="flex max-h-[42vh] w-full flex-shrink-0 flex-col border-t border-gray-300 bg-white sm:max-h-[38vh] lg:max-h-none lg:w-72 lg:border-t-0 lg:border-l xl:w-96">
        <div class="flex flex-wrap gap-1 border-b border-gray-200 p-2">
            <template x-for="tipe in data.tipeOrder" :key="tipe">
                <button type="button" @click="tipePenjualan = tipe"
                    :class="tipePenjualan === tipe ? 'bg-[#1e88e5] text-white' : 'bg-gray-100 text-gray-700'"
                    class="rounded px-2 py-1 text-[10px] font-bold uppercase" x-text="tipe"></button>
            </template>
        </div>

        <div class="border-b border-gray-200 px-3 py-2 text-sm">
            <span class="text-gray-500">Nomor Nota :</span>
            <span class="font-semibold text-gray-800" x-text="nomorNota"></span>
        </div>

        <div class="flex-1 overflow-y-auto px-2 py-2">
            <template x-if="cart.length === 0">
                <p class="py-8 text-center text-xs text-gray-400">Belum ada item</p>
            </template>
            <template x-for="(item, idx) in cart" :key="item.cartKey">
                <div class="mb-2 rounded border border-gray-100 bg-gray-50 px-2 py-1.5 text-xs">
                    <div class="flex items-start justify-between gap-1">
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium" x-text="item.nama"></p>
                            <p class="text-gray-500" x-text="formatRupiah(item.harga) + ' / item'"></p>
                            <p x-show="item.catatan" class="truncate text-[10px] italic text-gray-400" x-text="item.catatan"></p>
                        </div>
                        <div class="flex flex-shrink-0 items-center gap-1">
                            {{-- Ubah item: qty / harga diskon / note (alur referensi) --}}
                            <button type="button" @click="editCartItem(idx)" title="Ubah item" class="text-gray-500 hover:text-gray-800">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <button type="button" @click="removeCart(idx)" title="Hapus item" class="text-red-500 hover:text-red-700">&times;</button>
                        </div>
                    </div>
                    <div class="mt-1.5 flex items-center justify-between">
                        <div class="flex items-center rounded border border-gray-200 bg-white">
                            <button type="button" @click="changeCartQty(idx, -1)" class="px-2 py-0.5 text-gray-600 hover:bg-gray-100">−</button>
                            <span class="min-w-[1.5rem] text-center font-semibold" x-text="item.jumlah"></span>
                            <button type="button" @click="changeCartQty(idx, 1)" class="px-2 py-0.5 text-gray-600 hover:bg-gray-100">+</button>
                        </div>
                        <span class="font-semibold" x-text="formatRupiah(item.harga * item.jumlah)"></span>
                    </div>
                </div>
            </template>
        </div>

        <div class="border-t border-gray-200 px-3 py-2 text-sm">
            <div class="flex justify-between py-1"><span>Total</span><span x-text="formatShort(totalHarga)"></span></div>
            <div class="flex justify-between py-1 text-red-600"><span>Diskon</span><span x-text="'-' + formatShort(diskonAmount)"></span></div>
            <div class="flex justify-between border-t border-gray-100 py-1 font-bold"><span>Total NET</span><span x-text="formatShort(totalNet)"></span></div>

            {{-- Rincian pembayaran yang sudah ditambahkan (bisa lebih dari satu) --}}
            <template x-for="(p, i) in payments" :key="p.key">
                <div class="flex items-center justify-between border-t border-gray-100 py-1">
                    <span class="truncate">
                        <span x-text="p.jenis"></span>
                        <span x-show="p.nomor_bukti" class="text-[10px] text-gray-400" x-text="'#' + p.nomor_bukti"></span>
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span x-text="formatShort(p.nominal)"></span>
                        <button type="button" @click="payments.splice(i, 1)" title="Hapus pembayaran" class="text-red-500 hover:text-red-700">&times;</button>
                    </span>
                </div>
            </template>

            <div class="flex justify-between border-t border-gray-100 py-1">
                <span x-text="sisaBayar > 0 ? 'Kurang' : 'Kembali'"></span>
                <span :class="sisaBayar > 0 ? 'font-semibold text-red-600' : ''"
                    x-text="formatShort(sisaBayar > 0 ? sisaBayar : kembalian)"></span>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-2 border-t border-gray-200 px-3 py-2 text-center">
            <div>
                <p class="text-[10px] text-gray-500">Total Transaksi</p>
                <p class="text-lg font-bold" x-text="formatShort(totalNet)"></p>
            </div>
            <div>
                <p class="text-[10px] text-gray-500">Total Pembayaran</p>
                <p class="text-lg font-bold" x-text="formatShort(totalDibayar)"></p>
            </div>
        </div>

        <div class="p-2">
            <button type="button" @click="openBayarModal()" :disabled="cart.length === 0"
                class="flex w-full items-center justify-center gap-2 rounded bg-gray-900 py-4 text-sm font-bold text-white hover:bg-black disabled:opacity-50">
                <span class="text-2xl">💵</span> Pembayaran
            </button>
        </div>
    </aside>

    {{-- Modal tambah item menu (qty & diskon) --}}
    {{-- Wrapper: Alpine controls visibility, inner div handles centering --}}
    <template x-if="showMenuModal && menuDraft">
        <div class="fixed inset-0 z-[200] flex items-center justify-center bg-black/60 p-4" @click.self="closeMenuModal()">
            <div style="background:#fff; width:100%; max-width:640px; max-height:88vh; overflow-y:auto; box-shadow:0 10px 40px rgba(0,0,0,0.4); border-radius:4px;">

                {{-- Header --}}
                <div style="display:flex; align-items:center; justify-content:space-between; padding:14px 24px; border-bottom:1px solid #dee2e6; background:#fff;">
                    <h3 style="font-size:15px; font-weight:700; margin:0; text-transform:uppercase; color:#222;" x-text="menuDraft?.nama"></h3>
                    <button type="button" @click="closeMenuModal()"
                        style="font-size:24px; line-height:1; background:none; border:none; cursor:pointer; color:#888; padding:0 4px; flex-shrink:0;">&times;</button>
                </div>

                {{-- Body --}}
                <div style="padding:20px 24px; display:flex; flex-direction:column; gap:18px;">

                    {{-- QTY Item --}}
                    <div style="display:flex; flex-wrap:wrap; align-items:center; gap:12px;">
                        <span style="min-width:110px; width:110px; font-weight:600; font-size:13px; color:#333;">QTY Item</span>
                        <div style="display:flex; align-items:center; gap:10px; flex:1; flex-wrap:wrap;">
                            <div style="display:flex; align-items:center; border:1px solid #aaa;">
                                <button type="button" @click="menuDraft.qty = Math.max(1, menuDraft.qty - 1)"
                                    style="width:42px; height:38px; background:#6c757d; color:#fff; font-size:18px; border:none; cursor:pointer; flex-shrink:0;">&minus;</button>
                                <input type="number" min="1" x-model.number="menuDraft.qty"
                                    style="width:64px; height:38px; border:none; border-left:1px solid #aaa; border-right:1px solid #aaa; text-align:center; font-size:14px; font-weight:600; outline:none; background:#fff;">
                                <button type="button" @click="menuDraft.qty++"
                                    style="width:42px; height:38px; background:#6c757d; color:#fff; font-size:18px; border:none; cursor:pointer; flex-shrink:0;">+</button>
                            </div>
                            <input type="text" disabled :value="formatShort(menuDraft?.harga_asli)"
                                style="height:38px; flex:1; min-width:90px; border:1px solid #aaa; background:#f5f5f5; padding:0 10px; font-size:13px; color:#555; outline:none;">
                        </div>
                    </div>

                    {{-- Harga Diskon --}}
                    <div style="display:flex; flex-wrap:wrap; align-items:center; gap:12px;">
                        <span style="min-width:110px; width:110px; font-weight:600; font-size:13px; color:#333;">Harga Diskon</span>
                        <div style="display:flex; align-items:center; gap:10px; flex:1; flex-wrap:wrap;">
                            <div style="display:flex; align-items:center; border:1px solid #aaa;">
                                <input type="number" min="0" step="500" x-model.number="menuDraft.harga" placeholder="Diskon"
                                    style="width:120px; height:38px; border:none; padding:0 10px; font-size:13px; outline:none; background:#f5f5f5;">
                                <button type="button" @click="menuDraft.harga = menuDraft.harga_asli" title="Reset"
                                    style="width:42px; height:38px; background:#dc3545; color:#fff; font-size:18px; border:none; cursor:pointer; flex-shrink:0;">&times;</button>
                            </div>
                            <input type="text" disabled :value="formatShort(menuDraftLineTotal)"
                                style="height:38px; flex:1; min-width:90px; border:1px solid #aaa; background:#f5f5f5; padding:0 10px; font-size:13px; font-weight:700; color:#1e88e5; outline:none;">
                        </div>
                    </div>

                    {{-- Note Item --}}
                    <div style="display:flex; flex-wrap:wrap; align-items:center; gap:12px;">
                        <span style="min-width:110px; width:110px; font-weight:600; font-size:13px; color:#333;">Note Item</span>
                        <input type="text" x-model="menuDraft.catatan" placeholder="Note Item"
                            style="flex:1; min-width:150px; height:38px; border:1px solid #aaa; padding:0 10px; font-size:13px; outline:none; background:#fff;">
                    </div>

                    {{-- Diskon --}}
                    <div style="display:flex; flex-wrap:wrap; align-items:flex-start; gap:12px;">
                        <span style="min-width:110px; width:110px; font-weight:600; font-size:13px; color:#333; padding-top:6px;">Diskon</span>
                        <div style="flex:1; min-width:200px;">
                            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(120px, 1fr)); gap:6px;">
                                <template x-for="d in data.diskons" :key="d.id_diskon">
                                    <button type="button" @click="applyItemDiskon(d)"
                                        style="background:#6c757d; color:#fff; border:none; padding:10px 6px; cursor:pointer; font-size:11px; font-weight:700; text-align:center; line-height:1.5;"
                                        onmouseover="this.style.background='#5a6268'" onmouseout="this.style.background='#6c757d'">
                                        <div x-text="d.nama"></div>
                                        <div x-show="d.tipe==='persen'" style="font-size:10px; margin-top:3px;" x-text="d.nilai+'%'"></div>
                                    </button>
                                </template>
                            </div>
                            <p x-show="data.diskons.length === 0" style="color:#999; font-size:12px; margin:6px 0 0;">Tidak ada diskon.</p>
                        </div>
                    </div>

                    {{-- Stock --}}
                    <div style="display:flex; flex-wrap:wrap; align-items:center; gap:12px; padding-top:14px; border-top:1px solid #eee;">
                        <span style="min-width:110px; width:110px; font-weight:600; font-size:13px; color:#333;">Stock</span>
                        <span style="color:#dc3545; font-size:13px;">Fitur stok dikelola oleh Gudang, tidak aktif di kasir.</span>
                    </div>

                </div>

                {{-- Footer --}}
                <div style="padding:14px 24px; border-top:1px solid #dee2e6; background:#fff;">
                    <button type="button" @click="confirmMenuModal()"
                        style="display:block; width:100%; height:46px; background:#00008b; color:#fff; font-size:14px; font-weight:700; border:none; cursor:pointer; letter-spacing:0.5px;"
                        onmouseover="this.style.background='#0000aa'" onmouseout="this.style.background='#00008b'"
                        x-text="menuDraft?.editIndex === null ? 'Tambah' : 'Simpan Perubahan'"></button>
                </div>

            </div>
        </div>
    </template>

    {{-- Modal Tambah Pelanggan --}}
    <div x-show="showPelangganModal" x-cloak class="fixed inset-0 z-[60] flex items-end justify-center bg-black/50 p-0 sm:items-center sm:p-4">
        <div class="max-h-[90vh] w-full overflow-y-auto rounded-t-xl bg-white shadow-xl sm:max-w-lg sm:rounded-lg" @click.outside="showPelangganModal = false">
            <div class="flex items-center justify-between border-b px-4 py-3">
                <h3 class="font-semibold text-gray-800">Tambah Pelanggan</h3>
                <button type="button" @click="showPelangganModal = false" class="text-2xl leading-none text-gray-400 hover:text-gray-600">&times;</button>
            </div>
            <div class="space-y-3 p-4">
                <div class="grid gap-1 sm:grid-cols-3 sm:items-center sm:gap-2">
                    <label class="text-sm font-medium text-gray-600">Nama Pelanggan (*)</label>
                    <input type="text" x-model="formPelanggan.nama" required class="sm:col-span-2 rounded border border-gray-300 px-3 py-2 text-sm">
                </div>
                <div class="grid gap-1 sm:grid-cols-3 sm:items-center sm:gap-2">
                    <label class="text-sm font-medium text-gray-600">Telpon</label>
                    <input type="tel" x-model="formPelanggan.telpon" class="sm:col-span-2 rounded border border-gray-300 px-3 py-2 text-sm">
                </div>
                <div class="grid gap-1 sm:grid-cols-3 sm:items-center sm:gap-2">
                    <label class="text-sm font-medium text-gray-600">Email</label>
                    <input type="email" x-model="formPelanggan.email" class="sm:col-span-2 rounded border border-gray-300 px-3 py-2 text-sm">
                </div>
                <div class="grid gap-1 sm:grid-cols-3 sm:items-center sm:gap-2">
                    <label class="text-sm font-medium text-gray-600">Alamat</label>
                    <input type="text" x-model="formPelanggan.alamat" class="sm:col-span-2 rounded border border-gray-300 px-3 py-2 text-sm">
                </div>
                <div class="grid gap-1 sm:grid-cols-3 sm:items-center sm:gap-2">
                    <label class="text-sm font-medium text-gray-600">Keterangan</label>
                    <input type="text" x-model="formPelanggan.keterangan" class="sm:col-span-2 rounded border border-gray-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div class="sticky bottom-0 border-t bg-white p-4">
                <button type="button" @click="simpanPelanggan()" :disabled="savingPelanggan"
                    class="flex w-full items-center justify-center gap-2 rounded bg-[#1565c0] py-2.5 text-sm font-semibold text-white hover:bg-blue-800 disabled:opacity-60">
                    <span x-show="!savingPelanggan">Simpan Data</span>
                    <span x-show="savingPelanggan">Menyimpan...</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Modal Pembayaran — alur mengikuti referensi: pilih jenis, isi nominal,
         nomor transaksi/bukti, pelanggan, lalu Tambah Pembayaran (boleh berkali-kali) --}}
    <div x-show="showBayarModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/50 p-4">
        <div class="mx-auto w-full max-w-2xl rounded-lg bg-white p-6 shadow-xl" @click.outside="showBayarModal = false">
            <div class="mb-4 flex items-start justify-between">
                <h3 class="text-lg font-semibold">Pembayaran</h3>
                <button type="button" @click="showBayarModal = false" class="text-2xl leading-none text-gray-400 hover:text-gray-600">&times;</button>
            </div>

            <div class="space-y-4">
                <div class="grid gap-1 sm:grid-cols-3 sm:items-center sm:gap-2">
                    <label class="text-sm font-medium text-gray-600">Total Transaksi</label>
                    <p class="sm:col-span-2 text-2xl font-bold text-[#1e88e5]" x-text="formatShort(totalNet)"></p>
                </div>

                <div class="grid gap-1 sm:grid-cols-3 sm:items-start sm:gap-2">
                    <label class="text-sm font-medium text-gray-600">Jenis Pembayaran</label>
                    <div class="sm:col-span-2 flex flex-wrap gap-2">
                        <template x-for="b in data.banks" :key="b.id">
                            <button type="button" @click="bayarForm.bank = b"
                                :class="bayarForm.bank?.id === b.id ? 'bg-[#1e88e5] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                                class="rounded px-3 py-2 text-xs font-bold" x-text="b.nama"></button>
                        </template>
                        <p x-show="data.banks.length === 0" class="text-xs text-red-600">
                            Belum ada jenis pembayaran. Manajer dapat menambah di Master → Bank (fungsi: kasir).
                        </p>
                    </div>
                </div>

                <div class="grid gap-1 sm:grid-cols-3 sm:items-start sm:gap-2">
                    <label class="text-sm font-medium text-gray-600">Nominal Pembayaran</label>
                    <div class="sm:col-span-2">
                        <input type="text" inputmode="numeric" :value="nominalFormatted" @input="onNominalInput($event)"
                            class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
                        <div class="mt-2 grid grid-cols-3 gap-1.5 sm:grid-cols-5">
                            <button type="button" @click="bayarForm.nominal = 0"
                                class="rounded bg-gray-100 py-2 text-xs font-semibold hover:bg-gray-200">CE</button>
                            <button type="button" @click="bayarForm.nominal = sisaBayar > 0 ? sisaBayar : totalNet"
                                class="rounded bg-gray-100 py-2 text-xs font-semibold hover:bg-gray-200"
                                x-text="formatShort(sisaBayar > 0 ? sisaBayar : totalNet)"></button>
                            <template x-for="n in [1000, 2000, 5000, 10000, 20000, 50000, 100000]" :key="n">
                                <button type="button" @click="bayarForm.nominal = (bayarForm.nominal || 0) + n"
                                    class="rounded bg-gray-100 py-2 text-xs font-semibold hover:bg-gray-200" x-text="formatShort(n)"></button>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="grid gap-1 sm:grid-cols-3 sm:items-center sm:gap-2">
                    <label class="text-sm font-medium text-gray-600">Nomor Transaksi</label>
                    <input type="text" x-model="bayarForm.nomor_transaksi" class="sm:col-span-2 rounded border border-gray-300 px-3 py-2 text-sm">
                </div>

                <div class="grid gap-1 sm:grid-cols-3 sm:items-center sm:gap-2">
                    <label class="text-sm font-medium text-gray-600">Nomor Bukti Transaksi</label>
                    <input type="text" x-model="bayarForm.nomor_bukti" class="sm:col-span-2 rounded border border-gray-300 px-3 py-2 text-sm">
                </div>

                <div class="grid gap-1 sm:grid-cols-3 sm:items-start sm:gap-2">
                    <label class="text-sm font-medium text-gray-600">Pelanggan (*)</label>
                    <div class="sm:col-span-2">
                        <input type="text" x-model="namaPelanggan" list="pos-pelanggan-list" placeholder="Nama pelanggan"
                            class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
                        <datalist id="pos-pelanggan-list">
                            <template x-for="p in data.pelanggan" :key="p.id">
                                <option :value="p.nama"></option>
                            </template>
                        </datalist>
                        <p class="mt-1 text-[10px] text-gray-400">Nama baru otomatis tersimpan sebagai pelanggan.</p>
                    </div>
                </div>

                {{-- Daftar pembayaran yang sudah masuk --}}
                <div x-show="payments.length > 0" class="rounded border border-gray-200 text-sm">
                    <template x-for="(p, i) in payments" :key="p.key">
                        <div class="flex items-center justify-between border-b border-gray-100 px-3 py-2 last:border-b-0">
                            <span class="font-medium" x-text="p.jenis"></span>
                            <span class="flex items-center gap-2">
                                <span x-text="formatShort(p.nominal)"></span>
                                <button type="button" @click="payments.splice(i, 1)" class="text-red-500 hover:text-red-700">&times;</button>
                            </span>
                        </div>
                    </template>
                    <div class="flex items-center justify-between bg-gray-50 px-3 py-2 font-bold">
                        <span x-text="sisaBayar > 0 ? 'Kurang' : 'Kembali'"></span>
                        <span :class="sisaBayar > 0 ? 'text-red-600' : 'text-green-600'"
                            x-text="formatShort(sisaBayar > 0 ? sisaBayar : kembalian)"></span>
                    </div>
                </div>
            </div>

            <div class="mt-5 space-y-2">
                <button type="button" @click="tambahPembayaran()"
                    class="w-full rounded bg-[#00008b] py-3 text-sm font-bold text-white hover:bg-blue-900">Tambah Pembayaran</button>
                <button type="button" @click="prosesBayarDanCetak()" :disabled="saving"
                    class="w-full rounded bg-[#f9a825] py-3 text-sm font-bold text-gray-900 hover:bg-[#f57f17] disabled:opacity-50">
                    <span x-text="saving ? 'Menyimpan...' : 'Print Note & Finish'"></span>
                </button>
            </div>
        </div>
    </div>

    {{-- Form tersembunyi: dikirim saat Print Note & Finish --}}
    <form x-ref="posForm" method="POST" action="{{ route('pos.store') }}" class="hidden">
        @csrf
        <input type="hidden" name="nomor_nota" :value="nomorNota">
        <input type="hidden" name="id_pelanggan" :value="idPelanggan || ''">
        <input type="hidden" name="nama_pelanggan" :value="namaPelanggan || ''">
        <input type="hidden" name="id_unit" :value="idUnit || ''">
        <input type="hidden" name="tipe_penjualan" :value="tipePenjualan">
        <input type="hidden" name="diskon_nominal" :value="diskonAmount">
        <div x-ref="posFormRows"></div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function posKasir(data) {
    return {
        data,
        nomorNota: data.nomorNota,
        activePanel: 'menu',
        activeKategori: data.kategoriMenu[0]?.nama || '',
        search: '',
        cart: [],
        payments: [],
        appliedDiskons: [],
        idPelanggan: null,
        namaPelanggan: '',
        idUnit: data.units[0]?.id || null,
        tipePenjualan: data.tipeOrder[0] || 'DINE IN',
        showPelangganModal: false,
        showBayarModal: false,
        showMenuModal: false,
        menuDraft: null,
        cartKeySeq: 0,
        paymentKeySeq: 0,
        saving: false,
        savingPelanggan: false,
        formPelanggan: { nama: '', telpon: '', email: '', alamat: '', keterangan: '' },
        bayarForm: { bank: null, nominal: 0, nomor_transaksi: '', nomor_bukti: '' },

        get menuDraftLineTotal() {
            if (!this.menuDraft) return 0;
            return Math.round((this.menuDraft.harga || 0) * (this.menuDraft.qty || 1));
        },

        initPos() {
            if (this.data.kategoriMenu?.length) {
                this.activePanel = 'menu';
                this.activeKategori = this.data.kategoriMenu[0].nama;
            }
        },

        get currentKategoriItems() {
            const kat = this.data.kategoriMenu.find(k => k.nama === this.activeKategori);
            return kat ? kat.items : [];
        },

        get filteredMenuItems() {
            const q = this.search.toLowerCase();
            return this.currentKategoriItems.filter(i =>
                !q || i.nama.toLowerCase().includes(q)
            );
        },

        get filteredPelanggan() {
            const q = this.search.toLowerCase().trim();
            if (this.activePanel !== 'customer' || !q) {
                return this.data.pelanggan;
            }
            return this.data.pelanggan.filter(p =>
                p.nama.toLowerCase().includes(q) ||
                (p.telpon && String(p.telpon).includes(q))
            );
        },

        get totalHarga() {
            return this.cart.reduce((s, i) => s + i.harga * i.jumlah, 0);
        },

        get diskonAmount() {
            let d = 0;
            let base = this.totalHarga;
            this.appliedDiskons.forEach(disk => {
                if (disk.tipe === 'persen') d += base * (disk.nilai / 100);
                else d += disk.nilai;
            });
            return Math.round(d);
        },

        get totalNet() {
            return Math.max(0, this.totalHarga - this.diskonAmount);
        },

        // Total dari semua pembayaran yang sudah ditambahkan
        get totalDibayar() {
            return this.payments.reduce((s, p) => s + p.nominal, 0);
        },

        get sisaBayar() {
            return Math.max(0, this.totalNet - this.totalDibayar);
        },

        get kembalian() {
            return Math.max(0, this.totalDibayar - this.totalNet);
        },

        get nominalFormatted() {
            return this.bayarForm.nominal
                ? new Intl.NumberFormat('id-ID').format(this.bayarForm.nominal)
                : '';
        },

        setPanel(panel, kategori = null) {
            this.activePanel = panel;
            if (kategori) this.activeKategori = kategori;
        },

        openMenuModal(item) {
            this.menuDraft = {
                editIndex: null,
                id_menu: item.id_menu,
                nama: item.nama,
                harga_asli: item.harga_asli ?? item.harga,
                harga: item.harga_asli ?? item.harga,
                qty: 1,
                catatan: '',
            };
            this.showMenuModal = true;
        },

        // Ubah item yang sudah ada di nota (qty / harga diskon / note)
        editCartItem(idx) {
            const item = this.cart[idx];
            if (!item) return;
            this.menuDraft = { ...item, editIndex: idx, qty: item.jumlah };
            this.showMenuModal = true;
        },

        closeMenuModal() {
            this.showMenuModal = false;
            this.menuDraft = null;
        },

        applyItemDiskon(d) {
            if (!this.menuDraft) return;
            const base = this.menuDraft.harga_asli;
            if (d.tipe === 'persen') {
                this.menuDraft.harga = Math.max(0, Math.round(base * (1 - d.nilai / 100)));
            } else {
                this.menuDraft.harga = Math.max(0, Math.round(base - d.nilai));
            }
        },

        confirmMenuModal() {
            if (!this.menuDraft || this.menuDraft.qty < 1) return;

            const row = {
                cartKey: this.menuDraft.cartKey ?? ++this.cartKeySeq,
                id_menu: this.menuDraft.id_menu,
                nama: this.menuDraft.nama,
                harga_asli: this.menuDraft.harga_asli,
                harga: this.menuDraft.harga,
                jumlah: this.menuDraft.qty,
                catatan: this.menuDraft.catatan || '',
            };

            if (this.menuDraft.editIndex === null) {
                this.cart.push(row);
            } else {
                this.cart[this.menuDraft.editIndex] = row;
            }

            this.closeMenuModal();
        },

        changeCartQty(idx, delta) {
            const item = this.cart[idx];
            if (!item) return;
            item.jumlah += delta;
            if (item.jumlah < 1) {
                this.cart.splice(idx, 1);
            }
        },

        removeCart(idx) {
            this.cart.splice(idx, 1);
        },

        applyDiskon(d) {
            if (!this.appliedDiskons.find(x => x.id_diskon === d.id_diskon)) {
                this.appliedDiskons.push(d);
                this.toast('Diskon ' + d.nama + ' diterapkan');
            }
        },

        pilihPelanggan(p) {
            this.idPelanggan = p.id;
            this.namaPelanggan = p.nama;
            this.toast('Pelanggan: ' + p.nama);
        },

        // ── Pembayaran (bisa beberapa metode dalam satu nota) ─────────────
        openBayarModal() {
            if (this.cart.length === 0) {
                this.toast('Tambahkan item terlebih dahulu', 'warning');
                return;
            }
            this.bayarForm = {
                bank: this.data.banks[0] || null,
                nominal: this.sisaBayar,
                nomor_transaksi: '',
                nomor_bukti: '',
            };
            this.showBayarModal = true;
        },

        onNominalInput(e) {
            const digits = e.target.value.replace(/\D/g, '');
            this.bayarForm.nominal = digits ? parseInt(digits, 10) : 0;
            e.target.value = this.nominalFormatted;
        },

        tambahPembayaran() {
            if (!this.bayarForm.bank) {
                this.toast('Pilih jenis pembayaran', 'warning');
                return;
            }
            if (!this.bayarForm.nominal || this.bayarForm.nominal < 1) {
                this.toast('Nominal pembayaran belum diisi', 'warning');
                return;
            }

            this.payments.push({
                key: ++this.paymentKeySeq,
                id_bank: this.bayarForm.bank.id,
                jenis: this.bayarForm.bank.nama,
                nominal: this.bayarForm.nominal,
                nomor_transaksi: this.bayarForm.nomor_transaksi || '',
                nomor_bukti: this.bayarForm.nomor_bukti || '',
            });

            this.bayarForm.nominal = this.sisaBayar;
            this.bayarForm.nomor_transaksi = '';
            this.bayarForm.nomor_bukti = '';

            if (this.sisaBayar === 0) {
                // Do not close modal automatically, let user click Print Note & Finish
                this.toast('Pembayaran lengkap. Tekan Print Note & Finish.');
            }
        },

        prosesBayarDanCetak() {
            if (this.bayarForm.nominal > 0 && this.sisaBayar > 0) {
                this.tambahPembayaran();
            }
            if (this.sisaBayar <= 0) {
                this.submitTransaksi();
            } else {
                this.toast('Pembayaran masih kurang ' + this.formatShort(this.sisaBayar), 'warning');
            }
        },

        // ── Simpan transaksi lalu cetak struk ────────────────────────────
        submitTransaksi() {
            if (this.cart.length === 0) {
                this.toast('Tambahkan item terlebih dahulu', 'warning');
                return;
            }
            if (this.payments.length === 0) {
                this.toast('Tambahkan pembayaran terlebih dahulu', 'warning');
                this.openBayarModal();
                return;
            }
            if (this.sisaBayar > 0) {
                this.toast('Pembayaran masih kurang ' + this.formatShort(this.sisaBayar), 'warning');
                return;
            }

            const rows = [];
            this.cart.forEach((item, i) => {
                rows.push(this.hidden(`items[${i}][id_menu]`, item.id_menu));
                rows.push(this.hidden(`items[${i}][jumlah]`, item.jumlah));
                rows.push(this.hidden(`items[${i}][harga_satuan]`, item.harga));
                rows.push(this.hidden(`items[${i}][catatan]`, item.catatan || ''));
            });
            this.payments.forEach((p, i) => {
                rows.push(this.hidden(`payments[${i}][jenis]`, p.jenis));
                rows.push(this.hidden(`payments[${i}][id_bank]`, p.id_bank ?? ''));
                rows.push(this.hidden(`payments[${i}][nominal]`, p.nominal));
                rows.push(this.hidden(`payments[${i}][nomor_transaksi]`, p.nomor_transaksi || ''));
                rows.push(this.hidden(`payments[${i}][nomor_bukti]`, p.nomor_bukti || ''));
            });

            this.$refs.posFormRows.innerHTML = rows.join('');
            this.saving = true;
            this.$refs.posForm.submit();
        },

        hidden(name, value) {
            const safe = String(value ?? '').replace(/"/g, '&quot;');
            return `<input type="hidden" name="${name}" value="${safe}">`;
        },

        formatRupiah(v) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(v || 0));
        },

        formatShort(v) {
            return new Intl.NumberFormat('id-ID').format(Math.round(v || 0)) + ',-';
        },

        toast(title, icon = 'success') {
            if (typeof Swal === 'undefined') return;
            Swal.fire({ toast: true, position: 'top-end', icon, title, showConfirmButton: false, timer: 1800 });
        },

        async simpanPelanggan() {
            if (!this.formPelanggan.nama?.trim()) {
                Swal.fire({ icon: 'warning', title: 'Nama pelanggan wajib diisi' });
                return;
            }
            this.savingPelanggan = true;
            try {
                const res = await fetch('{{ route('pos.pelanggan.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        nama_pelanggan: this.formPelanggan.nama.trim(),
                        telpon: this.formPelanggan.telpon?.trim() || null,
                        email: this.formPelanggan.email?.trim() || null,
                        alamat: this.formPelanggan.alamat?.trim() || null,
                        keterangan: this.formPelanggan.keterangan?.trim() || null,
                    }),
                });
                const json = await res.json().catch(() => ({}));
                if (!res.ok) {
                    const errs = json.errors ? Object.values(json.errors).flat().join('\n') : (json.message || 'Gagal menyimpan pelanggan');
                    Swal.fire({ icon: 'error', title: 'Gagal menyimpan', text: errs });
                    return;
                }
                if (json.success && json.pelanggan) {
                    this.data.pelanggan.push(json.pelanggan);
                    this.pilihPelanggan(json.pelanggan);
                    this.showPelangganModal = false;
                    this.formPelanggan = { nama: '', telpon: '', email: '', alamat: '', keterangan: '' };
                }
            } catch (e) {
                Swal.fire({ icon: 'error', title: 'Koneksi gagal', text: 'Periksa jaringan lalu coba lagi.' });
            } finally {
                this.savingPelanggan = false;
            }
        },
    };
}
</script>
<style>
[x-cloak] { display: none !important; }
@media print {
    aside, header, .no-print { display: none !important; }
}
</style>
@endpush
