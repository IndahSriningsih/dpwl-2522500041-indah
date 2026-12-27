# pertemuan-14
 # A.5. Persiapan Struktur Dasbor Analitik

## 1. Tujuan

Tahap A.5 bertujuan mempersiapkan struktur halaman Dasbor Analitik pada aplikasi Sistem Informasi Penyewaan Kendaraan. Persiapan dilakukan agar halaman admin dapat menampilkan ringkasan data transaksi, informasi pembayaran, kendaraan yang disewa, serta grafik berdasarkan status penyewaan.

## 2. File yang Digunakan

File yang berkaitan dengan tahap ini meliputi:

1. `application/views/admin/index.php`
2. `application/views/templates/header.php`
3. `application/views/templates/sidebar.php`
4. `application/views/templates/footer.php`

## 3. Implementasi

Persiapan struktur Dasbor Analitik dilakukan melalui beberapa langkah:

1. Menggunakan template AdminLTE 2.4.18 sebagai tampilan utama halaman administrator.
2. Mengintegrasikan header, sidebar, konten, dan footer.
3. Menyiapkan area filter periode dasbor berdasarkan tanggal mulai dan tanggal selesai.
4. Menyiapkan komponen ringkasan transaksi.
5. Menyiapkan komponen grafik transaksi berdasarkan status penyewaan.
6. Menggunakan Chart.js untuk menampilkan grafik berbentuk Doughnut.
7. Memastikan struktur HTML dan PHP tetap mengikuti pola MVC yang digunakan pada aplikasi.

## 4. Komponen Dasbor Analitik

| No. | Komponen | Keterangan |
|---|---|---|
| 1 | Filter Periode | Memilih tanggal mulai dan tanggal selesai |
| 2 | Total Transaksi | Menampilkan jumlah transaksi |
| 3 | Kendaraan Disewa | Menampilkan jumlah kendaraan yang disewa |
| 4 | Pembayaran Terverifikasi | Menampilkan jumlah pembayaran valid |
| 5 | Nominal Pembayaran Valid | Menampilkan total nominal pembayaran valid |
| 6 | Transaksi Selesai | Menampilkan jumlah transaksi selesai |
| 7 | Denda Tercatat | Menampilkan jumlah denda |
| 8 | Grafik Doughnut | Menampilkan transaksi berdasarkan status penyewaan |

## 5. Hasil Implementasi

Halaman Dasbor Analitik dipersiapkan dengan menggunakan komponen AdminLTE dan Chart.js.

Tampilan dasbor menyediakan area filter periode, kotak ringkasan informasi, serta grafik Doughnut untuk memberikan gambaran mengenai kondisi operasional penyewaan kendaraan.

## 6. Pengujian

Pengujian dilakukan dengan memeriksa:

- Struktur header dan sidebar.
- Tampilan seluruh komponen ringkasan.
- Fungsi filter tanggal.
- Pemanggilan data transaksi.
- Tampilan grafik Doughnut.
- Kesesuaian tampilan dengan template AdminLTE 2.4.18.

## 7. Kesimpulan

Tahap A.5 merupakan persiapan struktur halaman Dasbor Analitik sebagai bagian dari pengembangan P14. Dengan adanya struktur ini, administrator dapat memperoleh informasi ringkasan operasional penyewaan kendaraan melalui satu halaman dasbor.

 # B. Analisis Kebutuhan Dasbor Analitik dan Laporan Transaksi

## B.1. Kebutuhan Dasbor

Dasbor analitik pada aplikasi Sistem Informasi Penyewaan Kendaraan digunakan untuk menampilkan ringkasan informasi operasional agar admin dapat mengetahui kondisi transaksi dengan lebih mudah.

Dasbor menampilkan enam indikator utama (KPI), yaitu:

1. **Total transaksi penyewaan**, yaitu jumlah transaksi penyewaan yang tercatat.
2. **Total kendaraan yang disewa**, yaitu jumlah kendaraan yang tercatat dalam detail transaksi.
3. **Total pembayaran terverifikasi**, yaitu jumlah pembayaran dengan status valid.
4. **Total nominal pembayaran terverifikasi**, yaitu akumulasi nominal pembayaran yang berstatus valid.
5. **Total transaksi selesai**, yaitu jumlah transaksi yang telah memenuhi kriteria status selesai.
6. **Total denda tercatat**, yaitu jumlah pencatatan denda yang tersimpan pada sistem.

