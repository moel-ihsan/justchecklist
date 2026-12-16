<div class="container-fluid p-5 mt-5">
	<?= $this->session->flashdata('message'); ?>
	<div class="user-profle">
		<form method="post" action="<?= base_url('admin/edit_profile'); ?>" enctype="multipart/form-data">
			<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
			<div class="row">
				<div class="col-md-8">
					<div class="card">
						<div class="card-header text-primary">
							<h5 class="title">Ubah Profil</h5>
						</div>
						<div class="card-body p-3">
							<div class="row">
								<div class="col-md-5 pr-1">
									<div class="form-group">
										<label for="admin-id-pelabuhan" class="jcl-field-label">ID Pelabuhan</label>
										<input type="text" id="admin-id-pelabuhan" class="form-control" disabled value="<?= html_escape($user['id_pelabuhan']); ?>">
									</div>
								</div>
								<div class="col-md-3 pr-1">
									<div class="form-group">
										<label for="admin-pelabuhan" class="jcl-field-label">Pelabuhan</label>
										<input type="text" id="admin-pelabuhan" class="form-control" value="<?= html_escape($user['pelabuhan']); ?>" readonly>
									</div>
								</div>
								<div class="col-md-4 pr-1">
									<div class="form-group">
										<label for="admin-nama" class="jcl-field-label">Nama</label>
										<input id="admin-nama" name="nama" type="text" class="form-control" placeholder="Nama" value="<?= set_value('nama', $user['nama']); ?>" required>
										<?= form_error('nama', '<small class="text-danger">', '</small>'); ?>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-5 pr-1">
									<div class="form-group">
										<label for="admin-email" class="jcl-field-label">Email</label>
										<input id="admin-email" name="email" type="email" class="form-control" value="<?= html_escape($user['email']); ?>" readonly>
									</div>
								</div>
								<div class="col-md-3 pr-1">
									<div class="form-group">
										<label for="admin-status" class="jcl-field-label">Status</label>
										<input id="admin-status" name="status" type="text" class="form-control" placeholder="Status" value="<?= set_value('status', $user['status']); ?>" required>
										<?= form_error('status', '<small class="text-danger">', '</small>'); ?>
									</div>
								</div>
								<div class="col-md-4 pr-1">
									<div class="form-group">
										<label for="admin-agama" class="jcl-field-label">Agama</label>
										<input id="admin-agama" type="text" name="agama" class="form-control" placeholder="Agama" value="<?= set_value('agama', $user['agama']); ?>" required>
										<?= form_error('agama', '<small class="text-danger">', '</small>'); ?>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-6 pr-1">
									<div class="form-group">
										<label for="admin-password" class="jcl-field-label">Kata Sandi</label>
										<input id="admin-password" type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
										<?= form_error('password', '<small class="text-danger">', '</small>'); ?>
									</div>
								</div>
								<div class="col-md-6 pr-1">
									<div class="form-group">
										<label for="admin-password1" class="jcl-field-label">Konfirmasi Kata Sandi</label>
										<input id="admin-password1" type="password" name="password1" class="form-control" placeholder="Konfirmasi Kata Sandi">
										<?= form_error('password1', '<small class="text-danger">', '</small>'); ?>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12 pr-1">
									<div class="form-group">
										<label for="admin-alamat" class="jcl-field-label">Alamat</label>
										<input id="admin-alamat" type="text" class="form-control" name="alamat" placeholder="Alamat Rumah" value="<?= set_value('alamat', $user['alamat']); ?>" required>
										<?= form_error('alamat', '<small class="text-danger">', '</small>'); ?>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4 pr-1">
									<div class="form-group">
										<label for="admin-negara" class="jcl-field-label">Negara</label>
										<input id="admin-negara" type="text" class="form-control" name="negara" placeholder="Negara" value="<?= set_value('negara', $user['negara']); ?>" required>
										<?= form_error('negara', '<small class="text-danger">', '</small>'); ?>
									</div>
								</div>
								<div class="col-md-4 pr-1">
									<div class="form-group">
										<label for="admin-nohp" class="jcl-field-label">No. HP/Telp</label>
										<input id="admin-nohp" type="tel" class="form-control" name="no_hp" placeholder="No. HP/Telp" value="<?= set_value('no_hp', $user['no_hp']); ?>" maxlength="12" required>
										<?= form_error('no_hp', '<small class="text-danger">', '</small>'); ?>
									</div>
								</div>
								<div class="col-md-4 pr-1">
									<div class="form-group">
										<label for="admin-kodepos" class="jcl-field-label">Kode Pos</label>
										<input id="admin-kodepos" type="number" class="form-control" name="kode_pos" placeholder="Kode pos (5 digit)" value="<?= set_value('kode_pos', $user['kode_pos']); ?>">
									</div>
								</div>
							</div>
							<div class="row col pr-1">
								<label for="adminFotoProfil" class="jcl-field-label">Foto Profil</label>
							</div>
							<div class="row col pr-1 mb-3">
								<div class="input-group form-control">
									<div class="custom-file">
										<input type="file" name="foto" class="custom-file-input" id="adminFotoProfil" accept="image/png,image/jpeg,image/gif">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12">
									<div class="form-group">
										<label for="admin-deskripsi" class="jcl-field-label">Deskripsi</label>
										<textarea id="admin-deskripsi" rows="4" cols="80" name="deskripsi" class="form-control" placeholder="Ceritakan deskripsimu"><?= set_value('deskripsi', $user['deskripsi']); ?></textarea>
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
								<div class="form-group shadow-none">
									<img class="avatar border-gray rounded-circle" src="<?= base_url('assets/profil/' . html_escape($user['gambar'])); ?>" alt="Foto <?= html_escape($user['nama']); ?>">
									<h5 class="title text-primary"><?= html_escape($user['nama']); ?></h5>
								</div>
								<div>
									<button type="submit" class="btn btn-success">Simpan</button>
									<a href="<?= base_url('admin/cek_profile'); ?>" class="btn btn-danger">Batal</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</form>
	</div>
</div>
