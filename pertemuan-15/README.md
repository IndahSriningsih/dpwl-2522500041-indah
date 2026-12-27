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

 