Dasbor juga menggunakan **Doughnut Chart** untuk menampilkan jumlah transaksi berdasarkan status. Selain itu, tersedia filter periode berdasarkan tanggal mulai dan tanggal selesai agar admin dapat melihat informasi sesuai rentang waktu yang dipilih.

## B.2. Kebutuhan Pengolahan Data

Pengolahan data dasbor dan laporan menggunakan beberapa tabel yang saling berhubungan, yaitu:

- `t_sewa` untuk data transaksi penyewaan.
- `t_pilih` untuk detail kendaraan dalam transaksi.
- `t_mobil` untuk data kendaraan.
- `t_penyewa` untuk identitas penyewa.
- `t_bayar` untuk data pembayaran.
- `t_kembali` untuk data pengembalian.
- `t_denda` untuk data denda keterlambatan.

Dasar periode pengolahan data disesuaikan dengan jenis informasi:

| Informasi | Dasar tanggal |
|---|---|
| Transaksi dan kendaraan | `t_sewa.tgl_mulai` |
| Transaksi selesai dan denda | `t_kembali.tgl_wkt_blk` |
| Pembayaran | `t_bayar.tgl_wkt_byr` |

Pengolahan data menggunakan `JOIN`, prepared statement, dan fungsi agregasi SQL, seperti:

- `COUNT()` untuk menghitung jumlah data.
- `SUM()` untuk menjumlahkan nilai numerik.
- `COALESCE()` untuk memberikan nilai pengganti apabila hasil pengolahan bernilai `NULL`.
- `GROUP BY` untuk mengelompokkan data berdasarkan kategori tertentu.

Penggabungan tabel harus memperhatikan relasi satu-ke-banyak agar tidak terjadi penggandaan data maupun kesalahan hasil perhitungan. Untuk menghindarinya, agregasi dapat dilakukan secara terpisah menggunakan subquery sesuai kebutuhan.

## B.3. Kebutuhan Laporan

Laporan transaksi digunakan untuk menampilkan rincian data penyewaan kendaraan berdasarkan periode yang dipilih admin.

Informasi yang disajikan dalam laporan meliputi:

1. Kode dan tanggal transaksi.
2. Identitas penyewa.
3. Kendaraan yang disewa.
4. Status transaksi.
5. Informasi pembayaran.
6. Informasi denda apabila tersedia.

Penyaringan laporan menggunakan periode transaksi berdasarkan `t_sewa.tgl_mulai`.

Hasil rincian dan rekapitulasi harus konsisten dengan data sumber pada basis data. Apabila tidak terdapat transaksi pada periode yang dipilih, sistem perlu menampilkan informasi bahwa data tidak tersedia.

## B.4. Pembagian Tanggung Jawab MVC

Pengembangan dasbor analitik dan laporan transaksi tetap menggunakan pola MVC buatan sendiri yang telah diterapkan pada pertemuan sebelumnya.

Pembagian tanggung jawab setiap komponen adalah sebagai berikut:

**1. Model**

Model bertanggung jawab mengambil dan mengolah data dari basis data. Pengolahan meliputi data transaksi, penyewa, kendaraan, pembayaran, pengembalian, denda, indikator dasbor, grafik, dan rincian laporan.

**2. Controller**

Controller bertanggung jawab menangani permintaan pengguna, memeriksa hak akses admin, memvalidasi parameter periode, memanggil method Model, serta meneruskan hasil pengolahan data kepada View.

**3. View**

View bertanggung jawab menampilkan formulir filter periode, kartu indikator, grafik Doughnut Chart, dan tabel laporan transaksi. View menerima data dari Controller dan tidak mengambil data secara langsung dari basis data.

## B.5. Catatan Analisis

Berdasarkan analisis kebutuhan P14, beberapa hal yang perlu diperhatikan dalam proses implementasi adalah:

