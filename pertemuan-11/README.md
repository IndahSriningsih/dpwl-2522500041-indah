# pertemuan-11
# P11 – Pemenuhan atau Penyerahan Objek Transaksi dengan MVC

## A. Dokumentasi Persiapan Baseline P10

### A.1. Menyiapkan Workspace dan Artefak P10

Artefak P10 telah disiapkan dan digunakan sebagai dasar pengembangan P11 pada workspace `dpwl-nim`. Pengembangan dilakukan secara kumulatif dengan mempertahankan struktur aplikasi serta fitur yang telah dikembangkan pada pertemuan sebelumnya.

Workspace `dpwl-nim` digunakan sebagai tempat pengembangan utama aplikasi, sedangkan hasil pekerjaan P11 disimpan pada folder `pertemuan-11` sebagai arsip dan dokumentasi pekerjaan.

Aplikasi dijalankan menggunakan Laragon dengan layanan Apache dan MySQL. Workspace dibuka menggunakan Visual Studio Code, serta konfigurasi aplikasi diperiksa agar sesuai dengan folder workspace yang digunakan.

### A.2. Memeriksa Struktur Aplikasi dan Basis Data

Struktur aplikasi homemade MVC dan basis data MySQL telah diperiksa. Struktur direktori aplikasi terdiri dari `application/controllers`, `application/models`, `application/views`, `application/config`, dan `application/helpers`.

Basis data aplikasi menggunakan tabel yang berkaitan dengan transaksi penyewaan kendaraan, yaitu:

- `t_sewa` sebagai tabel utama transaksi penyewaan.
- `t_pilih` sebagai tabel detail kendaraan yang dipilih dalam transaksi.
- `t_mobil` sebagai tabel data kendaraan.
- `t_bayar` sebagai tabel data pembayaran.
- `t_penyewa` sebagai tabel data penyewa.

Pemeriksaan juga dilakukan terhadap kolom yang dibutuhkan untuk proses serah terima kendaraan, terutama `t_sewa.status_sewa`, `t_sewa.wkt_ambil`, `t_penyewa.ft_ktp`, dan `t_penyewa.ft_sim_a`.

Struktur aplikasi dan basis data tersebut akan digunakan sebagai dasar pengembangan fitur serah terima kendaraan pada P11 tanpa membuat aplikasi baru.

### A.3. Memeriksa Fitur Transaksi dan Pembayaran P10

Pemeriksaan fitur transaksi dan pembayaran P10 dilakukan sebagai langkah awal sebelum pengembangan fitur serah terima kendaraan pada P11. Pemeriksaan dilakukan terhadap fitur login admin dan penyewa, pemilihan kendaraan, pengelolaan keranjang, checkout transaksi, upload bukti pembayaran DP, verifikasi pembayaran, pelunasan, serta informasi transaksi dan riwayat pembayaran.

Hasil pemeriksaan fitur P10:

- Login admin dan penyewa diperiksa.
- Pemilihan kendaraan dan keranjang transaksi diperiksa.
- Proses checkout dan pengajuan transaksi diperiksa.
- Upload bukti pembayaran DP diperiksa.
- Verifikasi pembayaran DP oleh admin diperiksa.
- Perubahan status transaksi setelah verifikasi diperiksa.
- Proses pelunasan diperiksa.
- Informasi transaksi, dokumen transaksi, kendaraan, dan riwayat pembayaran diperiksa.

Pemeriksaan ini dilakukan untuk memastikan fitur P10 tetap dapat digunakan sebagai dasar pengembangan P11. Apabila ditemukan kendala, perbaikan dilakukan terlebih dahulu sebelum implementasi fitur serah terima kendaraan dilanjutkan.

### A.4. Menyiapkan Dokumentasi dan Git

Dokumentasi pengembangan P11 disiapkan pada folder `pertemuan-11` dalam berkas `README.md`. Dokumentasi mencatat tahapan persiapan, pemeriksaan aplikasi, analisis persyaratan, implementasi, pengujian, serta pengelolaan versi pekerjaan menggunakan Git.

Hasil pengembangan pada workspace utama akan disalin ke folder `pertemuan-11` sebagai arsip pekerjaan. Setiap tahapan pengembangan akan didokumentasikan, diuji, dan disimpan ke repositori GitHub secara bertahap.

