<?php $this->load->view('templates/auth_head', array('page_title' => 'Daftar Admin - JustCheckList')); ?>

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
						<form class="form" method="post" action="<?= base_url('landing/signup_admin'); ?>">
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
									<label for="admin-nama" class="sr-only">Nama</label>
									<input type="text" id="admin-nama" class="form-control" name="nama" placeholder="Nama..." value="<?= set_value('nama'); ?>" required>
								</div>
								<?= form_error('nama', '<small class="text-danger d-block mb-2 pl-3">', '</small>'); ?>

								<div class="input-group no-border input-lg">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<i class="now-ui-icons ui-1_email-85" aria-hidden="true"></i>
										</span>
									</div>
									<label for="admin-email" class="sr-only">Email</label>
									<input type="email" id="admin-email" placeholder="Email..." name="email" class="form-control" value="<?= set_value('email'); ?>" required>
								</div>
								<?= form_error('email', '<small class="text-danger d-block mb-2 pl-3">', '</small>'); ?>

								<div class="input-group no-border input-lg">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<i class="now-ui-icons location_pin" aria-hidden="true"></i>
										</span>
									</div>
									<label for="admin-alamat" class="sr-only">Alamat</label>
									<input type="text" id="admin-alamat" placeholder="Alamat..." name="alamat" class="form-control" value="<?= set_value('alamat'); ?>" required>
								</div>
								<?= form_error('alamat', '<small class="text-danger d-block mb-2 pl-3">', '</small>'); ?>

								<div class="input-group no-border input-lg">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<i class="now-ui-icons tech_mobile" aria-hidden="true"></i>
										</span>
									</div>
									<label for="admin-nohp" class="sr-only">Nomor HP/Telp</label>
									<input type="tel" id="admin-nohp" placeholder="Nomor HP/Telp..." name="nohp" class="form-control" value="<?= set_value('nohp'); ?>" maxlength="12" required>
								</div>
								<?= form_error('nohp', '<small class="text-danger d-block mb-2 pl-3">', '</small>'); ?>

								<div class="input-group no-border input-lg">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<i class="now-ui-icons ui-1_lock-circle-open" aria-hidden="true"></i>
										</span>
									</div>
									<label for="admin-password1" class="sr-only">Kata Sandi</label>
									<input type="password" id="admin-password1" placeholder="Kata Sandi..." class="form-control" name="password1" required>
								</div>
								<?= form_error('password1', '<small class="text-danger d-block mb-2 pl-3">', '</small>'); ?>

								<div class="input-group no-border input-lg">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<i class="now-ui-icons ui-1_lock-circle-open" aria-hidden="true"></i>
										</span>
									</div>
									<label for="admin-password2" class="sr-only">Konfirmasi Kata Sandi</label>
									<input type="password" id="admin-password2" placeholder="Konfirmasi Kata Sandi..." name="password2" class="form-control" required>
								</div>
								<?= form_error('password2', '<small class="text-danger d-block mb-2 pl-3">', '</small>'); ?>

								<div class="input-group no-border input-lg">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<i class="now-ui-icons business_bank" aria-hidden="true"></i>
										</span>
									</div>
									<label for="admin-pelabuhan" class="sr-only">Pelabuhan</label>
									<input type="text" id="admin-pelabuhan" placeholder="Pelabuhan..." class="form-control" name="pelabuhan" value="<?= set_value('pelabuhan'); ?>" required>
								</div>
								<?= form_error('pelabuhan', '<small class="text-danger d-block mb-2 pl-3">', '</small>'); ?>

								<div class="input-group no-border input-lg">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<i class="now-ui-icons business_bank" aria-hidden="true"></i>
										</span>
									</div>
									<label for="id_pelabuhan" class="sr-only">ID Pelabuhan</label>
									<input type="number" placeholder="ID Pelabuhan..." name="id_pelabuhan" id="id_pelabuhan" class="form-control" value="<?= set_value('id_pelabuhan'); ?>" required>
								</div>
								<?= form_error('id_pelabuhan', '<small class="text-danger d-block mb-2 pl-3">', '</small>'); ?>
							</div>
							<div class="card-footer text-center">
								<button type="submit" class="btn btn-primary btn-round btn-lg btn-block">Daftar</button>
								<div class="pull-center">
									<p class="jcl-tagline">Daftar sebagai admin</p>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</main>
<?php $this->load->view('templates/auth_footer'); ?>