1. Seluruh fitur yang telah dikembangkan pada P1 sampai P13 harus tetap dipertahankan.
2. Pengolahan data harus menggunakan tabel dan relasi yang sesuai dengan struktur basis data aplikasi.
3. Penghitungan jumlah pembayaran harus dibedakan dari penghitungan nominal pembayaran.
4. Pembayaran yang dihitung sebagai pembayaran terverifikasi harus memiliki status `valid`.
5. Penggunaan periode harus mengikuti dasar tanggal sesuai jenis informasi yang ditampilkan.
6. Penggunaan JOIN dan agregasi harus mencegah penggandaan hasil perhitungan.
7. Query yang menerima parameter periode harus menggunakan prepared statement.
8. Grafik transaksi menggunakan Doughnut Chart dengan pustaka Chart.js yang tersedia pada AdminLTE 2.4.18.

**Temuan atau keputusan khusus:**
- [Isi berdasarkan hasil pemeriksaan aplikasi dan basis data.]

**Hal yang perlu diperhatikan saat implementasi:**
- [Isi apabila ditemukan kendala atau penyesuaian struktur basis data.]

**Status Analisis:** [Selesai / Perlu Perbaikan]

 ## C. Implementasi Model Dasbor Analitik dan Laporan Transaksi
### C.1. Implementasi Model Dasbor
Model Dasbor diimplementasikan pada `application/models/Dasbor_model.php` menggunakan PHP dan MySQLi
prepared statement.
Model ini menyediakan method untuk:
- `getRingkasan()` mengambil enam indikator dasbor berdasarkan periode dan kriteria pada kueri.
- `getTransaksiPerStatus()` menghitung transaksi berdasarkan status penyewaan.
- `getTransaksiPerPeriode()` mengelompokkan transaksi berdasarkan bulan tanggal mulai sewa.
- `getPembayaranPerPeriode()` mengelompokkan pembayaran valid berdasarkan bulan waktu pembayaran.
- `getLaporanTransaksi()` mengambil laporan transaksi beserta jumlah kendaraan, total pembayaran
valid, dan total denda.
Method `ambilSatuBaris()` dan `ambilSemuaBaris()` digunakan untuk menjalankan prepared statement dan
mengembalikan hasil kueri dalam bentuk array.

### D.1. Pengembangan Controller Admin
Controller Dasbor dikembangkan pada `application/controllers/Admin.php` dengan mengintegrasikan
`Dasbor_model.php`.
Pengembangan meliputi:
- Penerapan autentikasi admin melalui `require_admin_login()`.
- Penentuan periode bawaan dari awal bulan sampai tanggal hari ini.
- Pengambilan parameter `tanggal_mulai` dan `tanggal_selesai`.
- Validasi format dan validitas tanggal serta urutan periode.
- Pemanggilan method Model untuk mengambil ringkasan indikator, transaksi berdasarkan status dan
periode, serta pembayaran berdasarkan periode.
- Pengiriman data dan pesan kesalahan ke View `admin/index`.
- Pembatasan metode permintaan menggunakan method `wajibMetode()`.
Validasi tanggal dilakukan melalui method `validasiTanggal()` dengan format `YYYY-MM-DD` dan zona
waktu `Asia/Jakarta`.


### D.1. Pengembangan Controller Admin
Controller Dasbor dikembangkan pada `application/controllers/Admin.php` dengan mengintegrasikan
`Dasbor_model.php`.
Pengembangan meliputi:
- Penerapan autentikasi admin melalui `require_admin_login()`.
- Penentuan periode bawaan dari awal bulan sampai tanggal hari ini.
- Pengambilan parameter `tanggal_mulai` dan `tanggal_selesai`.
- Validasi format dan validitas tanggal serta urutan periode.
- Pemanggilan method Model untuk mengambil ringkasan indikator, transaksi berdasarkan status dan
periode, serta pembayaran berdasarkan periode.
- Pengiriman data dan pesan kesalahan ke View `admin/index`.
- Pembatasan metode permintaan menggunakan method `wajibMetode()`.
Validasi tanggal dilakukan melalui method `validasiTanggal()` dengan format `YYYY-MM-DD` dan zona
waktu `Asia/Jakarta`.

