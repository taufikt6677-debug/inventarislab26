
<?php $this->load->view('templates/header'); ?>
<div class="page-heading"><div><h1>Tambah Laboratorium</h1><p>Tambahkan data laboratorium baru</p></div></div>
<div class="card card-app mx-auto" style="max-width: 680px;">
		<div class="card-header bg-primary text-white">
			<h1 class="h5 mb-0">Tambah Data Laboratorium</h1>
		</div>
		<div class="card-body">
			<?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>
			<form action="<?= site_url('Laboratorium/simpan'); ?>" method="post">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<div class="form-group">
					<label for="kode_lab">Kode Laboratorium</label>
					<input type="text" id="kode_lab" name="kode_lab" class="form-control" value="<?= html_escape(set_value('kode_lab')); ?>" maxlength="20" required>
				</div>
				<div class="form-group">
					<label for="nama_lab">Nama Laboratorium</label>
					<input type="text" id="nama_lab" name="nama_lab" class="form-control" value="<?= html_escape(set_value('nama_lab')); ?>" maxlength="100" required>
				</div>
				<div class="form-group">
					<label for="keterangan">Keterangan</label>
					<textarea id="keterangan" name="keterangan" class="form-control" rows="4"><?= html_escape(set_value('keterangan')); ?></textarea>
				</div>
				<button type="submit" class="btn btn-primary">Simpan</button>
				<a href="<?= site_url('Laboratorium'); ?>" class="btn btn-secondary">Batal</a>
			</form>
		</div>
	</div>
</div>
<?php $this->load->view('templates/footer'); ?>
    