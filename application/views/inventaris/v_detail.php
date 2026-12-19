<?php $this->load->view('templates/header'); ?>
<div class="page-heading"><div><h1>Detail Barang Inventaris</h1><p>Informasi lengkap barang inventaris</p></div></div>
<div class="card card-app mx-auto" style="max-width: 760px;">
		<div class="card-header d-flex justify-content-between align-items-center">
			<h1 class="h5 mb-0">Detail Barang</h1>
			<a class="btn btn-warning btn-sm" href="<?= site_url('Inventaris/edit/' . (int) $barang->id_barang); ?>">Edit</a>
		</div>
		<div class="card-body">
			<table class="table table-bordered mb-0">
				<tbody>
					<tr><th style="width: 220px;">Kode Barang</th><td><?= html_escape($barang->kode_barang); ?></td></tr>
					<tr><th>Nama Barang</th><td><?= html_escape($barang->nama_barang); ?></td></tr>
					<tr><th>Kategori</th><td><?= html_escape($barang->nama_kategori); ?></td></tr>
					<tr><th>Laboratorium</th><td><?= html_escape($barang->nama_lab); ?></td></tr>
					<tr><th>Jumlah Barang</th><td><?= (int) $barang->jumlah_barang; ?> unit</td></tr>
					<tr><th>Kondisi Barang</th><td><?= html_escape($barang->kondisi_barang); ?></td></tr>
					<tr><th>Tanggal Pendataan</th><td><?= html_escape($barang->tanggal_pendataan); ?></td></tr>
					<tr><th>Keterangan</th><td><?= nl2br(html_escape($barang->keterangan)); ?></td></tr>
				</tbody>
			</table>
		</div>
		<div class="card-footer">
			<a href="<?= site_url('Inventaris'); ?>" class="btn btn-secondary">Kembali</a>
		</div>
	</div>
</div>
<?php $this->load->view('templates/footer'); ?>