## B. Analisis Konsep dan Persyaratan Serah Terima Kendaraan

### B.1. Memahami Alur Pemenuhan atau Penyerahan dalam Siklus Transaksi

Proses serah terima kendaraan merupakan kelanjutan dari proses checkout dan verifikasi pembayaran DP pada P9, serta pelunasan pada P10. Transaksi yang telah disetujui dapat dilanjutkan ke tahap penyerahan apabila persyaratan yang ditentukan telah terpenuhi.

Alur penyerahan kendaraan pada P11 meliputi:

1. Penyewa datang untuk mengambil kendaraan berdasarkan transaksi yang telah disetujui.
2. Admin memeriksa identitas penyewa dan dokumen persyaratan.
3. Admin memastikan pembayaran DP telah diverifikasi valid.
4. Admin menyampaikan perjanjian sewa dan memastikan penyewa memahami ketentuannya.
5. Admin menyerahkan seluruh kendaraan dalam satu transaksi beserta kunci dan dokumen pendukung.
6. Admin mencatat waktu aktual penyerahan melalui aplikasi.
7. Sistem mengubah status transaksi menjadi aktif.

Seluruh kendaraan dalam satu transaksi diserahkan secara bersamaan dan menjadi tanggung jawab penyewa yang tercatat pada transaksi tersebut.

Proses pengembalian kendaraan, pencatatan kondisi kendaraan setelah dikembalikan, dan perubahan status transaksi menjadi selesai merupakan materi P12.

### B.2. Mengidentifikasi Persyaratan Transaksi yang Dapat Diserahterimakan

Tidak semua transaksi dapat langsung diproses ke tahap penyerahan. Sistem harus memastikan transaksi memenuhi persyaratan sebelum admin melakukan konfirmasi.

Persyaratan transaksi yang dapat diserahterimakan meliputi:

1. Transaksi memiliki status disetujui.
2. Transaksi memiliki pembayaran DP dengan status valid.
3. Data penyewa tersedia.
4. Dokumen KTP dan SIM A penyewa tersedia.
5. Transaksi memiliki sekurang-kurangnya satu kendaraan yang tercatat.
6. Transaksi belum pernah diproses pada tahap serah terima.

Apabila salah satu persyaratan belum terpenuhi, proses serah terima tidak boleh dilanjutkan. Admin dapat melengkapi dokumen KTP dan SIM A melalui formulir yang disediakan sebelum melakukan konfirmasi penyerahan.

### B.3. Mengidentifikasi Persyaratan Pembayaran dan Dokumen Penyewa

Pembayaran dan dokumen penyewa merupakan persyaratan penting dalam proses penyerahan kendaraan. Pada P11, pembayaran DP harus sudah diverifikasi oleh admin dengan status valid. Proses serah terima tidak membuat pembayaran baru dan tidak mengubah riwayat pembayaran yang telah dicatat pada P9 dan P10.

Dokumen penyewa yang wajib tersedia adalah:

1. Kartu Tanda Penduduk (KTP).
2. Surat Izin Mengemudi (SIM A).

Kedua dokumen tersebut disimpan melalui kolom `ft_ktp` dan `ft_sim_a` pada tabel `t_penyewa`. Apabila dokumen belum tersedia, admin wajib mengunggah dokumen sebelum melakukan konfirmasi serah terima.

Berkas yang diunggah harus berupa JPEG, PNG, atau WEBP dengan ukuran maksimal 5 MB. Ketentuan tersebut diterapkan agar dokumen dapat disimpan dan dikelola sesuai validasi unggah berkas pada aplikasi.

### B.4. Memahami Relasi Data Transaksi, Pembayaran, Pengguna, dan Objek

Proses serah terima membutuhkan data dari beberapa tabel yang saling berhubungan. Setiap tabel memiliki tanggung jawab dalam menyediakan informasi yang diperlukan.

Tabel yang digunakan meliputi:

1. `t_sewa` menyimpan data utama transaksi, periode sewa, waktu pengambilan, status transaksi, dan identitas penyewa.
2. `t_bayar` menyimpan informasi pembayaran DP, termasuk jenis pembayaran, nominal, status verifikasi, dan waktu verifikasi.
3. `t_penyewa` menyimpan identitas penyewa serta nama berkas KTP dan SIM A.
4. `t_pilih` menyimpan detail kendaraan yang dipilih dalam suatu transaksi.
5. `t_mobil` menyimpan informasi kendaraan, termasuk nomor polisi, nama kendaraan, dan status unit.

