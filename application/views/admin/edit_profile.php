<div class="jcl-page">
	<?= $this->session->flashdata('message'); ?>

	<div class="jcl-page-head">
		<div>
			<h1 class="jcl-page-title">Ubah Profil Admin</h1>
			<p class="jcl-page-subtitle">Perbarui biodata, kata sandi, atau foto profil Anda.</p>
		</div>
		<div class="jcl-page-actions">
			<a href="<?= base_url('admin/cek_profile'); ?>" class="btn btn-secondary">
				<?= jcl_icon('arrow-left', 16); ?>
				<span>Kembali</span>
			</a>
		</div>
	</div>

	<form method="post" action="<?= base_url('admin/edit_profile'); ?>" enctype="multipart/form-data">
		<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
		<div class="row">
			<div class="col-lg-8 mb-4 mb-lg-0">
				<div class="jcl-card">
					<div class="jcl-card-header">
						<h2 class="jcl-card-title">Informasi Akun</h2>
					</div>
					<div class="jcl-card-body">
						<div class="row">
							<div class="col-sm-4">
								<div class="form-group">
									<label for="admin-id-pelabuhan" class="jcl-field-label">ID Pelabuhan</label>
									<input type="text" id="admin-id-pelabuhan" class="form-control jcl-mono" disabled value="<?= html_escape($user['id_pelabuhan']); ?>">
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label for="admin-pelabuhan" class="jcl-field-label">Pelabuhan</label>
									<input type="text" id="admin-pelabuhan" class="form-control" value="<?= html_escape($user['pelabuhan']); ?>" readonly>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label for="admin-nama" class="jcl-field-label">Nama</label>
									<input id="admin-nama" name="nama" type="text" class="form-control" placeholder="Nama lengkap" value="<?= set_value('nama', $user['nama']); ?>" required>
									<?= form_error('nama', '<small class="text-danger">', '</small>'); ?>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-sm-4">
								<div class="form-group">
									<label for="admin-email" class="jcl-field-label">Email</label>
									<input id="admin-email" name="email" type="email" class="form-control" value="<?= html_escape($user['email']); ?>" readonly>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label for="admin-status" class="jcl-field-label">Status</label>
									<select id="admin-status" name="status" class="form-control jcl-select" required>
										<?= jcl_select_options(jcl_ref_options('jcl_ref_status'), set_value('status', $user['status']), 'Pilih status'); ?>
									</select>
									<?= form_error('status', '<small class="text-danger">', '</small>'); ?>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label for="admin-agama" class="jcl-field-label">Agama</label>
									<select id="admin-agama" name="agama" class="form-control jcl-select" required>
										<?= jcl_select_options(jcl_ref_options('jcl_ref_agama'), set_value('agama', $user['agama']), 'Pilih agama'); ?>
									</select>
									<?= form_error('agama', '<small class="text-danger">', '</small>'); ?>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-sm-6">
								<div class="form-group">
									<label for="admin-password" class="jcl-field-label">Kata Sandi Baru</label>
									<input id="admin-password" type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah" autocomplete="new-password">
									<?= form_error('password', '<small class="text-danger">', '</small>'); ?>
								</div>
							</div>
							<div class="col-sm-6">
								<div class="form-group">
									<label for="admin-password1" class="jcl-field-label">Konfirmasi Kata Sandi</label>
									<input id="admin-password1" type="password" name="password1" class="form-control" placeholder="Ulangi kata sandi baru" autocomplete="new-password">
									<?= form_error('password1', '<small class="text-danger">', '</small>'); ?>
								</div>
							</div>
						</div>

						<div class="form-group">
							<label for="admin-alamat" class="jcl-field-label">Alamat</label>
							<input id="admin-alamat" type="text" class="form-control" name="alamat" placeholder="Alamat lengkap" value="<?= set_value('alamat', $user['alamat']); ?>" required>
							<?= form_error('alamat', '<small class="text-danger">', '</small>'); ?>
						</div>

						<div class="row">
							<div class="col-sm-4">
								<div class="form-group">
									<label for="admin-negara" class="jcl-field-label">Negara</label>
									<select id="admin-negara" class="form-control jcl-select" name="negara" required>
										<?= jcl_select_options(jcl_ref_options('jcl_ref_negara'), set_value('negara', $user['negara']), 'Pilih negara'); ?>
									</select>
									<?= form_error('negara', '<small class="text-danger">', '</small>'); ?>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label for="admin-nohp" class="jcl-field-label">No. HP/Telp</label>
									<input id="admin-nohp" type="tel" class="form-control jcl-mono" name="no_hp" placeholder="08xxxxxxxxxx" value="<?= set_value('no_hp', jcl_input_value($user['no_hp'])); ?>" maxlength="12" required>
									<?= form_error('no_hp', '<small class="text-danger">', '</small>'); ?>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label for="admin-kodepos" class="jcl-field-label">Kode Pos</label>
									<input id="admin-kodepos" type="number" class="form-control jcl-mono" name="kode_pos" placeholder="5 digit" value="<?= set_value('kode_pos', jcl_input_value($user['kode_pos'])); ?>">
								</div>
							</div>
						</div>

						<div class="form-group">
							<span class="jcl-field-label">Foto Profil</span>
							<div class="jcl-file-picker">
								<input type="file" name="foto" id="adminFotoProfil" class="d-none js-image-upload" data-preview-target="adminAvatarPreview" data-filename-target="adminFileName" accept="image/png,image/jpeg,image/gif">
								<label for="adminFotoProfil" class="btn btn-sm btn-secondary jcl-file-picker-btn">
									<?= jcl_icon('upload', 15); ?>
									<span>Pilih Foto</span>
								</label>
								<span id="adminFileName" class="jcl-file-picker-name">Belum ada berkas dipilih (JPG, PNG, atau GIF, maks. 2 MB)</span>
							</div>
						</div>

						<div class="form-group mb-0">
							<label for="admin-deskripsi" class="jcl-field-label">Deskripsi</label>
							<textarea id="admin-deskripsi" rows="3" name="deskripsi" class="form-control" placeholder="Deskripsi singkat"><?= set_value('deskripsi', jcl_input_value($user['deskripsi'])); ?></textarea>
						</div>
					</div>
				</div>
			</div>

			<div class="col-lg-4">
				<aside class="jcl-profile-card">
					<div class="jcl-profile-band" aria-hidden="true"></div>
					<div class="jcl-profile-summary">
						<img id="adminAvatarPreview" class="jcl-profile-avatar" src="<?= base_url('assets/profil/' . html_escape($user['gambar'])); ?>" alt="Foto <?= html_escape($user['nama']); ?>">
						<h2 class="jcl-profile-name"><?= html_escape($user['nama']); ?></h2>
						<p class="jcl-profile-role">Admin Pelabuhan <?= html_escape($user['pelabuhan']); ?></p>
						<button type="submit" class="btn btn-primary btn-block mb-2">Simpan Perubahan</button>
						<a href="<?= base_url('admin/cek_profile'); ?>" class="btn btn-secondary btn-block">Batal</a>
					</div>
				</aside>
			</div>
		</div>
	</form>
</div>
