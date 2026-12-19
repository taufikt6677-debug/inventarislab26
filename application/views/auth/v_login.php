<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login - Inventaris Laboratorium</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
	<link rel="stylesheet" href="<?= base_url('assets/css/login.css'); ?>">
</head>
<body class="login-page">
<main class="login-shell">
	<section class="login-visual">
		<div class="visual-overlay"></div>
		<div class="visual-content">
			<div class="brand-lockup">
				<div class="brand-icon"><i class="bi bi-box-seam"></i></div>
				<div>
					<strong>INVENTARIS LABORATORIUM</strong>
					<span>Universitas Dumai</span>
				</div>
			</div>
			<div class="visual-message">
				<div class="visual-badge"><i class="bi bi-shield-check"></i> Sistem Terintegrasi</div>
				<h1>Kelola aset laboratorium dengan lebih terstruktur.</h1>
				<p>Pantau kategori, kondisi, jumlah, dan lokasi seluruh barang laboratorium dalam satu sistem.</p>
			</div>
		</div>
	</section>

	<section class="login-panel">
		<div class="login-card">
			<div class="mobile-brand">
				<div class="brand-icon"><i class="bi bi-box-seam"></i></div>
				<div><strong>INVENTARIS LABORATORIUM</strong><span>Universitas Dumai</span></div>
			</div>
			<h2>Selamat Datang Kembali</h2>
			<p class="login-description">Masuk untuk mengelola inventaris laboratorium.</p>

			<?php if ($this->session->flashdata('error')) : ?>
				<div class="alert alert-danger login-alert">
					<i class="bi bi-exclamation-circle mr-2"></i><?= html_escape($this->session->flashdata('error')); ?>
				</div>
			<?php endif; ?>
			<?php if (validation_errors()) : ?>
				<div class="alert alert-danger login-alert"><?= validation_errors(); ?></div>
			<?php endif; ?>

			<form action="<?= site_url('Auth/proses_login'); ?>" method="post" autocomplete="on">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<div class="form-group">
					<label for="username">Username</label>
					<div class="input-wrap">
						<i class="bi bi-person"></i>
						<input type="text" id="username" name="username" class="form-control" value="<?= html_escape(set_value('username')); ?>" maxlength="50" placeholder="Masukkan username" autocomplete="username" required autofocus>
					</div>
				</div>
				<div class="form-group">
					<label for="password">Password</label>
					<div class="input-wrap">
						<i class="bi bi-lock"></i>
						<input type="password" id="password" name="password" class="form-control" maxlength="255" placeholder="Masukkan password" autocomplete="current-password" required>
						<button type="button" class="password-toggle" id="passwordToggle" aria-label="Tampilkan password">
							<i class="bi bi-eye"></i>
						</button>
					</div>
				</div>
				<button type="submit" class="btn btn-primary btn-login">Masuk <i class="bi bi-arrow-right"></i></button>
			</form>

			<div class="login-footer">
				<i class="bi bi-shield-lock"></i>
				<span>Sistem Informasi Pendataan Barang Laboratorium</span>
			</div>
		</div>
	</section>
</main>

<script>
document.getElementById('passwordToggle').addEventListener('click', function () {
	var password = document.getElementById('password');
	var icon = this.querySelector('i');
	if (password.type === 'password') {
		password.type = 'text';
		icon.className = 'bi bi-eye-slash';
		this.setAttribute('aria-label', 'Sembunyikan password');
	} else {
		password.type = 'password';
		icon.className = 'bi bi-eye';
		this.setAttribute('aria-label', 'Tampilkan password');
	}
});
</script>
</body>
</html>