Relasi data tersebut digunakan untuk menampilkan informasi transaksi secara terintegrasi. Tabel `t_sewa` menjadi data utama transaksi, sedangkan tabel lainnya menyediakan informasi pembayaran, penyewa, dan kendaraan yang terkait.

Pengambilan data dilakukan menggunakan MySQLi dan prepared statement. Dengan demikian, Model dapat memperoleh data dari beberapa tabel tanpa mencampurkan logika pengelolaan data dengan tampilan antarmuka.

### B.5. Mengidentifikasi Perubahan Status dan Pencatatan Waktu Penyerahan

Setelah seluruh persyaratan terpenuhi dan kendaraan benar-benar diserahkan, sistem harus mencatat waktu aktual penyerahan dan memperbarui status transaksi.

Ketentuan perubahan data pada P11 meliputi:

1. Kolom `t_sewa.wkt_ambil` diperbarui menggunakan waktu aktual ketika kendaraan diserahkan.
2. Kolom `t_sewa.status_sewa` diubah menjadi `aktif`.
3. Status kendaraan pada tabel `t_mobil` tetap `disewa`, karena perubahan status tersebut telah dilakukan pada tahap verifikasi pembayaran P9.
4. Data pembayaran tidak ditambahkan atau diubah pada proses serah terima.
5. Satu transaksi hanya dapat diproses satu kali pada tahap serah terima.

Pencatatan waktu aktual menggantikan waktu rencana pengambilan yang sebelumnya tersimpan pada `wkt_ambil`. Tanggal pengambilan tetap menggunakan `tgl_mulai`.

Pembaruan data transaksi harus dilakukan secara konsisten. Apabila proses gagal, perubahan data tidak boleh tersimpan sebagian.

### B.6. Menganalisis Kebutuhan Implementasi Model, View, dan Controller

Berdasarkan alur dan persyaratan yang telah diidentifikasi, implementasi P11 dibagi ke dalam tiga komponen utama MVC.

**1. Model**

Model bertanggung jawab mengambil data transaksi, pembayaran, penyewa, dan kendaraan menggunakan MySQLi serta prepared statement. Model juga memeriksa persyaratan serah terima dan menyimpan perubahan waktu serta status transaksi secara konsisten.

**2. Controller**

Controller bertanggung jawab menangani permintaan daftar transaksi, detail transaksi, dan konfirmasi serah terima. Controller menerapkan validasi, sanitasi, pengendalian akses admin, pola Post-Redirect-Get (PRG), serta pencegahan pemrosesan ulang.

**3. View**

View bertanggung jawab menyajikan daftar transaksi yang memenuhi persyaratan, informasi detail transaksi, data penyewa, pembayaran DP, seluruh kendaraan, dan dokumen wajib. View juga menyediakan formulir untuk mengunggah dokumen serta melakukan konfirmasi serah terima.

Ketiga komponen tersebut harus bekerja secara terintegrasi dengan tetap mempertahankan pemisahan tanggung jawab MVC. Implementasi dimulai dari Model pada bagian C, dilanjutkan Controller pada bagian D, integrasi route dan menu pada bagian E, serta View pada bagian F.

### B.7. Dokumentasi dan Repositori Git

Analisis konsep dan persyaratan serah terima kendaraan pada P11 telah didokumentasikan pada berkas `pertemuan-11/README.md`. Dokumentasi ini mencakup alur penyerahan kendaraan, persyaratan transaksi, dokumen penyewa, relasi data, perubahan status dan pencatatan waktu penyerahan, serta analisis kebutuhan implementasi MVC.

Hasil analisis Tahap B menjadi dasar pengembangan Model, Controller, route, menu, dan View pada tahap selanjutnya. Dokumentasi dan hasil pekerjaan disimpan secara bertahap menggunakan Git agar perubahan pengembangan dapat tercatat dan dikelola dengan baik.


