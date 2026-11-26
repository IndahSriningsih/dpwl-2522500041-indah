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