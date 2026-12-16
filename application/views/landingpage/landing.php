<?php
// Public landing page view
$this->load->view('templates/auth_head', array('page_title' => 'JustCheckList - Sistem Checklist Kapal'));
?>

<body class="jcl-auth-page">
	<div class="jcl-auth-bg jcl-hero-bg--landing" aria-hidden="true"></div>
	<header class="jcl-auth-nav">
		<nav class="navbar navbar-expand navbar-dark" aria-label="Navigasi utama">
			<div class="container px-0">
				<a class="jcl-auth-brand" href="<?= base_url('landing'); ?>">JustCheckList</a>
				<ul class="navbar-nav ml-auto">
					<li class="nav-item dropdown">
						<a href="#" class="nav-link dropdown-toggle" id="navbarDaftarMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							<?= jcl_icon('user-plus', 16); ?>
							<span>Daftar</span>
						</a>
						<div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDaftarMenu">
							<a class="dropdown-item" href="<?= base_url('landing/signup_admin'); ?>">
								<?= jcl_icon('shield', 16); ?>
								<span>Daftar Admin Pelabuhan</span>
							</a>
							<a class="dropdown-item" href="<?= base_url('landing/signup_member'); ?>">
								<?= jcl_icon('user', 16); ?>
								<span>Daftar Anggota Kapal</span>
							</a>
						</div>
					</li>
				</ul>
			</div>
		</nav>
	</header>

	<main class="jcl-auth-main">
		<section class="jcl-auth-card text-center" aria-labelledby="landing-heading">
			<img class="jcl-auth-logo" src="<?= base_url('assets/brand/logo/logo-full-dark.svg'); ?>" alt="Logo JustCheckList">
			<h1 id="landing-heading" class="jcl-auth-heading">Catatan keberangkatan kapal perikanan</h1>
			<p class="jcl-auth-sub">Catat daftar kru, verifikasi izin berlayar, dan pantau ketepatan waktu tiba armada di pelabuhan.</p>
			<?= $this->session->flashdata('message'); ?>
			<a href="<?= base_url('landing/login'); ?>" class="btn btn-lg btn-block jcl-btn-auth-cta">
				<?= jcl_icon('log-in', 18); ?>
				<span>Masuk ke Aplikasi</span>
			</a>
			<div class="jcl-auth-link-row">
				Belum memiliki akun?
				<a href="<?= base_url('landing/signup_member'); ?>">Daftar Anggota</a>
				atau
				<a href="<?= base_url('landing/signup_admin'); ?>">Daftar Admin</a>
			</div>
		</section>
	</main>
<?php $this->load->view('templates/auth_footer'); ?>