### C. Implementasi Model Serah Terima
DESAIN DAN PEMROGRAMAN WEB LANJUTAN - PERTEMUAN 11
Modul P11 – DPWL – 2026/2027 Gasal – v1.0 – by Yohanes Setiawan Japriadi | Halaman 14
Membuat `application/models/SerahTerima_model.php` untuk mengelola pengambilan daftar dan detail
transaksi serah terima serta pemrosesan penyerahan kendaraan. Model menggunakan MySQLi, prepared
statement, kueri lintas tabel, validasi persyaratan transaksi, dan transaksi basis data.
Proses serah terima memeriksa status transaksi, validitas pembayaran DP, kelengkapan dokumen KTP dan
SIM A, serta keberadaan kendaraan. Jika seluruh persyaratan terpenuhi, sistem mencatat waktu aktual
pengambilan dan mengubah status transaksi menjadi `aktif`. Status kendaraan tetap `disewa`.
Pengujian fungsional Model: dilanjutkan setelah integrasi Controller, route, dan View.


## D. Implementasi Controller Daftar Serah Terima
### D.1. Menangani Permintaan Daftar Transaksi Serah Terima
Method `index()` dibuat untuk menangani permintaan daftar transaksi yang siap diserahterimakan.
Controller mengambil data melalui `getDaftarSerahTerima()` pada Model dan meneruskannya kepada View.
Akses dibatasi untuk admin dengan metode HTTP GET.

### D.2. Menangani Permintaan Detail Transaksi Serah Terima
Method `detail()` dibuat untuk menangani permintaan detail transaksi berdasarkan kode sewa. Data
transaksi, penyewa, pembayaran, dan kendaraan diambil melalui `getDetailSerahTerima()` pada Model.

### D.3. Menangani Proses Konfirmasi Serah Terima Kendaraan
Method `proses()` dibuat untuk menangani konfirmasi serah terima menggunakan metode POST. Controller
memproses unggahan dokumen, mencatat waktu aktual pengambilan, memanggil Model, serta menangani
hasil proses dan pesan kepada admin.

### D.4. Memvalidasi Status Transaksi, Pembayaran, dan Persyaratan Serah Terima
Controller memanggil Model untuk memproses validasi status transaksi, pembayaran DP, dokumen KTP dan
SIM A, serta keberadaan kendaraan. Jika persyaratan tidak terpenuhi, proses dibatalkan dan pesan
kegagalan disampaikan kepada admin.

### D.5. Menerapkan Validasi, Sanitasi, dan Pengendalian Akses
DESAIN DAN PEMROGRAMAN WEB LANJUTAN - PERTEMUAN 11
Modul P11 – DPWL – 2026/2027 Gasal – v1.0 – by Yohanes Setiawan Japriadi | Halaman 23
Controller menerapkan pembatasan akses admin, pemeriksaan metode HTTP, serta validasi unggahan
dokumen KTP dan SIM A. Dokumen yang diterima berupa JPEG, PNG, atau WEBP dengan ukuran maksimal 5
MB.
Controller menyediakan method `hapusSatuFile()` untuk membatasi penghapusan berkas hanya pada
dokumen KTP dan SIM A yang dibuat oleh mekanisme unggah P11. Method `hapusFileBaru()` digunakan
untuk membersihkan dokumen baru apabila proses serah terima gagal, sedangkan `hapusFileLama()`
digunakan untuk menghapus dokumen lama setelah dokumen penggantinya berhasil disimpan.
Mekanisme ini membantu menjaga konsistensi berkas dokumen dan mencegah penghapusan berkas di luar
cakupan unggahan P11.

### D.7. Mencegah Pemrosesan Ulang Serah Terima
Model menerapkan penguncian transaksi dan pemeriksaan status sebelum memproses serah terima.
Transaksi yang sudah berubah menjadi aktif tidak dapat diproses kembali.


### D.8 Implementasi Controller Serah Terima
Controller `SerahTerima_controller.php` dibuat untuk menangani permintaan daftar transaksi, detail
transaksi, dan konfirmasi serah terima kendaraan.
Controller diintegrasikan dengan `SerahTerima_model` serta menerapkan pengendalian akses admin,
pembatasan metode HTTP, validasi unggahan dokumen, dan pola Post-Redirect-Get (PRG).
Pemeriksaan implementasi dilakukan dengan memastikan setiap method Controller menggunakan method
Model yang sesuai. Pengujian fungsional melalui browser dilaksanakan setelah integrasi Route, View,
dan Controller selesai.

### D.7. Implementasi Controller Serah Terima D.1–D.6

