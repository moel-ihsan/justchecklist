<?php $this->load->view('templates/auth_head', array('page_title' => 'Masuk - JustCheckList')); ?>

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
		<div class="page-header-image jcl-hero-bg--login"></div>
		<main class="content">
			<div class="container">
				<div class="col-md-4 ml-auto mr-auto">
					<div class="card card-login card-plain">
						<form class="form" method="post" action="<?= base_url('landing/login'); ?>">
							<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
							<div class="card-header text-center">
								<div class="logo-container mb-1 jcl-logo-container">
									<img src="<?= base_url('assets/brand/logo/logo-full-dark.svg'); ?>" alt="Logo JustCheckList">
								</div>
							</div>
							<div class="card-body">
								<?= $this->session->flashdata('message'); ?>
								<div class="input-group no-border input-lg">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<i class="now-ui-icons ui-1_email-85" aria-hidden="true"></i>
										</span>
									</div>
									<label for="email" class="sr-only">Email</label>
									<input type="email" class="form-control" id="email" name="email" placeholder="Email..." value="<?= set_value('email'); ?>" autocomplete="email" required>
								</div>
								<?= form_error('email', '<small class="text-danger d-block mb-2 pl-3">', '</small>'); ?>

								<div class="input-group no-border input-lg">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<i class="now-ui-icons ui-1_lock-circle-open" aria-hidden="true"></i>
										</span>
									</div>
									<label for="password" class="sr-only">Kata Sandi</label>
									<input type="password" id="password" name="password" placeholder="Kata Sandi..." class="form-control" autocomplete="current-password" required>
								</div>
								<?= form_error('password', '<small class="text-danger d-block mb-2 pl-3">', '</small>'); ?>
							</div>
							<div class="card-footer text-center">
								<button type="submit" class="btn btn-primary btn-round btn-lg btn-block">Masuk</button>
								<div class="pull-center">
									<p class="jcl-tagline">Periksa daftar keberangkatan kapal hari ini</p>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</main>
<?php $this->load->view('templates/auth_footer'); ?>