### E.1. Penambahan Route Laporan Transaksi
Route laporan transaksi ditambahkan pada `application/config/routes.php` dengan pemetaan:
- URL: `admin/laporan/sewa`
- Controller: `Laporan_controller`
- Method: `sewa()`
Route tersebut digunakan untuk mengakses halaman laporan transaksi melalui Controller Laporan. Route
yang telah tersedia dari P1–P13 tetap dipertahankan.


### E.2. Penambahan Menu Laporan Transaksi
Navigasi admin dikembangkan pada `application/views/templates/sidebar.php`.
Perubahan meliputi:
- Mengubah label Dashboard menjadi Dasbor Analitik.
- Menambahkan menu Laporan dengan submenu Laporan Sewa.
- Menghubungkan submenu dengan route `admin/laporan/sewa`.
- Menampilkan penanda aktif pada menu sesuai route yang sedang dibuka.
- Mempertahankan menu administrasi yang telah tersedia pada P1–P13.
Navigasi menggunakan struktur menu AdminLTE 2.4.18 dan URL yang dibentuk melalui `site_url()`.

# E.3. Pemeriksaan Route dan Navigasi

Tahap E.3 dilakukan untuk memastikan route dan navigasi halaman Dasbor Analitik serta Laporan Transaksi dapat berjalan dengan baik pada aplikasi Sistem Informasi Penyewaan Kendaraan.

## 1. Pemeriksaan Route Dasbor Analitik

- Membuka halaman Dasbor Analitik melalui URL:

  `http://localhost/dpwl-nim/admin`

- Memastikan route diarahkan ke Controller `Admin`.
- Memastikan method dasbor dapat dijalankan dan menampilkan halaman `admin/index`.
- Memastikan halaman hanya dapat diakses oleh admin yang sudah login.

## 2. Pemeriksaan Route Laporan Transaksi

- Membuka halaman Laporan Sewa melalui URL:

  `http://localhost/dpwl-nim/admin/laporan/sewa`

- Memastikan route diarahkan ke `Laporan_controller`.
- Memastikan method `sewa()` dapat dipanggil.
- Memastikan Controller memproses data laporan dan memanggil View `admin/laporan_sewa`.
- Memastikan halaman hanya dapat diakses oleh admin yang sudah login.

## 3. Pemeriksaan Navigasi Sidebar

Memeriksa menu navigasi pada file `application/views/templates/sidebar.php`, meliputi:

- Menu **Dasbor Analitik** mengarah ke route `admin`.
- Menu **Laporan** memiliki submenu **Laporan Sewa**.
- Submenu **Laporan Sewa** mengarah ke route `admin/laporan/sewa`.
- Menu navigasi tetap menggunakan struktur AdminLTE 2.4.18.
- Menu dan route dari praktikum P1 sampai P13 tetap dipertahankan.

## 4. Hasil Pengujian

| No. | Komponen yang Diuji | Hasil |
|---|---|---|
| 1 | Route Dasbor Analitik | [Berhasil / Gagal] |
| 2 | Route Laporan Sewa | [Berhasil / Gagal] |
| 3 | Navigasi Dasbor Analitik | [Berhasil / Gagal] |
| 4 | Navigasi Laporan Sewa | [Berhasil / Gagal] |
| 5 | Autentikasi Admin | [Berhasil / Gagal] |
| 6 | Route dan menu P1–P13 | [Berhasil / Gagal] |

## 5. Catatan Pengujian

[Isi dengan kendala yang ditemukan selama pengujian dan cara memperbaikinya. Jika tidak ada kendala, tuliskan bahwa seluruh pemeriksaan berjalan sesuai harapan.]

## 6. Kesimpulan

Pemeriksaan route dan navigasi dilakukan untuk memastikan halaman Dasbor Analitik dan Laporan Transaksi terhubung dengan Controller yang sesuai. Navigasi sidebar juga diperiksa agar pengguna admin dapat mengakses kedua halaman tersebut dengan mudah tanpa mengganggu fitur praktikum sebelumnya.

**Status Implementasi:** [Selesai / Perlu Perbaikan]

## 7. Penyimpanan dan Pengumpulan

Setelah pengerjaan selesai:

