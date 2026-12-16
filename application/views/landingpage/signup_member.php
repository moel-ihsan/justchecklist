<?php $this->load->view('templates/auth_head', array('page_title' => 'Daftar Anggota - JustCheckList')); ?>

<body class="login-page sidebar-collapse">
	<header>
		<nav class="navbar navbar-expand-lg bg-primary fixed-top navbar-transparent" color-on-scroll="400" aria-label="Navigasi utama">
			<div class="container">
				<div class="navbar-translate">
					<a class="navbar-brand" href="<?= base_url('landing'); ?>" rel="tooltip" title="Halaman Utama" data-placement="bottom">
						JUST CHECK LIST
					</a>
				</div>
			</div>
		</nav>
	</header>

	<div class="page-header clear-filter" filter-color="orange">
		<div class="page-header-image jcl-hero-bg--signup"></div>
		<main class="content">
			<div class="container">
				<div class="col-md-4 ml-auto mr-auto">
					<div class="card card-login card-plain">
						<form class="form" method="post" action="<?= base_url('landing/dosignup_user'); ?>">
							<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
							<div class="card-header text-center">
								<div class="logo-container mb-1 jcl-logo-container">
									<img src="<?= base_url('assets/brand/logo/logo-full-dark.svg'); ?>" alt="Logo JustCheckList">
								</div>
							</div>
							<div class="card-body">
								<div class="input-group no-border input-lg">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<i class="now-ui-icons users_circle-08" aria-hidden="true"></i>
										</span>
									</div>
									<label for="member-nama" class="sr-only">Nama</label>
									<input type="text" id="member-nama" class="form-control" name="nama" placeholder="Nama..." value="<?= set_value('nama'); ?>" required>
								</div>
								<?= form_error('nama', '<small class="text-danger d-block mb-2 pl-3">', '</small>'); ?>

								<div class="input-group no-border input-lg">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<i class="now-ui-icons ui-1_email-85" aria-hidden="true"></i>
										</span>
									</div>
									<label for="member-email" class="sr-only">Email</label>
									<input type="email" id="member-email" placeholder="Email..." name="email" class="form-control" value="<?= set_value('email'); ?>" required>
								</div>
								<?= form_error('email', '<small class="text-danger d-block mb-2 pl-3">', '</small>'); ?>

								<div class="input-group no-border input-lg">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<i class="now-ui-icons location_pin" aria-hidden="true"></i>
										</span>
									</div>
									<label for="member-alamat" class="sr-only">Alamat</label>
									<input type="text" id="member-alamat" placeholder="Alamat..." name="alamat" class="form-control" value="<?= set_value('alamat'); ?>" required>
								</div>
								<?= form_error('alamat', '<small class="text-danger d-block mb-2 pl-3">', '</small>'); ?>

								<div class="input-group no-border input-lg">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<i class="now-ui-icons tech_mobile" aria-hidden="true"></i>
										</span>
									</div>
									<label for="member-nohp" class="sr-only">Nomor HP/Telp</label>
									<input type="tel" id="member-nohp" placeholder="Nomor HP/Telp..." name="nohp" class="form-control" value="<?= set_value('nohp'); ?>" maxlength="12" required>
								</div>
								<?= form_error('nohp', '<small class="text-danger d-block mb-2 pl-3">', '</small>'); ?>

								<div class="input-group no-border input-lg">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<i class="now-ui-icons ui-1_lock-circle-open" aria-hidden="true"></i>
										</span>
									</div>
									<label for="member-password1" class="sr-only">Kata Sandi</label>
									<input type="password" id="member-password1" placeholder="Kata Sandi..." name="password1" class="form-control" required>
								</div>
								<?= form_error('password1', '<small class="text-danger d-block mb-2 pl-3">', '</small>'); ?>

								<div class="input-group no-border input-lg">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<i class="now-ui-icons ui-1_lock-circle-open" aria-hidden="true"></i>
										</span>
									</div>
									<label for="member-password2" class="sr-only">Konfirmasi Kata Sandi</label>
									<input type="password" id="member-password2" placeholder="Konfirmasi Kata Sandi..." name="password2" class="form-control" required>
								</div>
								<?= form_error('password2', '<small class="text-danger d-block mb-2 pl-3">', '</small>'); ?>

								<div class="input-group no-border input-lg">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<i class="now-ui-icons objects_key-25" aria-hidden="true"></i>
										</span>
									</div>
									<label for="id_kapal" class="sr-only">ID Kapal</label>
									<input type="number" name="id_kapal" id="id_kapal" placeholder="ID Kapal..." class="form-control" value="<?= set_value('id_kapal'); ?>" required>
								</div>
								<?= form_error('id_kapal', '<small class="text-danger d-block mb-2 pl-3">', '</small>'); ?>
							</div>
							<div class="card-footer text-center">
								<button type="submit" class="btn btn-primary btn-round btn-lg btn-block">Daftar</button>
								<div class="pull-center">
									<p class="jcl-tagline">Daftar sebagai anggota</p>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</main>
<?php $this->load->view('templates/auth_footer'); ?>
