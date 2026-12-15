# pertemuan-12
# P12 - Penyelesaian atau Pengembalian Objek Transaksi dengan MVC
## A. Dokumentasi Persiapan Baseline P11
### A.1. Workspace dan Artefak P11
Artefak P11 telah disalin ke workspace `dpwl-nim\` sebagai dasar pengembangan P12. Pengembangan 
dilakukan secara kumulatif dengan mempertahankan struktur aplikasi dan fitur dari pertemuan 
sebelumnya.
### A.2. Struktur Aplikasi dan Basis Data
Struktur aplikasi homemade MVC dan konfigurasi basis data MySQL telah diperiksa. Tabel yang 
digunakan dalam proses pengembalian meliputi `t_sewa`, `t_pilih`, `t_mobil`, `t_bayar`, `t_penyewa`, 
dan `t_kembali`.
Pemeriksaan konfigurasi dan koneksi basis data dilakukan sebelum implementasi P12 dimulai

### A.3. Pemeriksaan Fitur Serah Terima P11
Fitur serah terima kendaraan P11 diperiksa melalui aplikasi. Pemeriksaan mencakup daftar transaksi, 
detail transaksi, informasi penyewa dan kendaraan, proses konfirmasi, pencatatan waktu aktual 
pengambilan, perubahan status, serta pencegahan pemrosesan ulang.
Hasil pemeriksaan:
- Status pengujian: [isi sesuai hasil aktual].
- Temuan: [isi jika terdapat kendala].
- Perbaikan: [isi jika dilakukan].
Jangan mengisi status pengujian dengan

### A.4. Pemeriksaan Fitur Pembayaran dan Pelunasan
Fitur pembayaran DP, verifikasi pembayaran, dan pelunasan diperiksa melalui aplikasi. Pemeriksaan 
mencakup nominal pembayaran, jenis pembayaran, status verifikasi, keterkaitan pembayaran dengan 
transaksi, perubahan status transaksi, serta penyajian informasi pembayaran.
Hasil pemeriksaan:
- Status pengujian: [berhasi].
- Temuan: [tidak menemukan kendala].
- Perbaikan: [tidak ada perbaikan].

### A.5. Dokumentasi dan Repositori Git
Dokumentasi P12 disiapkan pada `pertemuan-12\README.md`. Workspace `dpwl-nim\` digunakan untuk 
pengembangan aplikasi secara kumulatif, sedangkan hasil pekerjaan disimpan pada direktori 
`pertemuan-12\`.
Pengelolaan versi dilakukan secara bertahap menggunakan Git dengan perintah `git add .`, `git commit 
-m`, dan `git push`.


## B. Analisis Persyaratan Pengembalian Kendaraan
P12 mengembangkan proses pengembalian kendaraan setelah transaksi memenuhi persyaratan pembayaran, 
yaitu pembayaran DP dan pelunasan telah diverifikasi valid. Transaksi yang dapat diproses harus 
berstatus `lunas` dan belum pernah dicatat pada tahap pengembalian.
Proses pengembalian menggunakan tabel `t_sewa`, `t_bayar`, `t_penyewa`, `t_pilih`, `t_mobil`, dan 
`t_kembali`. Data pengembalian dicatat pada tingkat transaksi melalui satu record pada tabel 
`t_kembali`, yang mencakup waktu aktual, kondisi pengembalian, keterangan, dan referensi pembayaran 
pelunasan.
Kondisi pengembalian terdiri atas `normal`, `terlambat`, dan `rusak`. Pengembalian normal mengubah 
status transaksi menjadi `selesai` dan kendaraan menjadi `tersedia`. Pengembalian terlambat 
mempertahankan status transaksi `lunas` untuk menunggu proses denda pada P13, sedangkan kendaraan 
menjadi `tersedia`. Pengembalian rusak mengubah status transaksi menjadi `selesai` dan seluruh 
kendaraan dalam transaksi menjadi `tidaktersedia`.
Implementasi direncanakan menggunakan pemisahan tanggung jawab MVC. Model mengelola pengambilan, 
validasi, dan penyimpanan data; Controller menangani permintaan, pengendalian akses, serta alur 
proses; sedangkan View menyajikan informasi dan formulir pengembalian.
Analisis ini menjadi dasar implementasi pada Bagian C sampai dengan F. Pencatatan denda dan riwayat 
transaksi tidak termasuk ruang lingkup implementasi P12.

## C. Implementasi Model Pengembalian
### File yang Diimplementasikan
`application/models/Pengembalian_model.php`
Model Pengembalian bertanggung jawab untuk mengambil data transaksi yang memenuhi persyaratan 
pengembalian, mengambil detail transaksi, membuat kode pengembalian, memvalidasi persyaratan 
pengembalian, serta menyimpan data pengembalian dan memperbarui status transaksi maupun kendaraan.
### Method Model
| Method | Tanggung Jawab |
|---|---|
| `__construct()` | Menginisialisasi koneksi basis data MySQLi. |
| `getDaftarPengembalian()` | Mengambil daftar transaksi yang memenuhi persyaratan pengembalian. |
| `getDetailPengembalian()` | Mengambil detail transaksi, penyewa, pembayaran pelunasan, dan 
kendaraan. |
| `getDaftarKendaraan()` | Mengambil daftar kendaraan berdasarkan transaksi. |
| `buatKodePengembalian()` | Membuat kode pengembalian dengan format `RET/YYYYMMDD/NN`. |
| `prosesPengembalian()` | Memvalidasi dan memproses pengembalian, menyimpan data, serta memperbarui 
status transaksi dan kendaraan. |
### Implementasi Basis Data
- Pengambilan dan pengolahan data menggunakan prepared statement MySQLi.
- Relasi data transaksi, penyewa, pembayaran, dan kendaraan diambil melalui kueri lintas tabel.
- Proses penyimpanan menggunakan transaksi basis data (`begin_transaction()`, `commit()`, dan 
`rollback()`) untuk menjaga konsistensi perubahan data.
### Status Implementasi dan Pemeriksaan
- [x] Model Pengembalian telah diimplementasikan.
- [x] Pemeriksaan sintaks PHP telah dilakukan.
- [ ] Pengujian fungsional seluruh skenario pengembalian.
- [ ] Pemeriksaan konsistensi data pada tabel `t_kembali`, `t_sewa`, dan `t_mobil`.
**Catatan:** Pengujian fungsional dan pemeriksaan konsistensi data secara menyeluruh dilakukan pada 
tahap F.7 setelah seluruh komponen aplikasi terintegrasi.
 ## D. Implementasi Controller Pengembalian
### File yang Diimplementasikan
`application/controllers/Pengembalian_controller.php`
Controller Pengembalian bertanggung jawab menangani permintaan untuk menampilkan daftar transaksi, 
menampilkan detail transaksi, dan memproses pengembalian kendaraan. Controller menggunakan 
`Pengembalian_model` sebagai komponen pengelolaan data dan proses bisnis.
### Method Controller
| Method | Tanggung Jawab |
|---|---|
| `__construct()` | Memuat helper autentikasi dan menginisialisasi `Pengembalian_model`. |
| `index()` | Menampilkan daftar transaksi yang memenuhi persyaratan pengembalian. |
| `detail()` | Menampilkan detail transaksi berdasarkan kode sewa. |
| `proses()` | Menerima data formulir dan memanggil Model untuk memproses pengembalian. |
| `wajibMetode()` | Membatasi permintaan berdasarkan metode HTTP. |
| `redirectDenganPesan()` | Menyimpan pesan notifikasi dan menerapkan pola Post-Redirect-Get (PRG). 
|
### Pengendalian Akses dan Permintaan
- Akses Controller dibatasi menggunakan `require_admin_login()`.
- Halaman daftar dan detail menggunakan metode HTTP GET.
- Proses pengembalian menggunakan metode HTTP POST.
- Pesan hasil proses disimpan melalui session `flash_pengembalian`.
- Pengalihan halaman menerapkan pola Post-Redirect-Get (PRG).
- Validasi persyaratan bisnis dan pencegahan pengembalian ulang tetap dilakukan oleh Model.
### Status Implementasi dan Pemeriksaan
- [x] Controller Pengembalian telah diimplementasikan.
- [x] Kesesuaian pemanggilan method Controller dan Model telah diperiksa.
- [x] Pemeriksaan sintaks PHP telah dilakukan.
- [ ] Pengujian fungsional melalui aplikasi setelah integrasi Route dan View.

## E. Integrasi Route dan Menu Pengembalian Kendaraan
### File yang Diubah
1. `application/config/routes.php`
2. `application/views/templates/sidebar.php`
### Implementasi Route
Menambahkan tiga route untuk menghubungkan URL dengan `Pengembalian_controller`:
| URL | Controller dan Method |
|---|---|
| `admin/pengembalian` | `Pengembalian_controller/index` |
| `admin/pengembalian/detail/(:any)` | `Pengembalian_controller/detail/$1` |
| `admin/pengembalian/proses/(:any)` | `Pengembalian_controller/proses/$1` |
### Implementasi Menu
Menambahkan menu **Pengembalian Kendaraan** pada sidebar admin dengan tautan menuju 
`admin/pengembalian`.
### Pemeriksaan
- [x] Pemetaan ketiga route telah diperiksa.
- [x] Kesesuaian nama Controller dan method telah diperiksa.
- [x] Tautan menu Pengembalian Kendaraan telah diperiksa.
- [ ] Pengujian navigasi melalui browser setelah View selesai diimplementasikan.
**Catatan:** Pengujian navigasi dan integrasi melalui aplikasi dilakukan pada tahap F.7.
├── application/
│ ├── config/
│ │ └── routes.php
│ └── views/
│ └── templates/
│ └── sidebar.php
dpwl-nim-nama/
└── pertemuan-12/
 ├── application/
 │ ├── config/
 │ │ └── routes.php
  │ └── views/
 │ └── templates/
 │ └── sidebar.php
 └── README.md

### F.3. Menampilkan Informasi Transaksi dan Seluruh Kendaraan
View detail menampilkan informasi transaksi, identitas penyewa, periode sewa, tanggal dan waktu 
pengambilan, serta status transaksi. Informasi tersebut diterima melalui variabel `$detail` dari 
Controller.
Seluruh kendaraan yang terkait dengan transaksi ditampilkan melalui `$daftarKendaraan`. Informasi 
yang disajikan meliputi nomor polisi, nama kendaraan, tarif snapshot per hari, lama sewa, dan status 
kendaraan.
Pengembalian dicatat untuk seluruh kendaraan dalam satu transaksi. Oleh karena itu, admin perlu 
memeriksa seluruh kendaraan sebelum menentukan kondisi pengembalian.
F.4. Menampilkan Informasi Pembayaran Pelunasan
Pembayaran pelunasan menjadi dasar persyaratan pengembalian pada P12.

### F.4. Menampilkan Informasi Pembayaran Pelunasan
Modul P12 – DPWL – 2026/2027 Gasal – v1.0 – by Yohanes Setiawan Japriadi | Halaman 38
DESAIN DAN PEMROGRAMAN WEB LANJUTAN - PERTEMUAN 12
Modul P12 – DPWL – 2026/2027 Gasal – v1.0 – by Yohanes Setiawan Japriadi | Halaman 39
View detail menampilkan kode pembayaran, tanggal pembayaran, nominal pelunasan, metode pembayaran, 
dan status pembayaran. Informasi tersebut diterima melalui variabel `$detail` dari Controller.
Kode pembayaran pelunasan dikirim melalui input tersembunyi `kode_bayar` pada formulir pengembalian. 
Model tetap melakukan validasi untuk memastikan pembayaran berstatus valid, merupakan pembayaran 
milik transaksi yang diproses, dan belum pernah digunakan untuk pencatatan pengembalian.
F.5. Menampilkan Formulir dan Persyaratan Pengembalian
Formulir pengembalian digunakan admin untuk mencatat kondisi aktual kendaraan ketika diteri

### F.5. Menampilkan Formulir dan Persyaratan Pengembalian
View detail menyediakan formulir untuk mencatat kondisi pengembalian kendaraan. Formulir ditampilkan 
apabila transaksi berstatus `lunas`, kode pembayaran pelunasan tersedia, dan daftar kendaraan tidak 
kosong.
Formulir menyediakan pilihan kondisi `normal`, `terlambat`, dan `rusak`, serta kolom keterangan yang 
wajib diisi dengan batas maksimal 255 karakter. Data dikirim menggunakan metode HTTP POST ke route 
proses pengembalian berdasarkan kode transaksi.
Atribut `required` dan `maxlength` digunakan untuk membantu validasi masukan pada sisi peramban. 
Validasi akhir persyaratan pengembalian tetap dilakukan oleh Model.

### F.6. Menampilkan Kondisi Kendaraan dan Keterangan Pengembalian
Formulir pengembalian menyediakan tiga pilihan kondisi, yaitu `normal`, `terlambat`, dan `rusak`.
- Kondisi `normal` mengubah status transaksi menjadi `selesai` dan seluruh kendaraan menjadi 
`tersedia`.
- Kondisi `terlambat` mempertahankan status transaksi `lunas` sampai denda diterbitkan dan dibayar 
pada P13, sedangkan seluruh kendaraan menjadi `tersedia`.
- Kondisi `rusak` mengubah status transaksi menjadi `selesai` dan seluruh kendaraan dalam transaksi 
menjadi `tidaktersedia`.
### F.7. Pengujian Integrasi View, Controller, dan Model

Pengujian dilakukan melalui aplikasi menggunakan akun admin untuk memastikan bahwa View, Controller, Model, dan Route pada fitur pengembalian kendaraan telah terintegrasi dengan baik. Pemeriksaan basis data dilakukan melalui phpMyAdmin dengan mencocokkan data pada tabel `t_kembali`, `t_sewa`, dan `t_mobil`.

#### Hasil Pengujian

| No. | Skenario | Hasil Aktual | Status |
|---|---|---|---|
| 1 | Menampilkan daftar transaksi siap dikembalikan | [Tuliskan hasil pengujian tampilan daftar transaksi.] | [Berhasil/Gagal/Belum diuji] |
| 2 | Menampilkan detail transaksi dan seluruh kendaraan | [Tuliskan hasil pengujian halaman detail transaksi.] | [Berhasil/Gagal/Belum diuji] |
| 3 | Pengembalian normal | [Tuliskan hasil penyimpanan pengembalian normal dan perubahan status transaksi serta kendaraan.] | [Berhasil/Gagal/Belum diuji] |
| 4 | Pengembalian terlambat | [Tuliskan hasil penyimpanan pengembalian terlambat dan pemeriksaan status transaksi serta kendaraan.] | [Berhasil/Gagal/Belum diuji] |
| 5 | Pengembalian rusak | [Tuliskan hasil penyimpanan pengembalian rusak dan perubahan status kendaraan.] | [Berhasil/Gagal/Belum diuji] |
| 6 | Transaksi belum lunas | [Tuliskan respons aplikasi ketika transaksi belum lunas diproses.] | [Berhasil/Gagal/Belum diuji] |
| 7 | Pembayaran pelunasan tidak valid atau bukan milik transaksi | [Tuliskan respons aplikasi ketika pembayaran tidak memenuhi persyaratan.] | [Berhasil/Gagal/Belum diuji] |
| 8 | Pembayaran pelunasan sudah digunakan | [Tuliskan respons aplikasi ketika pembayaran yang sama digunakan kembali.] | [Berhasil/Gagal/Belum diuji] |
| 9 | Transaksi tanpa kendaraan | [Tuliskan respons aplikasi ketika transaksi tidak memiliki kendaraan.] | [Berhasil/Gagal/Belum diuji] |
| 10 | Keterangan kosong | [Tuliskan respons validasi ketika keterangan tidak diisi.] | [Berhasil/Gagal/Belum diuji] |
| 11 | Keterangan melebihi 255 karakter | [Tuliskan respons validasi ketika keterangan melebihi batas karakter.] | [Berhasil/Gagal/Belum diuji] |
| 12 | Kegagalan penyimpanan dan rollback | [Tuliskan hasil pemeriksaan ketika proses penyimpanan mengalami kegagalan.] | [Berhasil/Gagal/Belum diuji] |

#### Pemeriksaan Basis Data

Pemeriksaan dilakukan menggunakan phpMyAdmin untuk memastikan konsistensi data setelah proses pengembalian kendaraan.

1. **Tabel `t_kembali`**

   Memeriksa apakah data pengembalian berhasil tersimpan, meliputi kode pengembalian, waktu pengembalian, status pengembalian, keterangan, dan kode pembayaran.

2. **Tabel `t_sewa`**

   Memeriksa perubahan status transaksi sesuai kondisi pengembalian. Pengembalian normal dan rusak mengubah status transaksi menjadi `selesai`, sedangkan pengembalian terlambat mempertahankan status `lunas`.

3. **Tabel `t_mobil`**

   Memeriksa perubahan status seluruh kendaraan yang terkait dengan transaksi. Kendaraan menjadi `tersedia` untuk kondisi normal dan terlambat, sedangkan untuk kondisi rusak seluruh kendaraan dalam transaksi menjadi `tidaktersedia`.

Pemeriksaan juga dilakukan untuk memastikan satu transaksi hanya memiliki satu pencatatan pengembalian dan satu kode pembayaran pelunasan tidak digunakan kembali untuk pengembalian lain.

#### Catatan Pengujian dan Debugging

[Isi bagian ini dengan kendala yang ditemukan selama pengujian, penyebab kendala, tindakan perbaikan yang dilakukan, dan hasil pengujian ulang. Jika tidak ditemukan kendala, tuliskan bahwa pengujian berjalan tanpa kendala.]

**Kesimpulan Pengujian:**

[Isi berdasarkan hasil pengujian aktual. Jelaskan skenario yang berhasil, skenario yang gagal, dan skenario yang belum diuji. Pastikan kesimpulan sesuai dengan hasil pemeriksaan aplikasi dan basis data.]
