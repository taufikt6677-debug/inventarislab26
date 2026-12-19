<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<title>Laporan Inventaris Laboratorium</title>
	<style>
		body { margin: 24px; font-family: Arial, sans-serif; color: #1e293b; }
		h1 { margin: 0 0 4px; font-size: 20px; }
		h2 { margin: 0 0 18px; color: #64748b; font-size: 12px; font-weight: normal; }
		table { width: 100%; border-collapse: collapse; font-size: 11px; }
		th, td { border: 1px solid #94a3b8; padding: 7px; text-align: left; }
		th { background: #e2e8f0; }
		.summary { margin: 12px 0; text-align: right; font-weight: bold; }
		@media print { .no-print { display: none; } body { margin: 10mm; } }
	</style>
</head>
<body>
<button class="no-print" onclick="window.print()">Cetak</button>
<h1>Laporan Inventaris Laboratorium</h1>
<h2>Sistem Informasi Pendataan Barang Laboratorium - Dicetak <?= date('d/m/Y H:i'); ?></h2>
<div class="summary">Total Unit: <?= (int) $total_unit; ?></div>
<table>
	<thead><tr><th>No</th><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Laboratorium</th><th>Jumlah</th><th>Kondisi</th><th>Tanggal</th></tr></thead>
	<tbody>
		<?php $no = 1; ?>
		<?php if (!empty($barang)) : foreach ($barang as $row) : ?>
			<tr>
				<td><?= $no++; ?></td>
				<td><?= html_escape($row->kode_barang); ?></td>
				<td><?= html_escape($row->nama_barang); ?></td>
				<td><?= html_escape($row->nama_kategori); ?></td>
				<td><?= html_escape($row->nama_lab); ?></td>
				<td><?= (int) $row->jumlah_barang; ?></td>
				<td><?= html_escape($row->kondisi_barang); ?></td>
				<td><?= html_escape($row->tanggal_pendataan); ?></td>
			</tr>
		<?php endforeach; else : ?>
			<tr><td colspan="8" style="text-align:center;">Tidak ada data sesuai filter.</td></tr>
		<?php endif; ?>
	</tbody>
</table>
</body>
</html>
