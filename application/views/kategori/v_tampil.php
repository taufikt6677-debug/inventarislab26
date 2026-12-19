<?php $this->load->view('templates/header'); ?>
<div class="page-heading">
	<div><h1>Data Kategori Barang</h1><p>Kelola kategori barang inventaris</p></div>
	<a class="btn btn-primary" href="<?= site_url('Kategori/tambah'); ?>"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>
</div>

	<?php if ($this->session->flashdata('success')) : ?>
		<div class="alert alert-success"><?= html_escape($this->session->flashdata('success')); ?></div>
	<?php endif; ?>
	<?php if ($this->session->flashdata('error')) : ?>
		<div class="alert alert-danger"><?= html_escape($this->session->flashdata('error')); ?></div>
	<?php endif; ?>

	<div class="card card-app">
		<div class="card-body">
			<form method="get" action="<?= site_url('Kategori'); ?>" class="form-inline mb-3">
				<input type="text" name="q" class="form-control mr-2" placeholder="Cari kode atau nama..." value="<?= html_escape($keyword); ?>">
				<button type="submit" class="btn btn-outline-primary">Cari</button>
				<?php if ($keyword !== NULL && $keyword !== '') : ?>
					<a href="<?= site_url('Kategori'); ?>" class="btn btn-link">Reset</a>
				<?php endif; ?>
			</form>

			<div class="table-responsive">
				<table class="table table-striped table-bordered mb-0">
					<thead class="thead-dark">
						<tr>
							<th>No</th>
							<th>Kode Kategori</th>
							<th>Nama Kategori</th>
							<th>Keterangan</th>
							<th style="width: 160px;">Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php $no = 1; ?>
						<?php if (!empty($kategori)) : ?>
							<?php foreach ($kategori as $row) : ?>
								<tr>
									<td><?= $no++; ?></td>
									<td><?= html_escape($row->kode_kategori); ?></td>
									<td><?= html_escape($row->nama_kategori); ?></td>
									<td><?= html_escape($row->keterangan); ?></td>
									<td>
										<a class="btn btn-sm btn-warning" href="<?= site_url('Kategori/edit/' . $row->id_kategori); ?>">Edit</a>
										<button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#hapusModal" data-id="<?= (int) $row->id_kategori; ?>" data-nama="<?= html_escape($row->nama_kategori); ?>">Hapus</button>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php else : ?>
							<tr><td colspan="5" class="text-center text-muted">Belum ada data kategori barang.</td></tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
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
				<div class="modal-body">Hapus kategori <strong id="hapusNama"></strong>?</div>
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
			<?= json_encode(site_url('Kategori/hapus/')); ?> + button.getAttribute('data-id')
		);
	});
});
</script>
<?php $this->load->view('templates/footer'); ?>
