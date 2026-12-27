<?php
require APPPATH . '/views/templates/header.php';
require APPPATH . '/views/templates/sidebar.php';
$filter = $filter ?? ['tanggal_mulai' => '', 'tanggal_selesai' => ''];
$errors = $errors ?? [];
$laporan = $laporan ?? [];
$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$rp = static fn($value): string => 'Rp ' . number_format((float) $value, 0, ',', '.');
$tgl = static fn(string $value): string => implode('-', array_reverse(explode('-', $value)));
?>
<style>
.lap-judul { text-align: center; margin-bottom: 25px; }
.lap-judul h2 { margin: 0 0 5px; font-weight: bold; }
.lap-ringkasan { display: flex; gap: 15px; margin-bottom: 15px; }
.lap-ringkasan div { flex: 1; border: 1px solid #999; padding: 8px 12px; }
.lap-ringkasan strong { display: block; font-size: 17px; }
.lap-tabel th, .lap-tabel td { border: 1px solid #777 !important; }
@page { size: A4 landscape; margin: 10mm; }
@media print {
    .main-header, .main-sidebar, .main-footer, .control-sidebar, .control-sidebar-bg, .no-print { display: none !important; }
    html, body, .wrapper, .content-wrapper { margin: 0 !important; min-height: 0 !important; height: auto !important; background: #fff !important; }
    .box { border: 0 !important; box-shadow: none !important; }
    .table-responsive { overflow: visible !important; border: 0 !important; }
    .lap-tabel { font-size: 11px; }
    .lap-tabel tr { page-break-inside: avoid; }
}
</style>
<div class="content-wrapper">
<section class="content">
<div class="box">
<div class="box-body">
<?php if ($errors): ?>
<div class="alert alert-danger">
<ul><?php foreach ($errors as $pesan): ?><li><?= $e($pesan) ?></li><?php endforeach; ?></ul>
</div>
<?php else: ?>
<div class="lap-judul">
<h2>LAPORAN SEWA KENDARAAN</h2>
<div>Rekapitulasi transaksi penyewaan kendaraan</div>
</div>
<p><strong>Periode:</strong> <?= $e($tgl($filter['tanggal_mulai'])) ?> s.d. <?= $e($tgl($filter['tanggal_selesai'])) ?></p>
<div class="lap-ringkasan">
<div>Total Pembayaran Sewa (Valid)<strong><?= $rp($total_pembayaran_sewa ?? 0) ?></strong></div>
<div>Total Denda<strong><?= $rp($total_denda ?? 0) ?></strong></div>
<div>Jumlah Transaksi<strong><?= count($laporan) ?> transaksi</strong></div>
</div>
<div class="table-responsive">
<table class="table table-bordered lap-tabel">
<thead>
<tr>
<th>No.</th><th>Kode Sewa</th><th>Penyewa</th><th>Tanggal Mulai</th><th>Tanggal Selesai</th>
<th>Waktu Ambil</th><th>Jumlah Kendaraan</th><th>Status</th><th>Pembayaran Valid</th><th>Total Denda</th>
</tr>
</thead>
<tbody>
<?php foreach ($laporan as $i => $baris): ?>
<tr>
<td><?= $i + 1 ?></td>
<td><?= $e($baris['kode_sewa'] ?? '') ?></td>
<td><?= $e($baris['nm_lngkp'] ?? '') ?><br><small><?= $e($baris['user_plg'] ?? '') ?></small></td>
<td><?= $e($baris['tgl_mulai'] ?? '') ?></td>
<td><?= $e($baris['tgl_selesai'] ?? '') ?></td>
<td><?= $e($baris['wkt_ambil'] ?? '') ?></td>
<td class="text-center"><?= (int) ($baris['jumlah_kendaraan'] ?? 0) ?></td>
<td><?= $e($baris['status_sewa'] ?? '') ?></td>
<td class="text-right"><?= $rp($baris['total_pembayaran_valid'] ?? 0) ?></td>
<td class="text-right"><?= $rp($baris['total_denda'] ?? 0) ?></td>
</tr>
<?php endforeach; ?>
<?php if (!$laporan): ?>
<tr><td colspan="10" class="text-center">Tidak terdapat transaksi sewa pada periode yang dipilih.</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>
<?php endif; ?>
<div class="text-center no-print">
<?php if (!$errors): ?><button type="button" class="btn btn-primary" onclick="window.print()"><i class="fa fa-print"></i> Cetak / Simpan sebagai PDF</button><?php endif; ?>
<a href="<?= $e(site_url('admin/laporan/sewa') . '?' . http_build_query($filter)) ?>" class="btn btn-default"><i class="fa fa-arrow-left"></i> Kembali ke Laporan</a>
</div>
</div>
</div>
</section>
</div>
<?php require APPPATH . '/views/templates/footer.php'; ?>
