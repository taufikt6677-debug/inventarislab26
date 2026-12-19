<?php $this->load->view('templates/header'); ?>
<div class="page-heading">
	<div><h1>Inventaris Barang Laboratorium</h1><p>Kelola dan pantau aset laboratorium</p></div>
	<a class="btn btn-primary" href="<?= site_url('Inventaris/tambah'); ?>"><i class="bi bi-plus-lg"></i> Tambah Barang</a>
</div>

	<?php if ($this->session->flashdata('success')) : ?>
		<div class="alert alert-success"><?= html_escape($this->session->flashdata('success')); ?></div>
	<?php endif; ?>
	<?php if ($this->session->flashdata('error')) : ?>
		<div class="alert alert-danger"><?= html_escape($this->session->flashdata('error')); ?></div>
	<?php endif; ?>

	<div class="card card-app">
		<div class="card-body">
			<form method="get" action="<?= site_url('Inventaris'); ?>" class="form-row mb-3">
				<div class="col-md-3 mb-2">
					<input type="text" name="q" class="form-control" placeholder="Cari kode, nama, atau keterangan" value="<?= html_escape($keyword); ?>">
				</div>
				<div class="col-md-2 mb-2">
					<select name="kategori" class="form-control">
						<option value="">Semua Kategori</option>
						<?php foreach ($kategori as $row) : ?>
							<option value="<?= (int) $row->id_kategori ?>" <?= $filter_kategori == $row->id_kategori ? 'selected' : ''; ?>><?= html_escape($row->nama_kategori); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-2 mb-2">
					<select name="laboratorium" class="form-control">
						<option value="">Semua Laboratorium</option>
						<?php foreach ($laboratorium as $row) : ?>
							<option value="<?= (int) $row->id_laboratorium ?>" <?= $filter_laboratorium == $row->id_laboratorium ? 'selected' : ''; ?>><?= html_escape($row->nama_lab); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-2 mb-2">
					<select name="kondisi" class="form-control">
						<option value="">Semua Kondisi</option>
						<?php foreach ($kondisi_list as $row) : ?>
							<option value="<?= html_escape($row); ?>" <?= $filter_kondisi == $row ? 'selected' : ''; ?>><?= html_escape($row); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-3 mb-2">
					<button type="submit" class="btn btn-primary">Terapkan</button>
					<a href="<?= site_url('Inventaris'); ?>" class="btn btn-link">Reset</a>
				</div>
			</form>

			<div class="table-responsive">
				<table class="table table-striped table-bordered">
					<thead class="thead-dark">
						<tr>
							<th>No</th>
							<th>Kode Barang</th>
							<th>Nama Barang</th>
							<th>Kategori</th>
							<th>Laboratorium</th>
							<th>Jumlah</th>
							<th>Kondisi</th>
							<th>Tanggal</th>
							<th style="width: 180px;">Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php $no = $nomor; ?>
						<?php if (!empty($barang)) : ?>
							<?php foreach ($barang as $row) : ?>
								<tr>
									<td><?= $no++; ?></td>
									<td><?= html_escape($row->kode_barang); ?></td>
									<td><?= html_escape($row->nama_barang); ?></td>
									<td><?= html_escape($row->nama_kategori); ?></td>
									<td><?= html_escape($row->nama_lab); ?></td>
									<td><?= (int) $row->jumlah_barang; ?></td>
									<td>
										<?php
										$badge = 'secondary';
										if ($row->kondisi_barang === 'Baik') $badge = 'success';
										elseif ($row->kondisi_barang === 'Rusak Ringan') $badge = 'warning';
										elseif ($row->kondisi_barang === 'Rusak Berat') $badge = 'danger';
										elseif ($row->kondisi_barang === 'Tidak Layak Pakai') $badge = 'dark';
										?>
										<span class="badge badge-<?= $badge; ?>"><?= html_escape($row->kondisi_barang); ?></span>
									</td>
									<td><?= html_escape($row->tanggal_pendataan); ?></td>
									<td>
										<a class="btn btn-sm btn-info" href="<?= site_url('Inventaris/detail/' . (int) $row->id_barang); ?>">Detail</a>
										<a class="btn btn-sm btn-warning" href="<?= site_url('Inventaris/edit/' . (int) $row->id_barang); ?>">Edit</a>
										<button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#hapusModal" data-id="<?= (int) $row->id_barang; ?>" data-nama="<?= html_escape($row->nama_barang); ?>">Hapus</button>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php else : ?>
							<tr><td colspan="9" class="text-center text-muted">Belum ada data barang inventaris.</td></tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
			<?= $pagination; ?>
		</div>
	</div>

<div class="modal fade" id="hapusModal" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<form id="hapusForm" method="post" action="">
			<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Konfirmasi Hapus</h5>
					<button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
				</div>
				<div class="modal-body">Hapus barang <strong id="hapusNama"></strong>?</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
					<button type="submit" class="btn btn-danger">Ya, Hapus</button>
				</div>
			</div>
		</form>
	</div>
</div>

<script>
document.querySelectorAll('button[data-target="#hapusModal"]').forEach(function (button) {
	button.addEventListener('click', function () {
		document.getElementById('hapusNama').textContent = button.getAttribute('data-nama');
		document.getElementById('hapusForm').setAttribute(
			'action',
			<?= json_encode(site_url('Inventaris/hapus/')); ?> + button.getAttribute('data-id')
		);
	});
});
</script>
<?php $this->load->view('templates/footer'); ?>
