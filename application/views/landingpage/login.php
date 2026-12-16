<?php $this->load->view('templates/auth_head', array('page_title' => 'Masuk - JustCheckList')); ?>

<body class="jcl-auth-page">
	<div class="jcl-auth-bg jcl-hero-bg--login" aria-hidden="true"></div>
	<header class="jcl-auth-nav">
		<nav class="navbar navbar-expand navbar-dark" aria-label="Navigasi utama">
			<div class="container px-0">
				<a class="jcl-auth-brand" href="<?= base_url('landing'); ?>">JustCheckList</a>
			</div>
		</nav>
	</header>

	<main class="jcl-auth-main">
		<section class="jcl-auth-card" aria-labelledby="login-heading">
			<img class="jcl-auth-logo" src="<?= base_url('assets/brand/logo/logo-full-dark.svg'); ?>" alt="Logo JustCheckList">
			<h1 id="login-heading" class="jcl-auth-heading">Masuk ke akun Anda</h1>
			<p class="jcl-auth-sub">Periksa daftar keberangkatan dan status armada hari ini</p>

			<?= $this->session->flashdata('message'); ?>

			<form method="post" action="<?= base_url('landing/login'); ?>">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

				<div class="jcl-auth-field">
					<label for="email" class="jcl-auth-label">Email</label>
					<div class="jcl-auth-input-wrap">
						<span class="jcl-auth-input-icon"><?= jcl_icon('mail', 16); ?></span>
						<input type="email" class="jcl-auth-input" id="email" name="email" placeholder="nama@email.com" value="<?= set_value('email'); ?>" autocomplete="email" required>
					</div>
					<?= form_error('email', '<small class="jcl-auth-error">', '</small>'); ?>
				</div>

				<div class="jcl-auth-field mb-4">
					<label for="password" class="jcl-auth-label">Kata sandi</label>
					<div class="jcl-auth-input-wrap">
						<span class="jcl-auth-input-icon"><?= jcl_icon('lock', 16); ?></span>
						<input type="password" class="jcl-auth-input" id="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
					</div>
					<?= form_error('password', '<small class="jcl-auth-error">', '</small>'); ?>
				</div>

				<button type="submit" class="btn btn-lg btn-block jcl-btn-auth-cta">Masuk</button>
			</form>

			<div class="jcl-auth-link-row">
				Belum terdaftar?
				<a href="<?= base_url('landing/signup_member'); ?>">Daftar Anggota</a>
				&middot;
				<a href="<?= base_url('landing/signup_admin'); ?>">Daftar Admin</a>
			</div>
		</section>
	</main>
<?php $this->load->view('templates/auth_footer'); ?>
