<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="utf-8" />
<?php $this->load->view('templates/brand_meta', array('page_title' => isset($page_title) ? $page_title : 'Dasbor Admin - JustCheckList')); ?>
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title><?= isset($page_title) ? html_escape($page_title) : 'Dasbor Admin - JustCheckList'; ?></title>
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Sora:wght@500;600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet" />
	<link href="<?= base_url('assets/css/bootstrap.min.css'); ?>" rel="stylesheet" />
	<link href="<?= jcl_asset('assets/css/style.css'); ?>" rel="stylesheet" />
</head>

<body>
	<header>
		<nav class="navbar navbar-expand-lg navbar-dark fixed-top jcl-navbar jcl-nav-dark" aria-label="Navigasi admin">
			<div class="container-fluid">
				<a class="navbar-brand jcl-navbar-brand" href="<?= base_url('admin/welcome'); ?>" title="Halaman Selamat Datang" aria-label="JustCheckList, Halaman Selamat Datang">
					<img src="<?= base_url('assets/brand/logo/logo-compact-dark.svg'); ?>" alt="JustCheckList">
				</a>
				<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Buka menu navigasi">
					<?= jcl_icon('menu', 20); ?>
				</button>
				<div class="collapse navbar-collapse justify-content-end" id="navigation">
					<ul class="navbar-nav">
						<li class="nav-item">
							<a class="nav-link<?= jcl_nav_active_attrs('admin', array('', 'index')); ?>" href="<?= base_url('admin'); ?>">
								<?= jcl_icon('home', 17); ?>
								<span>Beranda</span>
							</a>
						</li>
						<li class="nav-item dropdown">
							<a href="#" class="nav-link dropdown-toggle<?= jcl_nav_active_attrs('admin', array('member', 'memberview')); ?>" id="adminAnggotaDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<?= jcl_icon('users', 17); ?>
								<span>Anggota</span>
							</a>
							<div class="dropdown-menu dropdown-menu-right" aria-labelledby="adminAnggotaDropdown">
								<a class="dropdown-item undang" href="#undangAnggota" data-toggle="modal">
									<?= jcl_icon('user-plus', 16); ?>
									<span>Undang Anggota</span>
								</a>
								<a class="dropdown-item" href="<?= base_url('admin/member'); ?>">
									<?= jcl_icon('users', 16); ?>
									<span>Daftar Anggota</span>
								</a>
							</div>
						</li>
						<li class="nav-item">
							<a class="nav-link<?= jcl_nav_active_attrs('admin', array('inbox', 'pesan')); ?>" href="<?= base_url('admin/inbox'); ?>">
								<?= jcl_icon('inbox', 17); ?>
								<span>Pesan Masuk</span>
								<?php if ($inbox > 0) : ?>
									<span class="jcl-nav-count" aria-label="<?= (int) $inbox; ?> pengajuan menunggu"><?= (int) $inbox; ?></span>
								<?php endif; ?>
							</a>
						</li>
						<li class="nav-item dropdown">
							<a href="#" class="nav-link dropdown-toggle<?= jcl_nav_active_attrs('admin', array('cek_profile', 'edit_profile')); ?>" id="adminProfileDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Menu profil <?= html_escape($user['nama']); ?>">
								<img class="jcl-nav-avatar" src="<?= base_url('assets/profil/' . html_escape($user['gambar'])); ?>" width="30" height="30" alt="Foto profil <?= html_escape($user['nama']); ?>">
							</a>
							<div class="dropdown-menu dropdown-menu-right" aria-labelledby="adminProfileDropdown">
								<span class="jcl-dropdown-user"><?= html_escape($user['nama']); ?></span>
								<a class="dropdown-item" href="<?= base_url('admin/cek_profile'); ?>">
									<?= jcl_icon('user', 16); ?>
									<span>Lihat Profil</span>
								</a>
								<a class="dropdown-item" href="<?= base_url('landing/logout'); ?>">
									<?= jcl_icon('log-out', 16); ?>
									<span>Keluar</span>
								</a>
							</div>
						</li>
					</ul>
				</div>
			</div>
		</nav>
	</header>
	<main>
