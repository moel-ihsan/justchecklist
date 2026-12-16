<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="utf-8" />
<?php $this->load->view('templates/brand_meta', array('page_title' => isset($page_title) ? $page_title : 'Dasbor Anggota - JustCheckList')); ?>
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<title><?= isset($page_title) ? html_escape($page_title) : 'Dasbor Anggota - JustCheckList'; ?></title>
	<meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
	<link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
	<link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
	<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
	<link href="<?= base_url('assets/css/bootstrap.min.css'); ?>" rel="stylesheet" />
	<link href="<?= base_url('assets/css/now-ui-kit.css?v=1.3.0'); ?>" rel="stylesheet" />
	<link href="<?= base_url('assets/demo/demo.css'); ?>" rel="stylesheet" />
	<link href="<?= base_url('assets/css/grafik.css'); ?>" rel="stylesheet">
	<link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
	<?php if (! empty($load_profil_css)) : ?>
		<link href="<?= base_url('assets/css/profil.css'); ?>" rel="stylesheet" />
	<?php endif; ?>
</head>

<body class="index-page sidebar-collapse">
	<header class="container">
		<nav class="navbar navbar-expand-lg bg-dark fixed-top navbar-dark" aria-label="Navigasi anggota">
			<div class="container-fluid">
				<div class="navbar-translate">
					<a class="navbar-brand jcl-navbar-brand" href="<?= base_url('home/welcome'); ?>" rel="tooltip" title="Halaman Selamat Datang" data-placement="bottom" aria-label="JustCheckList — Halaman Selamat Datang">
						<img src="<?= base_url('assets/brand/logo/logo-compact-dark.svg'); ?>" alt="JustCheckList">
					</a>
					<button class="navbar-toggler border-0" type="button" data-toggle="collapse" data-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Buka menu navigasi">
						<span class="navbar-toggler-bar top-bar"></span>
						<span class="navbar-toggler-bar middle-bar"></span>
						<span class="navbar-toggler-bar bottom-bar"></span>
					</button>
				</div>
				<div class="collapse navbar-collapse justify-content-end" id="navigation" data-nav-image="<?= base_url('assets/img/1.jpg'); ?>">
					<ul class="navbar-nav">
						<li class="nav-item">
							<a class="nav-link" href="<?= base_url('home'); ?>">
								<i class="now-ui-icons shopping_shop" aria-hidden="true"></i>
								<p>Beranda</p>
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="<?= base_url('home/member'); ?>">
								<i class="now-ui-icons business_badge" aria-hidden="true"></i>
								<p>Anggota</p>
							</a>
						</li>
						<li class="nav-item dropdown">
							<a href="#" class="nav-link dropdown-toggle" id="memberJadwalDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<i class="now-ui-icons tech_watch-time" aria-hidden="true"></i>
								<p>Jadwal</p>
							</a>
							<div class="dropdown-menu dropdown-menu-right" aria-labelledby="memberJadwalDropdown">
								<a class="dropdown-item" href="<?= base_url('home/berangkat'); ?>">
									<i class="now-ui-icons files_box" aria-hidden="true"></i> Keberangkatan
								</a>
								<a class="dropdown-item" href="<?= base_url('home/tiba'); ?>">
									<i class="now-ui-icons location_pin" aria-hidden="true"></i> Tiba
								</a>
							</div>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="<?= base_url('home/history'); ?>">
								<i class="now-ui-icons education_agenda-bookmark" aria-hidden="true"></i>
								<p>Riwayat</p>
							</a>
						</li>
						<li class="nav-item dropdown">
							<a href="#" class="nav-link dropdown-toggle" id="memberProfileDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Menu profil <?= html_escape($user['nama']); ?>">
								<img class="rounded-circle" src="<?= base_url('assets/profil/' . html_escape($user['gambar'])); ?>" width="30" height="30" alt="Foto profil <?= html_escape($user['nama']); ?>">
							</a>
							<div class="dropdown-menu dropdown-menu-right" aria-labelledby="memberProfileDropdown">
								<span class="dropdown-item font-weight-bold"><?= html_escape($user['nama']); ?></span>
								<a class="dropdown-item" href="<?= base_url('home/cek_profile'); ?>">
									<i class="now-ui-icons users_single-02" aria-hidden="true"></i> Lihat Profil
								</a>
								<a class="dropdown-item" href="<?= base_url('landing/logout'); ?>">
									<i class="now-ui-icons sport_user-run" aria-hidden="true"></i> Keluar
								</a>
							</div>
						</li>
					</ul>
				</div>
			</div>
		</nav>
	</header>
	<main>
