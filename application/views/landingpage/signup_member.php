<?php $this->load->view('templates/auth_head', array('page_title' => 'Daftar Anggota - JustCheckList')); ?>

<body class="jcl-auth-page">
	<div class="jcl-auth-bg jcl-hero-bg--signup" aria-hidden="true"></div>
	<header class="jcl-auth-nav">
		<nav class="navbar navbar-expand navbar-dark" aria-label="Navigasi utama">
			<div class="container px-0">
				<a class="jcl-auth-brand" href="<?= base_url('landing'); ?>">JustCheckList</a>
			</div>
		</nav>
	</header>

	<main class="jcl-auth-main">
		<section class="jcl-auth-card jcl-auth-card--wide" aria-labelledby="signup-member-heading">
			<img class="jcl-auth-logo" src="<?= base_url('assets/brand/logo/logo-full-dark.svg'); ?>" alt="Logo JustCheckList">
			<h1 id="signup-member-heading" class="jcl-auth-heading">Daftar sebagai Anggota Kapal</h1>
			<p class="jcl-auth-sub">Buat akun nakhoda atau pemilik kapal untuk mengajukan jadwal berlayar</p>

			<form method="post" action="<?= base_url('landing/dosignup_user'); ?>">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

				<div class="jcl-auth-field">
					<label for="member-nama" class="jcl-auth-label">Nama lengkap</label>
					<div class="jcl-auth-input-wrap">
						<span class="jcl-auth-input-icon"><?= jcl_icon('user', 16); ?></span>
						<input type="text" id="member-nama" class="jcl-auth-input" name="nama" placeholder="Nama lengkap" value="<?= set_value('nama'); ?>" autocomplete="name" required>
					</div>
					<?= form_error('nama', '<small class="jcl-auth-error">', '</small>'); ?>
				</div>

				<div class="jcl-auth-field">
					<label for="member-email" class="jcl-auth-label">Email</label>
					<div class="jcl-auth-input-wrap">
						<span class="jcl-auth-input-icon"><?= jcl_icon('mail', 16); ?></span>
						<input type="email" id="member-email" class="jcl-auth-input" name="email" placeholder="nama@email.com" value="<?= set_value('email'); ?>" autocomplete="email" required>
					</div>
					<?= form_error('email', '<small class="jcl-auth-error">', '</small>'); ?>
				</div>

				<div class="jcl-auth-field">
					<label for="member-alamat" class="jcl-auth-label">Alamat</label>
					<div class="jcl-auth-input-wrap">
						<span class="jcl-auth-input-icon"><?= jcl_icon('map-pin', 16); ?></span>
						<input type="text" id="member-alamat" class="jcl-auth-input" name="alamat" placeholder="Alamat domisili" value="<?= set_value('alamat'); ?>" autocomplete="street-address" required>
					</div>
					<?= form_error('alamat', '<small class="jcl-auth-error">', '</small>'); ?>
				</div>

				<div class="row">
					<div class="col-sm-6">
						<div class="jcl-auth-field">
							<label for="member-nohp" class="jcl-auth-label">No. HP/Telp</label>
							<div class="jcl-auth-input-wrap">
								<span class="jcl-auth-input-icon"><?= jcl_icon('phone', 16); ?></span>
								<input type="tel" id="member-nohp" class="jcl-auth-input" name="nohp" placeholder="08xxxxxxxxxx" value="<?= set_value('nohp'); ?>" maxlength="12" autocomplete="tel" required>
							</div>
							<?= form_error('nohp', '<small class="jcl-auth-error">', '</small>'); ?>
						</div>
					</div>
					<div class="col-sm-6">
						<div class="jcl-auth-field">
							<label for="id_kapal" class="jcl-auth-label">ID Kapal</label>
							<div class="jcl-auth-input-wrap">
								<span class="jcl-auth-input-icon"><?= jcl_icon('key', 16); ?></span>
								<input type="number" id="id_kapal" class="jcl-auth-input jcl-mono" name="id_kapal" placeholder="Nomor ID kapal" value="<?= set_value('id_kapal'); ?>" required>
							</div>
							<?= form_error('id_kapal', '<small class="jcl-auth-error">', '</small>'); ?>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-sm-6">
						<div class="jcl-auth-field">
							<label for="member-password1" class="jcl-auth-label">Kata sandi</label>
							<div class="jcl-auth-input-wrap">
								<span class="jcl-auth-input-icon"><?= jcl_icon('lock', 16); ?></span>
								<input type="password" id="member-password1" class="jcl-auth-input" name="password1" placeholder="Minimal 4 karakter" autocomplete="new-password" required>
							</div>
							<?= form_error('password1', '<small class="jcl-auth-error">', '</small>'); ?>
						</div>
					</div>
					<div class="col-sm-6">
						<div class="jcl-auth-field mb-4">
							<label for="member-password2" class="jcl-auth-label">Konfirmasi kata sandi</label>
							<div class="jcl-auth-input-wrap">
								<span class="jcl-auth-input-icon"><?= jcl_icon('lock', 16); ?></span>
								<input type="password" id="member-password2" class="jcl-auth-input" name="password2" placeholder="Ulangi kata sandi" autocomplete="new-password" required>
							</div>
							<?= form_error('password2', '<small class="jcl-auth-error">', '</small>'); ?>
						</div>
					</div>
				</div>

				<button type="submit" class="btn btn-lg btn-block jcl-btn-auth-cta">Daftar Anggota</button>
			</form>

			<div class="jcl-auth-link-row">
				Sudah memiliki akun? <a href="<?= base_url('landing/login'); ?>">Masuk</a>
			</div>
		</section>
	</main>
<?php $this->load->view('templates/auth_footer'); ?>