1. Simpan perubahan pada file yang dikerjakan.
2. Simpan README E.3.
3. Salin seluruh folder workspace `dpwl-nim/` ke repository `dpwl-nim-nama/pertemuan-14/`.
4. Pastikan file README dan perubahan route serta navigasi sudah masuk ke repository.
5. Jalankan perintah Git berikut:

 # F. Implementasi View Dasbor Analitik dan Laporan Sewa

## F.1. Memodifikasi View Dasbor Analitik

View Dasbor Analitik dimodifikasi pada file:

`application/views/admin/index.php`

View ini digunakan untuk menampilkan informasi ringkasan penyewaan kendaraan berdasarkan periode yang dipilih oleh admin.

### Hasil Implementasi

Dasbor Analitik menampilkan enam indikator utama, yaitu:

1. **Total Transaksi Penyewaan**  
   Menampilkan jumlah seluruh transaksi penyewaan kendaraan sesuai periode yang dipilih.

2. **Total Kendaraan yang Disewa**  
   Menampilkan jumlah kendaraan yang disewa berdasarkan transaksi pada periode tersebut.

3. **Total Pembayaran Terverifikasi**  
   Menampilkan jumlah pembayaran yang telah diverifikasi dengan status `valid`.

4. **Total Nominal Pembayaran Terverifikasi**  
   Menampilkan akumulasi nominal pembayaran yang telah dinyatakan valid.

5. **Total Transaksi Selesai**  
   Menampilkan jumlah transaksi penyewaan yang telah selesai.

6. **Total Denda Tercatat**  
   Menampilkan total denda keterlambatan yang tercatat pada sistem.

Selain enam indikator, halaman Dasbor Analitik juga menampilkan grafik Doughnut untuk memperlihatkan jumlah transaksi berdasarkan status penyewaan.

### Filter Periode

Filter periode menggunakan tanggal mulai dan tanggal selesai. Ketika admin memilih periode tertentu, Controller mengambil data sesuai tanggal yang dimasukkan dan menampilkan hasilnya pada halaman dasbor.

### Catatan Temuan dan Perbaikan

- Data indikator ditampilkan berdasarkan hasil pengolahan dari `Dasbor_model.php`.
- Grafik menggunakan Chart.js untuk menampilkan jumlah transaksi berdasarkan status.
- Filter periode digunakan agar admin dapat melihat data sesuai rentang tanggal.
- Tampilan menggunakan template AdminLTE 2.4.18.

**Status Implementasi:** Selesai apabila seluruh indikator, grafik, dan filter periode sudah tampil dan berfungsi.

---

## F.2. Pengembangan View Laporan Transaksi

View Laporan Transaksi dibuat pada file:

`application/views/admin/laporan_sewa.php`

Halaman ini digunakan oleh admin untuk melihat laporan transaksi penyewaan kendaraan berdasarkan periode tertentu.

### Hasil Implementasi

View Laporan Sewa memiliki beberapa komponen berikut:

1. **Filter Periode Laporan**  
   Digunakan untuk memilih tanggal mulai dan tanggal selesai laporan.

2. **Informasi Periode Laporan**  
   Menampilkan rentang tanggal yang sedang digunakan untuk melihat laporan.

3. **Rekapitulasi Total Pembayaran Valid**  
   Menampilkan jumlah keseluruhan pembayaran yang telah diverifikasi dengan status valid.

4. **Rekapitulasi Total Denda**  
   Menampilkan akumulasi denda keterlambatan dari transaksi penyewaan.

5. **Tabel Rincian Transaksi**  
   Menampilkan informasi transaksi penyewaan kendaraan.

### Informasi pada Tabel Laporan

Tabel laporan menampilkan kolom berikut:

- Kode sewa.
- Identitas penyewa.
- Tanggal mulai dan tanggal selesai sewa.
- Waktu pengambilan kendaraan.
- Jumlah kendaraan yang disewa.
- Status transaksi.
- Total pembayaran valid.
- Total denda per transaksi.

### Keamanan dan Penanganan Data

Fungsi `htmlspecialchars()` digunakan untuk mengamankan data teks yang ditampilkan pada halaman.

Apabila periode yang dipilih tidak memiliki transaksi, halaman menampilkan informasi bahwa transaksi sewa tidak ditemukan. Apabila Controller mengirimkan pesan kesalahan, pesan tersebut ditampilkan kepada admin.

