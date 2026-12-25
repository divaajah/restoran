# Dokumen Pengujian Sistem (Black Box Testing)

## Sistem Informasi Manajemen Restoran

Berikut adalah skenario pengujian black box untuk memverifikasi fungsionalitas sistem secara menyeluruh berdasarkan role pengguna.

| No | Fitur | Role | Skenario Pengujian | Hasil yang Diharapkan | Status |
|:---|:---|:---|:---|:---|:---|
| 1 | **Autentikasi (Login)** | Guest | Mengisi email dan password yang valid lalu menekan tombol login. | Sistem mengarahkan pengguna ke halaman dashboard sesuai hak akses (role). | [ ] Berhasil |
| 2 | **Autentikasi (Login)** | Guest | Mengisi kredensial yang salah lalu menekan tombol login. | Sistem menampilkan pesan error kredensial tidak valid dan tetap di login. | [ ] Berhasil |
| 3 | **Logout** | Semua Role | Mengklik tombol logout pada menu profil. | Sesi pengguna berakhir, dan sistem mengarahkan kembali ke halaman login. | [ ] Berhasil |
| 4 | **Dashboard Manajer** | Manajer | Mengakses halaman dashboard dengan akun Manajer. | Menampilkan statistik pendapatan, grafik penjualan, transaksi terbaru, dan ringkasan Apriori. | [ ] Berhasil |
| 5 | **Dashboard Kasir** | Kasir | Mengakses halaman dashboard dengan akun Kasir. | Menampilkan informasi shift aktif, ringkasan transaksi harian, dan shortcut ke menu POS. | [ ] Berhasil |
| 6 | **Dashboard Gudang** | Gudang | Mengakses halaman dashboard dengan akun Gudang. | Menampilkan ringkasan total item, bahan baku, permintaan pending, dan peringatan stok menipis. | [ ] Berhasil |
| 7 | **Profil Pengguna** | Semua Role | Memperbarui data profil, foto, dan mengunduh QR Code profil. | Data profil diperbarui, foto berubah, dan file QR berhasil diunduh ke perangkat. | [ ] Berhasil |
| 8 | **Manajemen Pengguna** | Manajer | Menambah, mengubah data, dan menghapus pengguna sistem (Kasir/Gudang). | Data pengguna berhasil disimpan, diubah, atau dihapus dari database. | [ ] Berhasil |
| 9 | **Status Pengguna** | Manajer | Mengubah status aktif/non-aktif pengguna (Toggle Status). | Status pengguna berubah; pengguna non-aktif tidak dapat masuk ke sistem. | [ ] Berhasil |
| 10 | **Master Kategori** | Manajer, Gudang | Mengelola (Tambah/Edit/Hapus) kategori bahan dan menu. | Data kategori tersimpan dengan benar dan muncul pada dropdown formulir lainnya. | [ ] Berhasil |
| 11 | **Master Bahan Baku** | Manajer, Gudang | Mengelola data bahan baku beserta set limit peringatan stok minimum. | Data bahan baku berhasil diperbarui dan limit stok dapat di-update. | [ ] Berhasil |
| 12 | **Manajemen Menu** | Manajer | Menambah, mengedit, dan menghapus menu restoran beserta gambarnya. | Menu, harga, dan gambar berhasil dikelola serta langsung terupdate di POS kasir. | [ ] Berhasil |
| 13 | **Master Bank** | Manajer | Menambah, mengubah, dan menghapus opsi pembayaran Bank/E-Wallet. | Opsi pembayaran bank berhasil disimpan dan muncul saat proses pembayaran di POS. | [ ] Berhasil |
| 14 | **Master Diskon** | Manajer | Mengelola besaran atau jenis diskon promosi yang berlaku. | Data diskon berhasil tersimpan dan dapat diaplikasikan pada transaksi pelanggan. | [ ] Berhasil |
| 15 | **Tipe Penjualan** | Manajer | Mengelola opsi tipe pesanan (misal: Dine-in, Takeaway). | Tipe penjualan berhasil ditambahkan dan dapat dipilih saat membuat transaksi di POS. | [ ] Berhasil |
| 16 | **Analisis Apriori** | Manajer | Menjalankan proses algoritma Apriori dan mengekspor hasilnya. | Sistem berhasil menghitung aturan asosiasi antar menu dan hasil dapat diunduh (Export). | [ ] Berhasil |
| 17 | **POS Kasir (Penjualan)** | Kasir, Manajer | Memasukkan item ke keranjang, memilih tipe penjualan, pelanggan, dan bayar. | Transaksi diproses, stok berkurang otomatis, kembalian terhitung, dan struk tercetak. | [ ] Berhasil |
| 18 | **POS Pesanan** | Kasir, Manajer | Memantau daftar antrean pesanan dapur dan mengubah statusnya. | Status pesanan berhasil diperbarui menjadi 'Done' dan fitur edit/void terkunci. | [ ] Berhasil |
| 19 | **Manajemen Shift** | Kasir, Manajer | Melakukan 'Buka Shift' pada awal kerja dan 'Tutup Shift' pada akhir. | Shift terekam dengan benar beserta saldo awal, pendapatan, pengeluaran, dan saldo akhir. | [ ] Berhasil |
| 20 | **Kas Kecil** | Kasir, Manajer | Mencatat pengeluaran operasional (kas kecil) saat shift berjalan. | Pengeluaran tercatat dan otomatis mengurangi total pendapatan kasir saat penutupan shift. | [ ] Berhasil |
| 21 | **Laporan Penjualan** | Manajer, Kasir | Membuka laporan penjualan (Laporan Manajer & POS Laporan) lalu export data. | Data dirender secara akurat sesuai filter tanggal dan berhasil diekspor (Excel/PDF). | [ ] Berhasil |
| 22 | **Log Aktifitas POS** | Manajer, Kasir | Memantau dan mengekspor riwayat log aktifitas (login/logout/transaksi) kasir. | Sistem menampilkan jejak aktifitas kasir beserta waktunya dengan akurat. | [ ] Berhasil |
| 23 | **Void Transaksi** | Manajer | Melakukan pembatalan (void) pada transaksi selesai via Riwayat Transaksi. | Transaksi ditandai batal (void) secara sistem dan stok yang terpotong dikembalikan (Rollback). | [ ] Berhasil |
| 24 | **Permintaan Bahan Baku** | Gudang | Membuat permintaan (Request), menyetujui (Approve), dan menyelesaikan (Selesai). | Alur permintaan dari outlet terekam, status berubah, dan stok mutasi antar entitas berhasil. | [ ] Berhasil |
| 25 | **Produksi Gudang** | Gudang | Mencatat proses olahan (konversi) barang mentah menjadi setengah jadi/jadi. | Stok bahan dasar pembentuk (resep) berkurang dan stok barang hasil produksi bertambah. | [ ] Berhasil |
| 26 | **Barang Keluar (Item Out)** | Gudang | Mencatat pengeluaran bahan/item akibat rusak, kadaluarsa, atau hilang. | Stok bahan di inventaris gudang langsung berkurang dengan alasan yang jelas tercatat. | [ ] Berhasil |
| 27 | **Pembelian Bahan** | Gudang | Mencatat barang masuk dari hasil pembelian (Purchase Order) ke supplier. | Pencatatan berhasil, jumlah stok bahan baku otomatis bertambah pada sistem. | [ ] Berhasil |
| 28 | **Stock Opname (Bahan)** | Gudang | Mencocokkan data stok fisik bahan baku dengan data sistem. | Sistem merekam selisih/penyesuaian, dan stok akhir diperbarui mengikuti data fisik. | [ ] Berhasil |
| 29 | **Stock Opname (Item)** | Gudang | Mencocokkan data stok fisik produk/item (non-bahan baku) dengan sistem. | Sistem merekam penyesuaian stok item secara akurat seperti halnya opname bahan. | [ ] Berhasil |
| 30 | **Manajemen Supplier** | Gudang | Menambahkan, mengedit, dan menghapus informasi kontak data supplier. | Data supplier tersimpan dan tersedia untuk dipilih pada saat penginputan Pembelian Bahan. | [ ] Berhasil |
