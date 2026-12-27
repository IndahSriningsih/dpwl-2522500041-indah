 # P15 - Laporan Lanjutan, Pencetakan, dan Penguatan Arsitektur MVC

## A.5. Mendokumentasikan Baseline P14

### A. Validasi Baseline P14

| Komponen | Hasil Pemeriksaan | Status |
|---|---|---|
| Sumber artefak P14 | Menggunakan hasil pengembangan P14 sebagai dasar pengerjaan P15. | Sesuai |
| Workspace dan konfigurasi | Workspace aplikasi menggunakan PHP MVC tanpa framework dan konfigurasi Laragon. | Sesuai |
| Struktur aplikasi dan MVC | Struktur Model, View, Controller, Config, Helpers, dan Templates tersedia. | Sesuai |
| Koneksi basis data | Koneksi basis data menggunakan MySQLi dan MySQL pada Laragon. | Sesuai |
| Route Laporan Sewa | Route `admin/laporan/sewa` tersedia pada konfigurasi routes.php. | Sesuai |
| Controller Laporan Sewa | `Laporan_controller.php` memiliki method `sewa()`. | Sesuai |
| Model pengolahan laporan | `Dasbor_model.php` menyediakan method pengambilan data laporan. | Sesuai |
| View Laporan Sewa | View `admin/laporan_sewa.php` tersedia untuk menampilkan laporan. | Sesuai |
| Fitur P1–P14 | Fitur penyewaan kendaraan, pembayaran, verifikasi, serah terima, pengembalian, denda, dan dasbor analitik dipertahankan. | Sesuai |
| Pengujian kondisi awal | Pemeriksaan dilakukan pada login admin, dasbor analitik, dan halaman Laporan Sewa. | Sesuai |

### Temuan dan Perbaikan

- Baseline aplikasi menggunakan hasil pengembangan P14.
- Struktur aplikasi PHP MVC tetap dipertahankan.
- Konfigurasi koneksi basis data menggunakan MySQLi.
- Fitur Laporan Sewa digunakan sebagai dasar pengembangan keluaran cetak pada P15.
- Tidak dilakukan perubahan struktur basis data pada tahap persiapan baseline.
- Tidak membuat aplikasi baru karena P15 merupakan kelanjutan dari proyek sebelumnya.

### Status Baseline P14

**Siap Digunakan**

### Catatan

1. Pengembangan P15 dilanjutkan menggunakan workspace aplikasi yang telah digunakan pada P14.
2. Seluruh fitur P1 sampai P14 yang masih digunakan tetap dipertahankan.
3. Pengembangan P15 difokuskan pada laporan lanjutan dan keluaran cetak Laporan Sewa.
4. Pemeriksaan dilakukan sebelum menambahkan fitur baru agar tidak mengganggu fungsi aplikasi sebelumnya.
5. Hasil pekerjaan P15 disimpan pada folder repositori `pertemuan-15`.
6. Seluruh perubahan akan didokumentasikan dan disimpan menggunakan GitHub.

 ## B. Analisis Kebutuhan Laporan Lanjutan dan Pencetakan
### B.1. Kebutuhan Laporan Lanjutan
Pengembangan P15 melanjutkan fitur Laporan Sewa P14 dengan
mempertahankan penyaringan berdasarkan periode.
Informasi yang disajikan meliputi:
1. Periode laporan.
2. Rincian transaksi penyewaan.
3. Jumlah transaksi.
4. Total pembayaran sewa.
5. Total denda.
### B.2. Kebutuhan Keluaran Cetak
Keluaran cetak dikembangkan dengan ketentuan:
1. Menggunakan parameter periode yang sama dengan laporan pada layar.
2. Menampilkan rincian dan rekapitulasi laporan.
3. Menggunakan CSS @media print.
4. Menggunakan JavaScript window.print().
5. Menyembunyikan elemen antarmuka yang tidak diperlukan.
6. Mempertahankan pengendalian akses admin.
### B.3. Pemetaan Kebutuhan ke Komponen MVC
| Komponen | Tanggung Jawab |
| ---------- | ----------------------------------------------------- |
### B.4. Komponen yang Digunakan
| Komponen | File/Method | Rencana Penggunaan
|
| ---------- | ------------------------------------------ | ----------------------------------------
------ |
| Model | Dasbor_model::getLaporanTransaksi() | Digunakan kembali.
|
| Controller | Laporan_controller::sewa() | Dipertahankan dan disesuaikan jika
diperlukan. |
| Controller | Laporan_controller::cetakSewa() | Menangani keluaran cetak.
|
| Controller | Laporan_controller::ambilDataLaporanSewa() | Menyiapkan data laporan dan
rekapitulasi. |
| View | admin/laporan_sewa.php | Menampilkan laporan dan tombol cetak.
|
| View | admin/laporan_sewa_cetak.php | Menampilkan keluaran siap cetak.
|
| Route | admin/laporan/sewa/cetak | Mengakses method keluaran cetak.
|
### B.5. Ketentuan Pengembangan
- Menggunakan kembali Model laporan P14.
- Mempertahankan fitur P1–P14 yang masih digunakan.
- Menggunakan parameter dan kriteria laporan yang konsisten.
- Mempertahankan pengendalian akses admin.
- Tidak menambahkan fitur laporan lain di luar ruang lingkup P15.
- Tidak mengubah struktur basis data tanpa kebutuhan yang terbukti.
**Catatan:** Implementasi dan hasil pengujian akan dicatat pada
bagian berikutnya sesuai tahapan pengembangan P15.
 ## C. Pengolahan Data Laporan untuk Keluaran Cetak
### C.1. Model yang Digunakan
Model pengolahan laporan menggunakan berkas:
`application/models/Dasbor_model.php`
Method yang digunakan:
`getLaporanTransaksi($tanggalMulai, $tanggalSelesai)`
Method tersebut digunakan kembali untuk memperoleh data laporan Sewa berdasarkan periode transaksi.
### C.2. Teknik Pengolahan Data
Pengolahan data laporan menerapkan:
1. MySQLi untuk koneksi dan interaksi dengan basis data.
2. Prepared statement untuk pemrosesan parameter periode.
3. INNER JOIN untuk menghubungkan transaksi dengan data penyewa.
4. Subquery untuk menghitung jumlah kendaraan, pembayaran valid, dan denda.
5. COUNT() dan SUM() untuk penghitungan data.
6. Filtering berdasarkan tanggal mulai transaksi.
### C.3. Hasil Pemeriksaan
- Periode yang diperiksa: [isi periode pengujian].
- Kondisi data: [data tersedia/tidak tersedia].
- Kesesuaian data transaksi: [isi hasil pemeriksaan].
- Kesesuaian jumlah kendaraan: [isi hasil pemeriksaan].
- Kesesuaian pembayaran dan denda: [isi hasil pemeriksaan].
- Temuan atau perbaikan: [isi jika ada].
### C.4. Kesimpulan
Model laporan Sewa [dapat/belum dapat] digunakan kembali untuk menyediakan data pada halaman laporan
dan keluaran cetak.