### Catatan Temuan dan Perbaikan

- Data laporan diterima dari `Laporan_controller`.
- Pengambilan data dilakukan melalui method `getLaporanTransaksi()` pada `Dasbor_model.php`.
- Filter periode digunakan untuk menyaring laporan berdasarkan tanggal.
- Rekapitulasi pembayaran valid dan denda ditampilkan berdasarkan data laporan.
- Tampilan laporan menggunakan template AdminLTE 2.4.18.

**Status Implementasi:** Selesai apabila tabel laporan, filter periode, dan rekapitulasi sudah tampil sesuai data aplikasi.

---

## F.3. Pengujian View Dasbor dan Laporan Sewa

Pengujian dilakukan untuk memastikan View dapat menerima dan menampilkan data dari Controller, filter periode bekerja, serta komponen antarmuka dapat digunakan tanpa mengganggu fitur sebelumnya.

### A. Hasil Pengujian

| No. | Skenario Pengujian | Jawaban / Hasil yang Diharapkan | Status |
|---|---|---|---|
| 1 | Menampilkan dasbor analitik | Halaman dasbor berhasil ditampilkan dengan enam indikator utama. | Berhasil jika sesuai |
| 2 | Filter periode dasbor | Indikator dan grafik berubah mengikuti periode yang dipilih. | Berhasil jika sesuai |
| 3 | Menampilkan grafik transaksi berdasarkan status | Grafik Doughnut dan keterangan jumlah transaksi setiap status tampil. | Berhasil jika sesuai |
| 4 | Menampilkan halaman Laporan Sewa | Halaman laporan berhasil dibuka melalui menu Laporan. | Berhasil jika sesuai |
| 5 | Filter periode laporan | Data laporan mengikuti tanggal mulai dan tanggal selesai yang dipilih. | Berhasil jika sesuai |
| 6 | Menampilkan ringkasan pembayaran dan denda | Total pembayaran valid dan total denda ditampilkan sesuai data laporan. | Berhasil jika sesuai |
| 7 | Menampilkan tabel laporan transaksi | Kolom transaksi, penyewa, periode sewa, kendaraan, status, pembayaran, dan denda tampil. | Berhasil jika sesuai |
| 8 | Pengujian regresi menu dan fitur P1–P13 | Menu dan fitur dari praktikum sebelumnya tetap dapat diakses. | Berhasil jika sesuai |

### B. Jawaban Skenario Pengujian

**1. Apakah halaman Dasbor Analitik dapat ditampilkan?**

Jawaban: Ya. Halaman Dasbor Analitik menampilkan enam indikator utama penyewaan kendaraan dan grafik Doughnut berdasarkan status transaksi.

**2. Apakah filter periode pada dasbor berfungsi?**

Jawaban: Ya, apabila tanggal mulai dan tanggal selesai dipilih dengan benar, data indikator dan grafik akan menyesuaikan periode tersebut.

**3. Apakah grafik transaksi berdasarkan status dapat ditampilkan?**

Jawaban: Ya. Grafik Doughnut menampilkan jumlah transaksi berdasarkan status penyewaan menggunakan data yang dikirimkan oleh Controller.

**4. Apakah halaman Laporan Sewa dapat dibuka?**

Jawaban: Ya. Halaman Laporan Sewa dapat diakses melalui menu Laporan pada sidebar admin.

**5. Apakah filter periode laporan berfungsi?**

Jawaban: Ya. Filter periode digunakan untuk menampilkan transaksi sesuai tanggal mulai dan tanggal selesai yang dipilih.

**6. Apakah ringkasan pembayaran dan denda dapat ditampilkan?**

Jawaban: Ya. Halaman laporan menampilkan total pembayaran valid dan total denda berdasarkan transaksi yang masuk dalam periode laporan.

**7. Apakah tabel laporan transaksi dapat ditampilkan?**

Jawaban: Ya. Tabel menampilkan kode sewa, identitas penyewa, periode sewa, waktu pengambilan, jumlah kendaraan, status transaksi, pembayaran valid, dan total denda.

**8. Apakah fitur P1–P13 tetap berjalan?**

