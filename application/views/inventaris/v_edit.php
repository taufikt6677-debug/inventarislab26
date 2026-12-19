<?php $this->load->view('templates/header'); ?>
<div class="page-heading"><div><h1>Edit Barang Inventaris</h1><p>Perbarui data barang inventaris</p></div></div>
<div class="card card-app mx-auto" style="max-width: 760px;">
		<div class="card-header bg-warning"><h1 class="h5 mb-0">Edit Barang Inventaris</h1></div>
		<div class="card-body">
			<?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>
			<form action="<?= site_url('Inventaris/update/' . (int) $barang->id_barang); ?>" method="post">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<div class="form-row">
					<div class="form-group col-md-6">
						<label>Kode Barang</label>
						<input type="text" name="kode_barang" class="form-control" value="<?= html_escape(set_value('kode_barang', $barang->kode_barang)); ?>" maxlength="30" required>
					</div>
					<div class="form-group col-md-6">
						<label>Nama Barang</label>
						<input type="text" name="nama_barang" class="form-control" value="<?= html_escape(set_value('nama_barang', $barang->nama_barang)); ?>" maxlength="100" required>
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-6">
						<label>Kategori Barang</label>
						<select name="id_kategori" class="form-control" required>
							<?php foreach ($kategori as $row) : ?>
								<option value="<?= (int) $row->id_kategori ?>" <?= set_select('id_kategori', $row->id_kategori, $row->id_kategori == $barang->id_kategori); ?>><?= html_escape($row->nama_kategori); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="form-group col-md-6">
						<label>Laboratorium</label>
						<select name="id_laboratorium" class="form-control" required>
							<?php foreach ($laboratorium as $row) : ?>
								<option value="<?= (int) $row->id_laboratorium ?>" <?= set_select('id_laboratorium', $row->id_laboratorium, $row->id_laboratorium == $barang->id_laboratorium); ?>><?= html_escape($row->nama_lab); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>
				<div class="form-row">
					<div class="form-group col-md-4">
						<label>Jumlah Barang</label>
						<input type="number" name="jumlah_barang" class="form-control" value="<?= html_escape(set_value('jumlah_barang', $barang->jumlah_barang)); ?>" min="0" step="1" required>
					</div>
					<div class="form-group col-md-4">
						<label>Kondisi Barang</label>
						<select name="kondisi_barang" class="form-control" required>
							<?php foreach ($kondisi_list as $kondisi) : ?>
								<option value="<?= html_escape($kondisi); ?>" <?= set_select('kondisi_barang', $kondisi, $kondisi == $barang->kondisi_barang); ?>><?= html_escape($kondisi); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="form-group col-md-4">
						<label>Tanggal Pendataan</label>
						<input type="date" name="tanggal_pendataan" class="form-control" value="<?= html_escape(set_value('tanggal_pendataan', $barang->tanggal_pendataan)); ?>" required>
					</div>
				</div>
				<div class="form-group">
					<label>Keterangan</label>
					<textarea name="keterangan" class="form-control" rows="4"><?= html_escape(set_value('keterangan', $barang->keterangan)); ?></textarea>
				</div>
				<button type="submit" class="btn btn-warning">Perbarui</button>
				<a href="<?= site_url('Inventaris'); ?>" class="btn btn-secondary">Batal</a>
			</form>
		</div>
	</div>
</div>
<?php $this->load->view('templates/footer'); ?>
