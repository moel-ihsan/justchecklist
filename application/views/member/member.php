<div class="container-fluid p-5 mt-5 jcl-min-h-screen"<?= validation_errors() !== '' ? ' data-auto-open-modal="tambahAnggota"' : ''; ?>>
	<?= $this->session->flashdata('message'); ?>
	<div class="table-wrapper shadow-lg">
		<div class="table-title">
			<div class="row">
				<div class="col-sm-6">
					<h2>DAFTAR <b>ANGGOTA</b></h2>
				</div>
				<div class="col-sm-6">
					<button type="button" class="btn btn-success" data-toggle="modal" data-target="#tambahAnggota">
						<i class="material-icons" aria-hidden="true">&#xE147;</i> <span>Tambah Anggota</span>
					</button>
					<a class="btn btn-primary" href="<?= base_url('member/print'); ?>">
						<i class="material-icons" aria-hidden="true">&#xe8ad;</i> <span>Cetak Data</span>
					</a>
				</div>
			</div>
		</div>
		<div class="table-responsive">
			<table class="table table-striped table-hover">
				<thead>
					<tr>
						<th scope="col">No</th>
						<th scope="col">Foto</th>
						<th scope="col">Nama</th>
						<th scope="col">Email</th>
						<th scope="col">No. HP/Telp</th>
						<th scope="col">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($tb_member)) : ?>
						<tr>
							<td colspan="6" class="text-center text-muted py-4">Belum ada anggota kapal. Klik Tambah Anggota untuk menambahkan data ABK.</td>
						</tr>
					<?php else : ?>
						<?php $no = 1; ?>
						<?php foreach ($tb_member as $mbr) : ?>
							<tr>
								<td><?= $no++; ?></td>
								<td>
									<a href="#cekAnggota-<?= (int) $mbr['id']; ?>" data-toggle="modal" aria-label="Lihat profil <?= html_escape($mbr['nama']); ?>">
										<img class="avatar border-gray rounded-circle" src="<?= base_url('assets/foto/' . html_escape($mbr['foto'])); ?>" width="50" height="50" data-toggle="tooltip" title="Klik di sini untuk melihat profil" data-placement="top" alt="Foto <?= html_escape($mbr['nama']); ?>">
									</a>
								</td>
								<td><?= html_escape($mbr['nama']); ?></td>
								<td><?= html_escape($mbr['email']); ?></td>
								<td><?= html_escape($mbr['noHp']); ?></td>
								<td>
									<a href="#editAnggota-<?= (int) $mbr['id']; ?>" data-toggle="modal" class="edit" aria-label="Ubah <?= html_escape($mbr['nama']); ?>">
										<i class="material-icons" data-toggle="tooltip" title="Ubah" aria-hidden="true">&#xE254;</i>
									</a>
									<a href="#hapusAnggota-<?= (int) $mbr['id']; ?>" data-toggle="modal" class="delete" aria-label="Hapus <?= html_escape($mbr['nama']); ?>">
										<i class="material-icons" data-toggle="tooltip" title="Hapus" aria-hidden="true">&#xE872;</i>
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Tambah Data Anggota Modal -->
<div id="tambahAnggota" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="tambahAnggotaTitle" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="user-profle p-3">
				<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
				<form method="post" action="<?= base_url('member/tambah_aksi'); ?>" enctype="multipart/form-data">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<div class="row">
						<div class="col-md-8">
							<div class="card">
								<div class="card-header pb-4 pt-4 text-info">
									<h5 class="title" id="tambahAnggotaTitle">Tambah Anggota</h5>
								</div>
								<div class="card-body p-3">
									<div class="row">
										<div class="col-md-5 pr-1">
											<div class="form-group">
												<label for="add-id-bos" class="jcl-field-label">ID Bos Kapal</label>
												<input type="text" id="add-id-bos" name="id" class="form-control" readonly value="<?= (int) $user['id']; ?>">
											</div>
										</div>
										<div class="col-md-3 pr-1">
											<div class="form-group">
												<label for="add-nama" class="jcl-field-label">Nama</label>
												<input type="text" id="add-nama" name="nama" class="form-control" placeholder="Nama" value="<?= set_value('nama'); ?>" required>
												<small class="text-danger"><?= form_error('nama'); ?></small>
											</div>
										</div>
										<div class="col-md-4 pr-1">
											<div class="form-group">
												<label for="add-agama" class="jcl-field-label">Agama</label>
												<input type="text" id="add-agama" name="agama" class="form-control" placeholder="Agama" value="<?= set_value('agama'); ?>" required>
												<small class="text-danger"><?= form_error('agama'); ?></small>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-md-5 pr-1">
											<div class="form-group">
												<label for="add-status" class="jcl-field-label">Status</label>
												<input type="text" id="add-status" name="status" class="form-control" placeholder="Status" value="<?= set_value('status'); ?>" required>
												<small class="text-danger"><?= form_error('status'); ?></small>
											</div>
										</div>
										<div class="col-md-3 pr-1">
											<div class="form-group">
												<label for="add-email" class="jcl-field-label">Email</label>
												<input type="email" id="add-email" name="email" class="form-control" placeholder="Email" value="<?= set_value('email'); ?>" required>
												<small class="text-danger"><?= form_error('email'); ?></small>
											</div>
										</div>
										<div class="col-md-4 pr-1">
											<div class="form-group">
												<label for="add-nohp" class="jcl-field-label">No. HP/Telp</label>
												<input type="tel" id="add-nohp" name="noHp" class="form-control" placeholder="No. HP/Telp" value="<?= set_value('noHp'); ?>" maxlength="12" required>
												<small class="text-danger"><?= form_error('noHp'); ?></small>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-md-12 pr-1">
											<div class="form-group">
												<label for="add-alamat" class="jcl-field-label">Alamat</label>
												<input type="text" id="add-alamat" name="alamat" class="form-control" placeholder="Alamat" value="<?= set_value('alamat'); ?>" required>
												<small class="text-danger"><?= form_error('alamat'); ?></small>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-md-4 pr-1">
											<div class="form-group">
												<label for="add-negara" class="jcl-field-label">Negara</label>
												<input type="text" id="add-negara" name="negara" class="form-control" placeholder="Negara" value="<?= set_value('negara'); ?>" required>
												<small class="text-danger"><?= form_error('negara'); ?></small>
											</div>
										</div>
										<div class="col-md-4 pr-1">
											<div class="form-group">
												<label for="add-kota" class="jcl-field-label">Kota/Kabupaten</label>
												<input type="text" id="add-kota" name="kotakabupaten" class="form-control" placeholder="Kota/kabupaten" value="<?= set_value('kotakabupaten'); ?>" required>
												<small class="text-danger"><?= form_error('kotakabupaten'); ?></small>
											</div>
										</div>
										<div class="col-md-4 pr-1">
											<div class="form-group">
												<label for="add-kodepos" class="jcl-field-label">Kode Pos</label>
												<input type="number" id="add-kodepos" name="kodepos" class="form-control" placeholder="Kode pos (5 digit)" value="<?= set_value('kodepos'); ?>" required>
												<small class="text-danger"><?= form_error('kodepos'); ?></small>
											</div>
										</div>
									</div>

									<div class="row col pr-1">
										<label for="add-foto" class="jcl-field-label">Foto Profil</label>
									</div>
									<div class="row col pr-1 mb-3">
										<div class="input-group form-control">
											<div class="custom-file">
												<input type="file" name="foto" class="custom-file-input" id="add-foto" accept="image/png,image/jpeg,image/gif">
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label for="add-deskripsi" class="jcl-field-label">Deskripsi</label>
												<textarea id="add-deskripsi" rows="4" cols="80" name="deskripsi" class="form-control" placeholder="Ceritakan deskripsimu" required><?= set_value('deskripsi'); ?></textarea>
												<small class="text-danger"><?= form_error('deskripsi'); ?></small>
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
											<img class="avatar border-gray rounded-circle" src="<?= base_url('assets/profil/default-avatar.png'); ?>" alt="Avatar bawaan">
											<h6 class="title text-primary mb-3">---</h6>
										</div>
										<button type="submit" class="btn btn-success">Simpan</button>
										<button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<?php foreach ($tb_member as $mbr) : ?>
	<!-- Edit Data Anggota Modal -->
	<div id="editAnggota-<?= (int) $mbr['id']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="editAnggotaTitle-<?= (int) $mbr['id']; ?>" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="user-profle p-3">
					<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
					<form enctype="multipart/form-data" action="<?= base_url('member/update'); ?>" method="post">
						<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
						<div class="row">
							<div class="col-md-8">
								<div class="card">
									<div class="card-header pb-4 pt-4 text-info">
										<h5 class="title" id="editAnggotaTitle-<?= (int) $mbr['id']; ?>">Ubah Profil Anggota</h5>
									</div>
									<div class="card-body p-3">
										<div class="row">
											<div class="col-md-5">
												<div class="form-group">
													<label for="edit-id-<?= (int) $mbr['id']; ?>" class="jcl-field-label">ID</label>
													<input type="text" id="edit-id-<?= (int) $mbr['id']; ?>" class="form-control" value="<?= (int) $mbr['id']; ?>" readonly name="id" required>
												</div>
											</div>
											<div class="col-md-3 pr-1">
												<div class="form-group">
													<label for="edit-nama-<?= (int) $mbr['id']; ?>" class="jcl-field-label">Nama</label>
													<input type="text" id="edit-nama-<?= (int) $mbr['id']; ?>" class="form-control" value="<?= html_escape($mbr['nama']); ?>" placeholder="Nama" name="nama" required>
												</div>
											</div>
											<div class="col-md-4 pr-1">
												<div class="form-group">
													<label for="edit-agama-<?= (int) $mbr['id']; ?>" class="jcl-field-label">Agama</label>
													<input type="text" id="edit-agama-<?= (int) $mbr['id']; ?>" class="form-control" placeholder="Agama" value="<?= html_escape($mbr['agama']); ?>" name="agama" required>
												</div>
											</div>
										</div>

										<div class="row">
											<div class="col-md-5 pr-1">
												<div class="form-group">
													<label for="edit-status-<?= (int) $mbr['id']; ?>" class="jcl-field-label">Status</label>
													<input type="text" id="edit-status-<?= (int) $mbr['id']; ?>" class="form-control" placeholder="Status" value="<?= html_escape($mbr['status']); ?>" name="status" required>
												</div>
											</div>
											<div class="col-md-3 pr-1">
												<div class="form-group">
													<label for="edit-email-<?= (int) $mbr['id']; ?>" class="jcl-field-label">Email</label>
													<input type="email" id="edit-email-<?= (int) $mbr['id']; ?>" class="form-control" placeholder="Email" value="<?= html_escape($mbr['email']); ?>" name="email" required>
												</div>
											</div>
											<div class="col-md-4 pr-1">
												<div class="form-group">
													<label for="edit-nohp-<?= (int) $mbr['id']; ?>" class="jcl-field-label">No. HP/Telp</label>
													<input type="tel" id="edit-nohp-<?= (int) $mbr['id']; ?>" class="form-control" placeholder="No. HP/Telp" value="<?= html_escape($mbr['noHp']); ?>" name="noHp" maxlength="12">
												</div>
											</div>
										</div>

										<div class="row">
											<div class="col-md-12 pr-1">
												<div class="form-group">
													<label for="edit-alamat-<?= (int) $mbr['id']; ?>" class="jcl-field-label">Alamat</label>
													<input type="text" id="edit-alamat-<?= (int) $mbr['id']; ?>" class="form-control" placeholder="Alamat" value="<?= html_escape($mbr['alamat']); ?>" name="alamat" required>
												</div>
											</div>
										</div>

										<div class="row">
											<div class="col-md-4 pr-1">
												<div class="form-group">
													<label for="edit-negara-<?= (int) $mbr['id']; ?>" class="jcl-field-label">Negara</label>
													<input type="text" id="edit-negara-<?= (int) $mbr['id']; ?>" class="form-control" placeholder="Negara" value="<?= html_escape($mbr['negara']); ?>" name="negara">
												</div>
											</div>
											<div class="col-md-4 pr-1">
												<div class="form-group">
													<label for="edit-kota-<?= (int) $mbr['id']; ?>" class="jcl-field-label">Kota/Kabupaten</label>
													<input type="text" id="edit-kota-<?= (int) $mbr['id']; ?>" class="form-control" placeholder="Kota/Kabupaten" value="<?= html_escape($mbr['kotakabupaten']); ?>" name="kotakabupaten">
												</div>
											</div>
											<div class="col-md-4 pr-1">
												<div class="form-group">
													<label for="edit-kodepos-<?= (int) $mbr['id']; ?>" class="jcl-field-label">Kode Pos</label>
													<input type="number" id="edit-kodepos-<?= (int) $mbr['id']; ?>" class="form-control" placeholder="Kode Pos" value="<?= html_escape($mbr['kodepos']); ?>" name="kodepos">
												</div>
											</div>
										</div>

										<div class="row">
											<div class="col-md-12">
												<div class="form-group">
													<label for="edit-deskripsi-<?= (int) $mbr['id']; ?>" class="jcl-field-label">Deskripsi</label>
													<textarea id="edit-deskripsi-<?= (int) $mbr['id']; ?>" rows="4" cols="80" class="form-control" name="deskripsi"><?= html_escape($mbr['deskripsi']); ?></textarea>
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
											<input class="d-none" type="file" name="foto" id="image-<?= (int) $mbr['id']; ?>" accept="image/png,image/jpeg,image/gif">
											<label for="image-<?= (int) $mbr['id']; ?>">
												<img class="avatar border-gray rounded-circle" src="<?= base_url('assets/foto/' . html_escape($mbr['foto'])); ?>" data-toggle="tooltip" title="Klik di sini untuk mengubah foto" width="100" height="100" alt="Foto <?= html_escape($mbr['nama']); ?>">
											</label>
											<h5 class="title text-primary"><?= html_escape($mbr['nama']); ?></h5>
											<button type="submit" class="btn btn-success">Simpan</button>
											<button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
										</div>
									</div>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>

	<!-- Cek Data Anggota Modal -->
	<div id="cekAnggota-<?= (int) $mbr['id']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="cekAnggotaModalTitle-<?= (int) $mbr['id']; ?>" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="user-profle p-3">
					<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
					<div class="row">
						<div class="col-md-8">
							<div class="card">
								<div class="card-header text-info">
									<h5 class="title" id="cekAnggotaModalTitle-<?= (int) $mbr['id']; ?>">Profil Anggota</h5>
								</div>
								<div class="card-body">
									<div class="row">
										<div class="col-md-4">
											<div class="form-group">
												<h6>ID</h6>
												<p><?= (int) $mbr['id']; ?></p>
											</div>
										</div>
										<div class="col-md-4">
											<div class="form-group">
												<h6>Nama</h6>
												<p><?= html_escape($mbr['nama']); ?></p>
											</div>
										</div>
										<div class="col-md-4">
											<div class="form-group">
												<h6>Agama</h6>
												<p><?= html_escape($mbr['agama']); ?></p>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-4 pr-1">
											<div class="form-group">
												<h6>Status</h6>
												<p><?= html_escape($mbr['status']); ?></p>
											</div>
										</div>
										<div class="col-md-4 pr-1">
											<div class="form-group">
												<h6>Email</h6>
												<p><?= html_escape($mbr['email']); ?></p>
											</div>
										</div>
										<div class="col-md-4 pr-1">
											<div class="form-group">
												<h6>No. HP/Telp</h6>
												<p><?= html_escape($mbr['noHp']); ?></p>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12 pr-1">
											<div class="form-group">
												<h6>Alamat</h6>
												<p><?= html_escape($mbr['alamat']); ?></p>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-4 pr-1">
											<div class="form-group">
												<h6>Negara</h6>
												<p><?= html_escape($mbr['negara']); ?></p>
											</div>
										</div>
										<div class="col-md-4 pr-1">
											<div class="form-group">
												<h6>Kota/Kabupaten</h6>
												<p><?= html_escape($mbr['kotakabupaten']); ?></p>
											</div>
										</div>
										<div class="col-md-4 pr-1">
											<div class="form-group">
												<h6>Kode Pos</h6>
												<p><?= html_escape($mbr['kodepos']); ?></p>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<h6>Deskripsi</h6>
												<p><?= html_escape($mbr['deskripsi']); ?></p>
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
										<img class="avatar border-gray rounded-circle" src="<?= base_url('assets/foto/' . html_escape($mbr['foto'])); ?>" width="100" height="100" alt="Foto <?= html_escape($mbr['nama']); ?>">
										<h5 class="title text-primary"><?= html_escape($mbr['nama']); ?></h5>
										<div>
											<a class="btn btn-primary" href="<?= base_url('member/print1/' . (int) $mbr['id']); ?>"><span>Cetak Data</span></a>
											<button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Hapus Data Anggota Modal -->
	<div id="hapusAnggota-<?= (int) $mbr['id']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapusCrewTitle-<?= (int) $mbr['id']; ?>" aria-hidden="true">
		<div class="modal-dialog jcl-modal-sm" role="document">
			<div class="modal-content">
				<form action="<?= base_url('member/hapus/' . (int) $mbr['id']); ?>" method="post">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<div class="modal-header">
						<h4 class="modal-title" id="hapusCrewTitle-<?= (int) $mbr['id']; ?>">Hapus Anggota</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
					</div>
					<div class="modal-body">
						<p>Anda yakin ingin menghapus data anggota <strong><?= html_escape($mbr['nama']); ?></strong>?</p>
						<p class="text-warning"><small>Keputusan tidak dapat diulang.</small></p>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
						<button type="submit" class="btn btn-danger">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
<?php endforeach; ?>