Jawaban: Ya, apabila seluruh route, menu, dan fitur sebelumnya tetap dapat digunakan setelah integrasi P14.

### C. Catatan Pengujian

- **Tanggal pengujian:** 23 Desember 2026.
- **Data uji:** Data transaksi penyewaan, pembayaran, kendaraan, pengembalian, dan denda yang tersedia pada basis data aplikasi.
- **Temuan:** Perlu diperiksa kesesuaian data indikator, grafik, filter periode, dan tabel laporan dengan data pada basis data.
- **Perbaikan:** Memastikan data yang dikirim Controller sesuai dengan format yang dibutuhkan View serta memperbaiki tampilan apabila ditemukan kesalahan.

### D. Kesimpulan

Berdasarkan skenario pengujian, implementasi View P14 bertujuan memastikan halaman Dasbor Analitik dan Laporan Sewa dapat menampilkan informasi penyewaan kendaraan secara terstruktur. Admin dapat melihat ringkasan transaksi, grafik berdasarkan status, pembayaran valid, dan denda melalui filter periode.

Pengujian regresi juga dilakukan untuk memastikan fitur praktikum P1–P13 tetap dapat digunakan setelah penambahan fitur P14.

**Status Pengujian:** Sesuai apabila seluruh skenario telah diuji dan hasil aktualnya memenuhi hasil yang diharapkan.

---

## E. Penyimpanan dan Pengumpulan

Setelah implementasi dan pengujian selesai:

1. Simpan perubahan pada workspace `dpwl-nim/`.
2. Salin seluruh isi workspace ke repository `dpwl-nim-nama/pertemuan-14/`.
3. Pastikan file berikut tersedia:
   - `application/views/admin/index.php`
   - `application/views/admin/laporan_sewa.php`
   - `README.md`
4. Jalankan perintah Git berikut:

 
 # P15 - Laporan Lanjutan, Pencetakan, dan Penguatan Arsitektur MVC

## G. Penguatan Arsitektur MVC

### G.1. Meninjau Alur dan Pemisahan Tanggung Jawab MVC

Pada tahap ini dilakukan peninjauan terhadap alur pemrosesan permintaan pada fitur Laporan Sewa, mulai dari pengguna mengakses URL hingga aplikasi menghasilkan tampilan laporan atau keluaran cetak.

#### Alur Pemrosesan Aplikasi

Alur pemrosesan fitur Laporan Sewa pada aplikasi Sistem Informasi Penyewaan Kendaraan adalah sebagai berikut:

1. **Pengguna mengakses URL**

   Admin membuka halaman laporan sewa melalui browser dengan alamat:

   `http://localhost/dpwl-2522500041/admin/laporan/sewa`

2. **Front Controller (`index.php`)**

   File `index.php` menerima permintaan dari browser sebagai pintu masuk utama aplikasi.

3. **Router (`routes.php`)**

   Router membaca alamat URL dan menentukan Controller serta method yang harus dijalankan berdasarkan konfigurasi route.

4. **Controller (`Laporan_controller.php`)**

   Controller memeriksa hak akses admin, membaca parameter tanggal, melakukan validasi, memanggil Model, dan menentukan View yang akan ditampilkan.

5. **Model (`Dasbor_model.php`)**

   Model mengelola proses pengambilan data laporan dari basis data MySQL menggunakan kueri SQL.

6. **Basis Data MySQL**

   Basis data menyediakan data transaksi penyewaan, pembayaran valid, denda, dan informasi terkait lainnya.

7. **View**

   Data yang telah diproses ditampilkan melalui:
   - `application/views/admin/laporan_sewa.php`
   - `application/views/admin/laporan_sewa_cetak.php`

   View pertama menampilkan laporan pada halaman admin, sedangkan View kedua menampilkan laporan dalam format siap cetak.

#### Pemisahan Tanggung Jawab

| Komponen | Tanggung Jawab |
|---|---|
| Front Controller | Menerima seluruh permintaan aplikasi melalui `index.php`. |
| Router | Menentukan Controller dan method berdasarkan URL. |
| Controller | Mengatur hak akses, parameter, validasi, alur proses, dan pemilihan View. |
| Model | Mengelola kueri serta pengambilan data dari basis data. |
| Basis Data | Menyimpan data penyewaan, pembayaran, dan denda. |
| View | Menampilkan data laporan dan keluaran siap cetak kepada pengguna. |

