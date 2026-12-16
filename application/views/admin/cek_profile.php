<div class="jcl-page">
	<?= $this->session->flashdata('message'); ?>

	<div class="jcl-page-head">
		<div>
			<h1 class="jcl-page-title">Profil Saya</h1>
			<p class="jcl-page-subtitle">Informasi akun dan identitas pelabuhan admin.</p>
		</div>
		<div class="jcl-page-actions">
			<a href="<?= base_url('admin/edit_profile'); ?>" class="btn btn-primary">
				<?= jcl_icon('pencil', 16); ?>
				<span>Ubah Profil</span>
			</a>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-8 mb-4 mb-lg-0">
			<section class="jcl-card" aria-labelledby="admin-profile-info-title">
				<div class="jcl-card-header">
					<h2 id="admin-profile-info-title" class="jcl-card-title">Detail Identitas</h2>
				</div>
				<div class="jcl-card-body">
					<div class="row">
						<div class="col-sm-4">
							<span class="jcl-dl-label">ID Pelabuhan</span>
							<p class="jcl-dl-value jcl-mono"><?= html_escape($user['id_pelabuhan']); ?></p>
						</div>
						<div class="col-sm-4">
							<span class="jcl-dl-label">Pelabuhan</span>
							<p class="jcl-dl-value"><?= html_escape($user['pelabuhan']); ?></p>
						</div>
						<div class="col-sm-4">
							<span class="jcl-dl-label">Nama</span>
							<p class="jcl-dl-value"><?= html_escape($user['nama']); ?></p>
						</div>
						<div class="col-sm-4">
							<span class="jcl-dl-label">Email</span>
							<p class="jcl-dl-value"><?= html_escape($user['email']); ?></p>
						</div>
						<div class="col-sm-4">
							<span class="jcl-dl-label">Status</span>
							<p class="jcl-dl-value"><?= jcl_field_value($user['status']); ?></p>
						</div>
						<div class="col-sm-4">
							<span class="jcl-dl-label">Agama</span>
							<p class="jcl-dl-value"><?= jcl_field_value($user['agama']); ?></p>
						</div>
						<div class="col-12">
							<span class="jcl-dl-label">Alamat</span>
							<p class="jcl-dl-value"><?= jcl_field_value($user['alamat']); ?></p>
						</div>
						<div class="col-sm-4">
							<span class="jcl-dl-label">Negara</span>
							<p class="jcl-dl-value"><?= jcl_field_value($user['negara']); ?></p>
						</div>
						<div class="col-sm-4">
							<span class="jcl-dl-label">No. HP/Telp</span>
							<p class="jcl-dl-value jcl-mono"><?= jcl_field_value($user['no_hp']); ?></p>
						</div>
						<div class="col-sm-4">
							<span class="jcl-dl-label">Kode Pos</span>
							<p class="jcl-dl-value jcl-mono"><?= jcl_field_value($user['kode_pos']); ?></p>
						</div>
						<div class="col-12">
							<span class="jcl-dl-label">Deskripsi</span>
							<p class="jcl-dl-value mb-0"><?= jcl_field_value($user['deskripsi']); ?></p>
						</div>
					</div>
				</div>
			</section>
		</div>

		<div class="col-lg-4">
			<aside class="jcl-profile-card">
				<div class="jcl-profile-band" aria-hidden="true"></div>
				<div class="jcl-profile-summary">
					<img class="jcl-profile-avatar" src="<?= base_url('assets/profil/' . html_escape($user['gambar'])); ?>" alt="Foto <?= html_escape($user['nama']); ?>">
					<h2 class="jcl-profile-name"><?= html_escape($user['nama']); ?></h2>
					<p class="jcl-profile-role">Admin Pelabuhan <?= html_escape($user['pelabuhan']); ?></p>
					<a href="<?= base_url('admin/edit_profile'); ?>" class="btn btn-secondary btn-block">
						<?= jcl_icon('pencil', 16); ?>
						<span>Ubah Profil</span>
					</a>
				</div>
			</aside>
		</div>
	</div>
</div>
