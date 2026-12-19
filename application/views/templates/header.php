<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= isset($page_title) ? html_escape($page_title) . ' - ' : ''; ?>Inventaris Laboratorium</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
	<link rel="stylesheet" href="<?= base_url('assets/css/app.css'); ?>">
</head>
<body>
<div class="app-shell">
	<aside class="sidebar" id="sidebar">
		<div class="sidebar-brand">
			<div class="brand-mark"><i class="bi bi-box-seam"></i></div>
			<div>
				<strong>INVENTARIS LAB</strong>
				<span>Sistem Informasi Laboratorium</span>
			</div>
		</div>
		<nav class="sidebar-nav">
			<a class="<?= isset($page_active) && $page_active === 'dashboard' ? 'active' : ''; ?>" href="<?= site_url('Dashboard'); ?>">
				<i class="bi bi-grid-1x2"></i><span>Dashboard</span>
			</a>
			<div class="nav-label">MASTER DATA</div>
			<a class="<?= isset($page_active) && $page_active === 'laboratorium' ? 'active' : ''; ?>" href="<?= site_url('Laboratorium'); ?>">
				<i class="bi bi-building"></i><span>Data Laboratorium</span>
			</a>
			<a class="<?= isset($page_active) && $page_active === 'kategori' ? 'active' : ''; ?>" href="<?= site_url('Kategori'); ?>">
				<i class="bi bi-tags"></i><span>Kategori Barang</span>
			</a>
			<div class="nav-label">INVENTARIS</div>
			<a class="<?= isset($page_active) && $page_active === 'inventaris' ? 'active' : ''; ?>" href="<?= site_url('Inventaris'); ?>">
				<i class="bi bi-boxes"></i><span>Data Barang</span>
			</a>
			<div class="nav-label">LAPORAN</div>
			<a class="<?= isset($page_active) && $page_active === 'laporan' ? 'active' : ''; ?>" href="<?= site_url('Laporan'); ?>">
				<i class="bi bi-printer"></i><span>Laporan Inventaris</span>
			</a>
		</nav>
		<div class="sidebar-footer">
			<?php
			$nama_sidebar = $this->session->userdata('nama_lengkap');
			$initial_sidebar = strtoupper(substr(trim((string) $nama_sidebar), 0, 1));
			?>
			<div class="user-avatar"><?= html_escape($initial_sidebar); ?></div>
			<div><strong><?= html_escape($nama_sidebar); ?></strong><span>Administrator</span></div>
		</div>
	</aside>

	<div class="app-main">
		<header class="topbar">
			<div class="topbar-left">
				<button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle navigation"><i class="bi bi-list"></i></button>
				<div>
					<div class="breadcrumb-line"><?= isset($page_title) ? html_escape($page_title) : 'Dashboard'; ?></div>
					<div class="topbar-date"><i class="bi bi-calendar3"></i> <?= date('l, d F Y'); ?></div>
				</div>
			</div>
			<div class="topbar-actions">
				<?php
				$nama_header = $this->session->userdata('nama_lengkap');
				$initial_header = strtoupper(substr(trim((string) $nama_header), 0, 1));
				?>
				<div class="dropdown">
					<button class="btn topbar-profile dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<div class="profile-avatar"><?= html_escape($initial_header); ?></div>
						<div class="text-left"><strong><?= html_escape($nama_header); ?></strong><span>Administrator</span></div>
					</button>
					<div class="dropdown-menu dropdown-menu-right">
						<span class="dropdown-item-text text-muted">Profil Saya</span>
						<div class="dropdown-divider"></div>
						<a class="dropdown-item text-danger" href="<?= site_url('Auth/logout'); ?>"><i class="bi bi-box-arrow-right mr-2"></i>Logout</a>
					</div>
				</div>
			</div>
		</header>
		<main class="main-content">