#### Hasil Peninjauan

Berdasarkan implementasi fitur P15, pemisahan tanggung jawab MVC diterapkan dengan membedakan proses penerimaan permintaan, pengolahan data, pengendalian proses, dan penyajian informasi.

Dengan pemisahan tersebut, kode program menjadi lebih terstruktur dan lebih mudah dipelihara.

### G.2. Memetakan MVC Buatan Sendiri dengan Framework Web

Pada tahap ini dilakukan pemetaan konsep MVC buatan sendiri (Homemade MVC) yang digunakan dalam aplikasi Sistem Informasi Penyewaan Kendaraan dengan framework web CodeIgniter 3.

#### Perbandingan Struktur MVC

| Komponen | Homemade MVC DPWL | CodeIgniter 3 |
|---|---|---|
| Front Controller | `index.php` | `index.php` |
| Routing | `system/core/Router.php` dan `application/config/routes.php` | `system/core/Router.php` dan `application/config/routes.php` |
| Controller | `application/controllers/` | `application/controllers/` |
| Model | `application/models/` | `application/models/` |
| View | `application/views/` | `application/views/` |
| Konfigurasi | `application/config/` | `application/config/` |

#### Penjelasan Perbandingan

1. **Front Controller**

   Kedua pendekatan menggunakan `index.php` sebagai pintu masuk utama permintaan aplikasi.

2. **Routing**

   Routing bertugas menentukan tujuan pemrosesan berdasarkan URL yang diakses pengguna. Pada aplikasi Homemade MVC, proses ini menggunakan Router dan konfigurasi route sendiri.

3. **Controller**

   Controller mengatur alur pemrosesan permintaan, memanggil Model, serta menentukan View yang akan ditampilkan.

4. **Model**

   Model bertanggung jawab terhadap pengolahan dan pengambilan data dari basis data.

5. **View**

   View bertanggung jawab menyajikan informasi kepada pengguna dalam bentuk halaman aplikasi.

6. **Konfigurasi**

   Direktori konfigurasi digunakan untuk menyimpan pengaturan aplikasi, termasuk konfigurasi route.

#### Hasil Pemetaan

Homemade MVC yang dikembangkan pada praktikum DPWL memiliki konsep dasar yang serupa dengan CodeIgniter 3, yaitu memisahkan tanggung jawab antara Controller, Model, dan View.

Namun, struktur internal, mekanisme routing, serta implementasi setiap komponennya dapat berbeda.

Pada tahap ini tidak dilakukan instalasi, implementasi, ataupun migrasi aplikasi ke CodeIgniter 3. Perbandingan dilakukan untuk memahami konsep dan struktur arsitektur MVC.

### G.3. Mendokumentasikan Penguatan MVC

Berdasarkan hasil peninjauan G.1 dan G.2, dapat disimpulkan bahwa aplikasi Sistem Informasi Penyewaan Kendaraan telah menerapkan konsep arsitektur MVC melalui pembagian tugas antara Front Controller, Router, Controller, Model, dan View.

Fitur Laporan Sewa P15 menjadi contoh penerapan konsep tersebut karena proses pengendalian permintaan, pengambilan data, dan penyajian laporan dilakukan pada komponen yang berbeda.

Pemahaman terhadap konsep Homemade MVC dan CodeIgniter 3 juga memberikan dasar untuk mempelajari framework web pada pertemuan atau mata kuliah berikutnya.

#### Kesimpulan

1. Memahami alur pemrosesan permintaan dari browser hingga View ditampilkan.
2. Memahami tanggung jawab setiap komponen dalam arsitektur MVC.
3. Memahami pemisahan proses pengolahan data dan penyajian informasi.
4. Mengetahui kesamaan konsep Homemade MVC dengan CodeIgniter 3.
5. Memahami bahwa framework memiliki struktur internal dan mekanisme implementasi yang dapat berbeda.

Dengan selesainya tahap G1, G2, dan G3, dokumentasi penguatan arsitektur MVC pada Praktikum P15 telah disusun sebagai persiapan mempelajari framework web.

 

 