Pada tahap D.1 sampai D.6 dilakukan implementasi Controller Serah Terima pada aplikasi Sistem Informasi Penyewaan Kendaraan. Controller dibuat untuk menangani permintaan admin dalam melihat daftar transaksi, melihat detail transaksi, memproses serah terima kendaraan, serta mengelola validasi dokumen dan pesan proses.

**1. D.1 – Membuat Method Index**

Method `index()` dibuat untuk menampilkan daftar transaksi penyewaan kendaraan yang siap diproses serah terima. Method ini menerapkan pemeriksaan akses admin dan mengambil data transaksi melalui `SerahTerima_model`. Data yang diperoleh kemudian dikirimkan ke View `admin/serah_terima`.

**2. D.2 – Membuat Method Detail**

Method `detail()` dibuat untuk menampilkan informasi detail transaksi penyewaan kendaraan. Method ini menerima parameter kode penyewaan, melakukan validasi kode, kemudian mengambil informasi transaksi, penyewa, dan kendaraan melalui Model. Data tersebut selanjutnya ditampilkan pada View `admin/serah_terima_detail`.

**3. D.3 – Membuat Method Proses Serah Terima**

Method `proses()` dibuat untuk menangani proses konfirmasi serah terima kendaraan. Method ini memastikan permintaan dilakukan melalui metode POST, mengambil data transaksi, mengelola unggahan dokumen apabila diperlukan, serta meneruskan proses serah terima kepada Model.

**4. D.4 – Mengintegrasikan Controller dengan Model**

Controller diintegrasikan dengan `SerahTerima_model` untuk mengambil daftar transaksi, menampilkan detail transaksi, serta memproses serah terima kendaraan. Integrasi ini bertujuan untuk menjaga pemisahan tanggung jawab antara Controller dan Model sesuai dengan konsep arsitektur MVC.

**5. D.5 – Menambahkan Validasi dan Pengelolaan Upload Dokumen**

Pada tahap ini ditambahkan fungsi pendukung untuk validasi metode HTTP, upload dokumen KTP dan SIM A, pengelolaan file baru, serta penghapusan file lama. Validasi upload meliputi pemeriksaan jenis file, ukuran file, MIME, dan validitas gambar. File yang diunggah disimpan pada folder `uploads/penyewa/`.

**6. D.6 – Menerapkan Pola Post-Redirect-Get (PRG)**

Controller menerapkan pola Post-Redirect-Get (PRG) dengan menyimpan flash message pada session dan mengarahkan admin ke halaman tujuan. Method `redirectDenganPesan()` digunakan untuk menyimpan pesan sementara dan melakukan redirect. Flash message diambil pada method `index()` dan `detail()`, kemudian dihapus setelah ditampilkan. Penerapan PRG membantu mengurangi risiko pengiriman ulang formulir ketika halaman dimuat ulang setelah proses serah terima.

**Kesimpulan**

Implementasi Controller Serah Terima dari D.1 sampai D.6 telah mencakup pengelolaan daftar transaksi, detail transaksi, proses konfirmasi serah terima, integrasi Controller dengan Model, validasi upload dokumen, serta penerapan pola Post-Redirect-Get (PRG). Controller telah disiapkan untuk melanjutkan tahap integrasi Route, View, dan pengujian fungsional pada aplikasi Sistem Informasi Penyewaan Kendaraan.

### F.8. Dokumentasi Implementasi View Serah Terima (F.1–F.7)

Pada tahap F, dilakukan implementasi dan pemeriksaan View untuk fitur serah terima kendaraan pada aplikasi Sistem Informasi Penyewaan Kendaraan. Implementasi terdiri dari dua halaman utama, yaitu halaman daftar serah terima dan halaman detail serah terima.

**1. F.1. Membuat View Daftar Serah Terima**

Berkas `application/views/admin/serah_terima.php` dibuat untuk menampilkan daftar transaksi penyewaan yang siap diproses serah terima. Informasi yang ditampilkan meliputi kode transaksi, identitas penyewa, nomor HP, tanggal dan waktu pengambilan, jumlah kendaraan, ketersediaan dokumen KTP dan SIM A, serta status transaksi.

Halaman menggunakan template header, sidebar, dan footer AdminLTE agar tampilannya terintegrasi dengan halaman administrasi aplikasi.

**2. F.2. Membuat View Detail Serah Terima**

