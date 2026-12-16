<?php $this->load->view('templates/auth_head', array('page_title' => 'JustCheckList — Sistem Checklist Kapal')); ?>

<body class="login-page sidebar-collapse">
	<header>
		<nav class="navbar navbar-expand-lg bg-primary fixed-top navbar-transparent" color-on-scroll="400" aria-label="Navigasi utama">
			<div class="container">
				<div class="navbar-translate">
					<a class="navbar-brand" href="<?= base_url('landing'); ?>" rel="tooltip" title="Halaman Utama" data-placement="bottom">
						JUST CHECK LIST
					</a>
					<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation"
						aria-controls="navigation" aria-expanded="false" aria-label="Buka menu navigasi">
						<span class="navbar-toggler-bar top-bar"></span>
						<span class="navbar-toggler-bar middle-bar"></span>
						<span class="navbar-toggler-bar bottom-bar"></span>
					</button>
				</div>
				<div class="collapse navbar-collapse justify-content-end" id="navigation"
					data-nav-image="<?= base_url('assets/img/1.jpg'); ?>">
					<ul class="navbar-nav">
						<li class="nav-item dropdown">
							<a href="#" class="nav-link dropdown-toggle" id="navbarDaftarMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<i class="fas fa-sign-in-alt jcl-nav-icon" aria-hidden="true"></i>
								<p class="jcl-nav-label">DAFTAR</p>
							</a>
							<div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDaftarMenu">
								<a class="dropdown-item" href="<?= base_url('landing/signup_admin'); ?>">
									<i class="fas fa-user-lock" aria-hidden="true"></i> Admin
								</a>
								<a class="dropdown-item" href="<?= base_url('landing/signup_member'); ?>">
									<i class="fas fa-user" aria-hidden="true"></i> Anggota
								</a>
							</div>
						</li>
					</ul>
				</div>
			</div>
		</nav>
	</header>

	<div class="page-header clear-filter" filter-color="orange">
		<div class="page-header-image jcl-hero-bg--landing"></div>
		<main class="content">
			<div class="container">
				<div class="col-md-4 ml-auto mr-auto">
					<div class="card card-login card-plain">
						<div class="card-header text-center">
							<div class="logo-container mb-1 jcl-logo-container">
								<img src="<?= base_url('assets/brand/logo/logo-full-dark.svg'); ?>" alt="Logo JustCheckList">
							</div>
						</div>
						<div class="card-body">
							<?= $this->session->flashdata('message'); ?>
							<div class="card-footer text-center">
								<a href="<?= base_url('landing/login'); ?>" class="btn btn-primary btn-round btn-lg btn-block">Masuk</a>
								<div class="pull-center">
									<p class="jcl-tagline">Periksa daftar keberangkatan kapal hari ini</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</main>
<?php $this->load->view('templates/auth_footer'); ?>
