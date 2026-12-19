<?php $this->load->view('templates/header'); ?>
<div class="page-heading"><div><h1>Edit Kategori Barang</h1><p>Perbarui kategori barang</p></div></div>
<div class="card card-app mx-auto" style="max-width: 680px;">
		<div class="card-header bg-warning"><h1 class="h5 mb-0">Edit Kategori Barang</h1></div>
		<div class="card-body">
			<?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>
			<form action="<?= site_url('Kategori/update/' . (int) $kategori->id_kategori); ?>" method="post">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<div class="form-group">
					<label for="kode_kategori">Kode Kategori</label>
					<input type="text" id="kode_kategori" name="kode_kategori" class="form-control" value="<?= html_escape(set_value('kode_kategori', $kategori->kode_kategori)); ?>" maxlength="20" required>
				</div>
				<div class="form-group">
					<label for="nama_kategori">Nama Kategori</label>
					<input type="text" id="nama_kategori" name="nama_kategori" class="form-control" value="<?= html_escape(set_value('nama_kategori', $kategori->nama_kategori)); ?>" maxlength="100" required>
				</div>
				<div class="form-group">
					<label for="keterangan">Keterangan</label>
					<textarea id="keterangan" name="keterangan" class="form-control" rows="4"><?= html_escape(set_value('keterangan', $kategori->keterangan)); ?></textarea>
				</div>
				<button type="submit" class="btn btn-warning">Perbarui</button>
				<a href="<?= site_url('Kategori'); ?>" class="btn btn-secondary">Batal</a>
			</form>
		</div>
	</div>
</div>
<?php $this->load->view('templates/footer'); ?>
