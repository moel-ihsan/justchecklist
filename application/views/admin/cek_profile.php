<div class="container-fluid p-5 mt-5">
	<?= $this->session->flashdata('message'); ?>
	<div class="user-profle">
		<div class="row">
			<div class="col-md-8">
				<div class="card">
					<div class="card-header pb-4 pt-4 text-info">
						<h5 class="title">Profil Saya</h5>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-md-4 pr-1">
								<div class="form-group">
									<h6>ID Pelabuhan</h6>
									<p class="profile-list"><?= html_escape($user['id_pelabuhan']); ?></p>
								</div>
							</div>
							<div class="col-md-4 pr-1">
								<div class="form-group">
									<h6>Pelabuhan</h6>
									<p class="profile-list"><?= html_escape($user['pelabuhan']); ?></p>
								</div>
							</div>
							<div class="col-md-4 pr-1">
								<div class="form-group">
									<h6>Nama</h6>
									<p class="profile-list"><?= html_escape($user['nama']); ?></p>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-4 pr-1">
								<div class="form-group">
									<h6>Email</h6>
									<p class="profile-list"><?= html_escape($user['email']); ?></p>
								</div>
							</div>
							<div class="col-md-4 pr-1">
								<div class="form-group">
									<h6>Status</h6>
									<p class="profile-list"><?= html_escape($user['status']); ?></p>
								</div>
							</div>
							<div class="col-md-4 pr-1">
								<div class="form-group">
									<h6>Agama</h6>
									<p class="profile-list"><?= html_escape($user['agama']); ?></p>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<h6>Alamat</h6>
									<p class="profile-list"><?= html_escape($user['alamat']); ?></p>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-4 pr-1">
								<div class="form-group">
									<h6>Negara</h6>
									<p class="profile-list"><?= html_escape($user['negara']); ?></p>
								</div>
							</div>
							<div class="col-md-4 pr-1">
								<div class="form-group">
									<h6>No. HP/Telp</h6>
									<p class="profile-list"><?= html_escape($user['no_hp']); ?></p>
								</div>
							</div>
							<div class="col-md-4 pr-1">
								<div class="form-group">
									<h6>Kode Pos</h6>
									<p class="profile-list"><?= html_escape($user['kode_pos']); ?></p>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<h6>Deskripsi</h6>
									<p class="profile-list"><?= html_escape($user['deskripsi']); ?></p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="card card-user">
					<div class="belakang">
						<img src="<?= base_url('assets/img/header.jpg'); ?>" alt="Banner profil">
					</div>
					<div class="card-body">
						<div class="author">
							<img class="avatar border-gray rounded-circle" src="<?= base_url('assets/profil/' . html_escape($user['gambar'])); ?>" alt="Foto <?= html_escape($user['nama']); ?>">
							<h5 class="title text-primary"><?= html_escape($user['nama']); ?></h5>
							<a href="<?= base_url('admin/edit_profile'); ?>" class="btn btn-warning">Ubah Profil</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
