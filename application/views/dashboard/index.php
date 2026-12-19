<?php
$labels = array();
$category_values = array();
foreach ($per_kategori as $row) {
	$labels[] = $row->nama_kategori;
	$category_values[] = (int) $row->jumlah;
}
?>
<?php $this->load->view('templates/header'); ?>
<div class="page-heading">
	<div>
		<h1>Selamat Datang di Sistem Informasi Inventaris Laboratorium</h1>
		<p>Kelola dan pantau seluruh aset serta perlengkapan laboratorium dalam satu sistem terintegrasi.</p>
	</div>
</div>

<div class="row">
	<div class="col-xl-3 col-md-6 mb-4">
		<div class="card stat-card"><div class="card-body"><div><div class="stat-label">Total Laboratorium</div><div class="stat-value"><?= (int) $ringkasan['laboratorium']; ?></div></div><div class="stat-icon navy"><i class="bi bi-building"></i></div></div></div>
	</div>
	<div class="col-xl-3 col-md-6 mb-4">
		<div class="card stat-card"><div class="card-body"><div><div class="stat-label">Total Kategori Barang</div><div class="stat-value"><?= (int) $ringkasan['kategori']; ?></div></div><div class="stat-icon blue"><i class="bi bi-tags"></i></div></div></div>
	</div>
	<div class="col-xl-3 col-md-6 mb-4">
		<div class="card stat-card"><div class="card-body"><div><div class="stat-label">Total Jenis Barang</div><div class="stat-value"><?= (int) $ringkasan['jenis_barang']; ?></div></div><div class="stat-icon teal"><i class="bi bi-box-seam"></i></div></div></div>
	</div>
	<div class="col-xl-3 col-md-6 mb-4">
		<div class="card stat-card"><div class="card-body"><div><div class="stat-label">Total Unit Barang</div><div class="stat-value"><?= (int) $ringkasan['total_unit']; ?></div></div><div class="stat-icon sky"><i class="bi bi-boxes"></i></div></div></div>
	</div>
</div>

<div class="row">
	<?php
	$condition_cards = array(
		array('Baik', 'Baik', '#16a34a'),
		array('Rusak Ringan', 'Rusak Ringan', '#f59e0b'),
		array('Rusak Berat', 'Rusak Berat', '#dc2626'),
		array('Tidak Layak Pakai', 'Tidak Layak Pakai', '#475569')
	);
	foreach ($condition_cards as $card) :
	?>
	<div class="col-xl-3 col-md-6 mb-4">
		<div class="card condition-card"><div class="card-body"><div><div class="condition-name"><span class="condition-dot" style="background: <?= $card[2]; ?>"></span><?= $card[0]; ?></div></div><div class="condition-value"><?= (int) $kondisi[$card[1]]; ?></div></div></div>
	</div>
	<?php endforeach; ?>
</div>

<div class="row">
	<div class="col-xl-5 mb-4">
		<div class="card card-app h-100"><div class="card-header"><h2>Distribusi Kondisi Barang</h2></div><div class="card-body"><canvas id="conditionChart" height="210"></canvas></div></div>
	</div>
	<div class="col-xl-7 mb-4">
		<div class="card card-app h-100"><div class="card-header"><h2>Inventaris Berdasarkan Kategori</h2></div><div class="card-body"><canvas id="categoryChart" height="210"></canvas></div></div>
	</div>
</div>

<div class="card card-app">
	<div class="card-header d-flex align-items-center justify-content-between">
		<h2>Inventaris Terbaru</h2>
		<a href="<?= site_url('Inventaris'); ?>" class="btn btn-sm btn-primary">Lihat Semua Barang</a>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0">
				<thead><tr><th>Kode Barang</th><th>Nama Barang</th><th>Kategori</th><th>Laboratorium</th><th>Jumlah</th><th>Kondisi</th></tr></thead>
				<tbody>
					<?php if (!empty($terbaru)) : foreach ($terbaru as $row) : ?>
						<tr>
							<td><?= html_escape($row->kode_barang); ?></td>
							<td><strong><?= html_escape($row->nama_barang); ?></strong></td>
							<td><?= html_escape($row->nama_kategori); ?></td>
							<td><?= html_escape($row->nama_lab); ?></td>
							<td><?= (int) $row->jumlah_barang; ?></td>
							<td><?= html_escape($row->kondisi_barang); ?></td>
						</tr>
					<?php endforeach; else : ?>
						<tr><td colspan="6" class="text-center text-muted py-4">Belum ada data inventaris.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
const conditionData = <?= json_encode(array_values($kondisi)); ?>;
new Chart(document.getElementById('conditionChart'), {
	type: 'doughnut',
	data: { labels: ['Baik','Rusak Ringan','Rusak Berat','Tidak Layak Pakai'], datasets: [{ data: conditionData, backgroundColor: ['#16a34a','#f59e0b','#dc2626','#475569'], borderWidth: 0 }] },
	options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
});
new Chart(document.getElementById('categoryChart'), {
	type: 'bar',
	data: { labels: <?= json_encode($labels); ?>, datasets: [{ label: 'Jumlah Barang', data: <?= json_encode($category_values); ?>, backgroundColor: '#2563EB', borderRadius: 6 }] },
	options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }, plugins: { legend: { display: false } } }
});
</script>
<?php $this->load->view('templates/footer'); ?>