Berkas `application/views/admin/serah_terima_detail.php` dibuat untuk menampilkan informasi lengkap transaksi dan menyediakan formulir konfirmasi serah terima.

Informasi yang ditampilkan meliputi identitas penyewa, periode sewa, informasi pembayaran DP, daftar kendaraan, serta dokumen KTP dan SIM A.

Formulir menggunakan metode `POST` dan `multipart/form-data` untuk mendukung unggah atau penggantian dokumen penyewa. Dokumen yang belum tersedia wajib diunggah, sedangkan penggantian dokumen yang sudah tersedia bersifat opsional.

**3. F.3. Pemeriksaan Tampilan dan Integrasi Formulir**

Pemeriksaan dilakukan terhadap kesesuaian data yang dikirim oleh Controller dengan variabel yang digunakan pada kedua View.

Halaman daftar diperiksa untuk memastikan informasi transaksi, notifikasi, dan tautan detail ditampilkan dengan benar. Halaman detail diperiksa untuk memastikan informasi penyewa, pembayaran DP, kendaraan, dokumen KTP dan SIM A, serta formulir konfirmasi ditampilkan sesuai kondisi data.

**4. F.4. Menampilkan Seluruh Kendaraan Transaksi**

View detail menampilkan seluruh kendaraan yang terkait dengan satu kode transaksi melalui variabel `$daftarKendaraan`.

Informasi kendaraan meliputi nomor polisi, nama kendaraan, tarif snapshot per hari, lama sewa, dan status kendaraan. Seluruh kendaraan dalam satu transaksi diserahterimakan secara bersamaan kepada penyewa yang tercatat.

View hanya menampilkan status kendaraan sebagai informasi. Proses serah terima P11 tidak mengubah status kendaraan.

**5. F.5. Menampilkan dan Mengelola Dokumen Penyewa**

View detail menampilkan ketersediaan dokumen KTP dan SIM A beserta tautan untuk melihat dokumen yang telah tersimpan pada direktori `uploads/penyewa/`.

Formulir menyediakan input unggah dokumen. Dokumen yang belum tersedia wajib diunggah, sedangkan dokumen yang sudah tersedia dapat diganti secara opsional.

Petunjuk pada formulir mencantumkan format JPEG, PNG, dan WEBP dengan ukuran maksimal 5 MB. Validasi berkas dilakukan oleh Controller.

**6. F.6. Formulir Konfirmasi Serah Terima**

Formulir konfirmasi digunakan admin untuk mencatat bahwa seluruh kendaraan, kunci, dan dokumen pendukung telah diserahkan secara fisik kepada penyewa.

Formulir dikirim menggunakan metode `POST` ke route proses serah terima berdasarkan kode transaksi dan menggunakan `multipart/form-data` untuk mendukung unggah dokumen.

Sebelum permintaan dikirimkan, sistem menampilkan konfirmasi kepada admin. Setelah proses berhasil, sistem mencatat waktu aktual pengambilan pada kolom `wkt_ambil` dan mengubah status transaksi menjadi `aktif`.

Transaksi yang sudah berstatus `aktif` tidak dapat diproses kembali.

**7. F.7. Menguji Integrasi View**

Pengujian dilakukan melalui peramban untuk memastikan halaman daftar dan detail serah terima terintegrasi dengan Controller, Model, dan route aplikasi.

Pemeriksaan meliputi akses menu Serah Terima melalui sidebar, tampilan daftar transaksi, navigasi menuju halaman detail, informasi penyewa, pembayaran DP, seluruh kendaraan, dokumen KTP dan SIM A, serta fungsi formulir konfirmasi serah terima.

Pengujian juga memastikan formulir hanya tersedia ketika transaksi memenuhi kondisi yang dipersyaratkan dan tidak ditampilkan kembali setelah transaksi berstatus `aktif`.

**Kesimpulan**

Tahap F telah mencakup pembuatan dua halaman View, pemeriksaan integrasi data Controller dan View, penampilan seluruh kendaraan, pengelolaan dokumen penyewa, serta formulir konfirmasi serah terima.

Dengan selesainya tahapan F.1 sampai F.7, tampilan fitur serah terima kendaraan P11 telah disiapkan untuk mendukung proses administrasi penyerahan kendaraan kepada penyewa. Validasi akhir dan perubahan status transaksi tetap ditangani oleh Controller dan Model.