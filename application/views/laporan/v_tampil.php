<?php $this->load->view('templates/header'); ?>
<div class="page-heading">
	<div><h1>Laporan Inventaris</h1><p>Filter dan cetak data inventaris sesuai kebutuhan</p></div>
	<a class="btn btn-outline-primary" target="_blank" href="<?= site_url('Laporan/cetak') . '?' . http_build_query(array('kategori' => $filter_kategori, 'laboratorium' => $filter_laboratorium, 'kondisi' => $filter_kondisi)); ?>"><i class="bi bi-printer"></i> Cetak Laporan</a>
</div>

<div class="card card-app mb-4">
	<div class="card-body">
		<form method="get" action="<?= site_url('Laporan'); ?>" class="form-row">
			<div class="col-md-3 mb-2">
				<select name="kategori" class="form-control">
					<option value="">Semua Kategori</option>
					<?php foreach ($kategori as $row) : ?>
						<option value="<?= (int) $row->id_kategori ?>" <?= $filter_kategori == $row->id_kategori ? 'selected' : ''; ?>><?= html_escape($row->nama_kategori); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-3 mb-2">
				<select name="laboratorium" class="form-control">
					<option value="">Semua Laboratorium</option>
					<?php foreach ($laboratorium as $row) : ?>
						<option value="<?= (int) $row->id_laboratorium ?>" <?= $filter_laboratorium == $row->id_laboratorium ? 'selected' : ''; ?>><?= html_escape($row->nama_lab); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-3 mb-2">
				<select name="kondisi" class="form-control">
					<option value="">Semua Kondisi</option>
					<?php foreach ($kondisi_list as $row) : ?>
						<option value="<?= html_escape($row); ?>" <?= $filter_kondisi == $row ? 'selected' : ''; ?>><?= html_escape($row); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-3 mb-2">
				<button type="submit" class="btn btn-primary">Terapkan</button>
				<a href="<?= site_url('Laporan'); ?>" class="btn btn-link">Reset</a>
			</div>
		</form>
	</div>
</div>

<div class="card card-app">
	<div class="card-header d-flex justify-content-between">
		<h2>Data Laporan</h2>
		<strong>Total Unit: <?= (int) $total_unit; ?></strong>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-striped table-bordered mb-0">
				<thead><tr><th>No</th><th>Kode Barang</th><th>Nama Barang</th><th>Kategori</th><th>Laboratorium</th><th>Jumlah</th><th>Kondisi</th><th>Tanggal</th></tr></thead>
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
						<tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data sesuai filter.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<?php $this->load->view('templates/footer'); ?>
