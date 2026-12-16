<!-- Member crew CRUD view -->
<div class="jcl-page"<?= validation_errors() !== '' ? ' data-auto-open-modal="tambahAnggota"' : ''; ?>>
	<?= $this->session->flashdata('message'); ?>

	<div class="jcl-page-head">
		<div>
			<h1 class="jcl-page-title">Daftar Anggota Kapal</h1>
			<p class="jcl-page-subtitle">Kelola data awak buah kapal (ABK) yang terdaftar untuk kapal Anda.</p>
		</div>
		<div class="jcl-page-actions">
			<a class="btn btn-secondary" href="<?= base_url('member/print'); ?>">
				<?= jcl_icon('printer', 16); ?>
				<span>Cetak Daftar</span>
			</a>
			<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tambahAnggota">
				<?= jcl_icon('plus', 16); ?>
				<span>Tambah Anggota</span>
			</button>
		</div>
	</div>

	<section class="jcl-card" aria-labelledby="member-crew-table-title">
		<div class="jcl-card-header">
			<h2 id="member-crew-table-title" class="jcl-card-title">Awak Buah Kapal</h2>
			<span class="jcl-id-chip"><?= count($tb_member); ?> orang</span>
		</div>
		<div class="jcl-table-scroll" tabindex="0" role="region" aria-labelledby="member-crew-table-title">
			<table class="table jcl-table">
				<thead>
					<tr>
						<th scope="col">No</th>
						<th scope="col">Foto</th>
						<th scope="col">Nama</th>
						<th scope="col">Email</th>
						<th scope="col">No. HP/Telp</th>
						<th scope="col" class="text-right pr-4">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($tb_member)) : ?>
						<tr>
							<td colspan="6" class="text-center text-muted py-5">Belum ada anggota kapal. Klik Tambah Anggota untuk menambahkan data ABK.</td>
						</tr>
					<?php else : ?>
						<?php $no = 1; ?>
						<?php foreach ($tb_member as $mbr) : ?>
							<tr>
								<td class="jcl-mono"><?= $no++; ?></td>
								<td>
									<a href="#cekAnggota-<?= (int) $mbr['id']; ?>" data-toggle="modal" aria-label="Lihat profil <?= html_escape($mbr['nama']); ?>">
										<img class="jcl-avatar-sm" src="<?= base_url('assets/foto/' . html_escape($mbr['foto'])); ?>" data-toggle="tooltip" title="Lihat profil" data-placement="top" alt="Foto <?= html_escape($mbr['nama']); ?>">
									</a>
								</td>
								<td class="font-weight-medium"><?= html_escape($mbr['nama']); ?></td>
								<td><?= html_escape($mbr['email']); ?></td>
								<td class="jcl-mono"><?= html_escape($mbr['noHp']); ?></td>
								<td class="text-right text-nowrap">
									<a href="#cekAnggota-<?= (int) $mbr['id']; ?>" data-toggle="modal" class="jcl-icon-btn jcl-icon-btn--primary" title="Lihat profil" aria-label="Lihat profil <?= html_escape($mbr['nama']); ?>">
										<?= jcl_icon('eye', 17); ?>
									</a>
									<a href="#editAnggota-<?= (int) $mbr['id']; ?>" data-toggle="modal" class="jcl-icon-btn jcl-icon-btn--primary" title="Ubah" aria-label="Ubah <?= html_escape($mbr['nama']); ?>">
										<?= jcl_icon('pencil', 17); ?>
									</a>
									<a href="#hapusAnggota-<?= (int) $mbr['id']; ?>" data-toggle="modal" class="jcl-icon-btn jcl-icon-btn--danger" title="Hapus" aria-label="Hapus <?= html_escape($mbr['nama']); ?>">
										<?= jcl_icon('trash', 17); ?>
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</section>
</div>

<!-- Tambah Data Anggota Modal -->
<div id="tambahAnggota" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="tambahAnggotaTitle" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable jcl-modal-lg" role="document">
		<div class="modal-content">
			<form method="post" action="<?= base_url('member/tambah_aksi'); ?>" enctype="multipart/form-data">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<div class="modal-header">
					<h4 class="modal-title" id="tambahAnggotaTitle">Tambah Anggota Kapal</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-md-8">
							<div class="row">
								<div class="col-sm-4">
									<div class="form-group">
										<label for="add-id-bos" class="jcl-field-label">ID Bos Kapal</label>
										<input type="text" id="add-id-bos" name="id" class="form-control jcl-mono" readonly value="<?= (int) $user['id']; ?>">
									</div>
								</div>
								<div class="col-sm-4">
									<div class="form-group">
										<label for="add-nama" class="jcl-field-label">Nama</label>
										<input type="text" id="add-nama" name="nama" class="form-control" placeholder="Nama lengkap" value="<?= set_value('nama'); ?>" required>
										<small class="text-danger"><?= form_error('nama'); ?></small>
									</div>
								</div>
								<div class="col-sm-4">
									<div class="form-group">
										<label for="add-agama" class="jcl-field-label">Agama</label>
										<select id="add-agama" name="agama" class="form-control jcl-select" required>
											<?= jcl_select_options(jcl_ref_options('jcl_ref_agama'), set_value('agama'), 'Pilih agama'); ?>
										</select>
										<small class="text-danger"><?= form_error('agama'); ?></small>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-sm-4">
									<div class="form-group">
										<label for="add-status" class="jcl-field-label">Status</label>
										<select id="add-status" name="status" class="form-control jcl-select" required>
											<?= jcl_select_options(jcl_ref_options('jcl_ref_status'), set_value('status'), 'Pilih status'); ?>
										</select>
										<small class="text-danger"><?= form_error('status'); ?></small>
									</div>
								</div>
								<div class="col-sm-4">
									<div class="form-group">
										<label for="add-email" class="jcl-field-label">Email</label>
										<input type="email" id="add-email" name="email" class="form-control" placeholder="nama@email.com" value="<?= set_value('email'); ?>" required>
										<small class="text-danger"><?= form_error('email'); ?></small>
									</div>
								</div>
								<div class="col-sm-4">
									<div class="form-group">
										<label for="add-nohp" class="jcl-field-label">No. HP/Telp</label>
										<input type="tel" id="add-nohp" name="noHp" class="form-control jcl-mono" placeholder="08xxxxxxxxxx" value="<?= set_value('noHp'); ?>" maxlength="12" required>
										<small class="text-danger"><?= form_error('noHp'); ?></small>
									</div>
								</div>
							</div>

							<div class="form-group">
								<label for="add-alamat" class="jcl-field-label">Alamat</label>
								<input type="text" id="add-alamat" name="alamat" class="form-control" placeholder="Alamat lengkap" value="<?= set_value('alamat'); ?>" required>
								<small class="text-danger"><?= form_error('alamat'); ?></small>
							</div>

							<div class="row">
								<div class="col-sm-4">
									<div class="form-group">
										<label for="add-negara" class="jcl-field-label">Negara</label>
										<select id="add-negara" name="negara" class="form-control jcl-select" required>
											<?= jcl_select_options(jcl_ref_options('jcl_ref_negara'), set_value('negara', 'Indonesia'), 'Pilih negara'); ?>
										</select>
										<small class="text-danger"><?= form_error('negara'); ?></small>
									</div>
								</div>
								<div class="col-sm-4">
									<div class="form-group">
										<label for="add-kota" class="jcl-field-label">Kota/Kabupaten</label>
										<select id="add-kota" name="kotakabupaten" class="form-control jcl-select" required>
											<?= jcl_select_options(jcl_ref_options('jcl_ref_kota_aceh'), set_value('kotakabupaten'), 'Pilih kota/kabupaten'); ?>
										</select>
										<small class="text-danger"><?= form_error('kotakabupaten'); ?></small>
									</div>
								</div>
								<div class="col-sm-4">
									<div class="form-group">
										<label for="add-kodepos" class="jcl-field-label">Kode Pos</label>
										<input type="number" id="add-kodepos" name="kodepos" class="form-control jcl-mono" placeholder="5 digit" value="<?= set_value('kodepos'); ?>" required>
										<small class="text-danger"><?= form_error('kodepos'); ?></small>
									</div>
								</div>
							</div>

							<div class="form-group">
								<span class="jcl-field-label">Foto Profil</span>
								<div class="jcl-file-picker">
									<input type="file" name="foto" id="add-foto" class="d-none js-image-upload" data-preview-target="addCrewPreview" data-filename-target="addCrewFileName" accept="image/png,image/jpeg,image/gif">
									<label for="add-foto" class="btn btn-sm btn-secondary jcl-file-picker-btn">
										<?= jcl_icon('upload', 15); ?>
										<span>Pilih Foto</span>
									</label>
									<span id="addCrewFileName" class="jcl-file-picker-name">Opsional. Format JPG, PNG, atau GIF.</span>
								</div>
							</div>

							<div class="form-group mb-0">
								<label for="add-deskripsi" class="jcl-field-label">Deskripsi</label>
								<textarea id="add-deskripsi" rows="3" name="deskripsi" class="form-control" placeholder="Catatan singkat mengenai anggota" required><?= set_value('deskripsi'); ?></textarea>
								<small class="text-danger"><?= form_error('deskripsi'); ?></small>
							</div>
						</div>

						<div class="col-md-4 mt-4 mt-md-0">
							<div class="jcl-profile-card">
								<div class="jcl-profile-band" aria-hidden="true"></div>
								<div class="jcl-profile-summary">
									<img id="addCrewPreview" class="jcl-profile-avatar" src="<?= base_url('assets/profil/default-avatar.png'); ?>" alt="Pratinjau avatar anggota">
									<h5 class="jcl-profile-name">Anggota Baru</h5>
									<p class="jcl-profile-role">Awak Buah Kapal</p>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
					<button type="submit" class="btn btn-primary">Simpan Anggota</button>
				</div>
			</form>
		</div>
	</div>
</div>

<?php foreach ($tb_member as $mbr) : ?>
	<!-- Edit Data Anggota Modal -->
	<div id="editAnggota-<?= (int) $mbr['id']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="editAnggotaTitle-<?= (int) $mbr['id']; ?>" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable jcl-modal-lg" role="document">
			<div class="modal-content">
				<form enctype="multipart/form-data" action="<?= base_url('member/update'); ?>" method="post">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<div class="modal-header">
						<h4 class="modal-title" id="editAnggotaTitle-<?= (int) $mbr['id']; ?>">Ubah Profil Anggota</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
					</div>
					<div class="modal-body">
						<div class="row">
							<div class="col-md-8">
								<div class="row">
									<div class="col-sm-4">
										<div class="form-group">
											<label for="edit-id-<?= (int) $mbr['id']; ?>" class="jcl-field-label">ID</label>
											<input type="text" id="edit-id-<?= (int) $mbr['id']; ?>" class="form-control jcl-mono" value="<?= (int) $mbr['id']; ?>" readonly name="id" required>
										</div>
									</div>
									<div class="col-sm-4">
										<div class="form-group">
											<label for="edit-nama-<?= (int) $mbr['id']; ?>" class="jcl-field-label">Nama</label>
											<input type="text" id="edit-nama-<?= (int) $mbr['id']; ?>" class="form-control" value="<?= html_escape($mbr['nama']); ?>" name="nama" required>
										</div>
									</div>
									<div class="col-sm-4">
										<div class="form-group">
											<label for="edit-agama-<?= (int) $mbr['id']; ?>" class="jcl-field-label">Agama</label>
											<select id="edit-agama-<?= (int) $mbr['id']; ?>" class="form-control jcl-select" name="agama" required>
												<?= jcl_select_options(jcl_ref_options('jcl_ref_agama'), $mbr['agama'], 'Pilih agama'); ?>
											</select>
										</div>
									</div>
								</div>

								<div class="row">
									<div class="col-sm-4">
										<div class="form-group">
											<label for="edit-status-<?= (int) $mbr['id']; ?>" class="jcl-field-label">Status</label>
											<select id="edit-status-<?= (int) $mbr['id']; ?>" class="form-control jcl-select" name="status" required>
												<?= jcl_select_options(jcl_ref_options('jcl_ref_status'), $mbr['status'], 'Pilih status'); ?>
											</select>
										</div>
									</div>
									<div class="col-sm-4">
										<div class="form-group">
											<label for="edit-email-<?= (int) $mbr['id']; ?>" class="jcl-field-label">Email</label>
											<input type="email" id="edit-email-<?= (int) $mbr['id']; ?>" class="form-control" value="<?= html_escape($mbr['email']); ?>" name="email" required>
										</div>
									</div>
									<div class="col-sm-4">
										<div class="form-group">
											<label for="edit-nohp-<?= (int) $mbr['id']; ?>" class="jcl-field-label">No. HP/Telp</label>
											<input type="tel" id="edit-nohp-<?= (int) $mbr['id']; ?>" class="form-control jcl-mono" value="<?= html_escape($mbr['noHp']); ?>" name="noHp" maxlength="12">
										</div>
									</div>
								</div>

								<div class="form-group">
									<label for="edit-alamat-<?= (int) $mbr['id']; ?>" class="jcl-field-label">Alamat</label>
									<input type="text" id="edit-alamat-<?= (int) $mbr['id']; ?>" class="form-control" value="<?= html_escape($mbr['alamat']); ?>" name="alamat" required>
								</div>

								<div class="row">
									<div class="col-sm-4">
										<div class="form-group">
											<label for="edit-negara-<?= (int) $mbr['id']; ?>" class="jcl-field-label">Negara</label>
											<select id="edit-negara-<?= (int) $mbr['id']; ?>" class="form-control jcl-select" name="negara">
												<?= jcl_select_options(jcl_ref_options('jcl_ref_negara'), $mbr['negara'], 'Pilih negara'); ?>
											</select>
										</div>
									</div>
									<div class="col-sm-4">
										<div class="form-group">
											<label for="edit-kota-<?= (int) $mbr['id']; ?>" class="jcl-field-label">Kota/Kabupaten</label>
											<select id="edit-kota-<?= (int) $mbr['id']; ?>" class="form-control jcl-select" name="kotakabupaten">
												<?= jcl_select_options(jcl_ref_options('jcl_ref_kota_aceh'), $mbr['kotakabupaten'], 'Pilih kota/kabupaten'); ?>
											</select>
										</div>
									</div>
									<div class="col-sm-4">
										<div class="form-group">
											<label for="edit-kodepos-<?= (int) $mbr['id']; ?>" class="jcl-field-label">Kode Pos</label>
											<input type="number" id="edit-kodepos-<?= (int) $mbr['id']; ?>" class="form-control jcl-mono" value="<?= html_escape($mbr['kodepos']); ?>" name="kodepos">
										</div>
									</div>
								</div>

								<div class="form-group mb-0">
									<label for="edit-deskripsi-<?= (int) $mbr['id']; ?>" class="jcl-field-label">Deskripsi</label>
									<textarea id="edit-deskripsi-<?= (int) $mbr['id']; ?>" rows="3" class="form-control" name="deskripsi"><?= html_escape($mbr['deskripsi']); ?></textarea>
								</div>
							</div>

							<div class="col-md-4 mt-4 mt-md-0">
								<div class="jcl-profile-card">
									<div class="jcl-profile-band" aria-hidden="true"></div>
									<div class="jcl-profile-summary">
										<img id="editPreview-<?= (int) $mbr['id']; ?>" class="jcl-profile-avatar" src="<?= base_url('assets/foto/' . html_escape($mbr['foto'])); ?>" alt="Foto <?= html_escape($mbr['nama']); ?>">
										<h5 class="jcl-profile-name"><?= html_escape($mbr['nama']); ?></h5>
										<p class="jcl-profile-role">Awak Buah Kapal</p>
										<input class="d-none js-image-upload" type="file" name="foto" id="image-<?= (int) $mbr['id']; ?>" data-preview-target="editPreview-<?= (int) $mbr['id']; ?>" data-filename-target="editFileName-<?= (int) $mbr['id']; ?>" accept="image/png,image/jpeg,image/gif">
										<label for="image-<?= (int) $mbr['id']; ?>" class="btn btn-secondary btn-block mb-1" style="cursor: pointer;">
											<?= jcl_icon('upload', 15); ?>
											<span>Ganti Foto</span>
										</label>
										<small id="editFileName-<?= (int) $mbr['id']; ?>" class="text-muted d-block">JPG, PNG, atau GIF</small>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
						<button type="submit" class="btn btn-primary">Simpan Perubahan</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Cek Data Anggota Modal -->
	<div id="cekAnggota-<?= (int) $mbr['id']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="cekAnggotaModalTitle-<?= (int) $mbr['id']; ?>" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable jcl-modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="cekAnggotaModalTitle-<?= (int) $mbr['id']; ?>">Profil Anggota</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-md-8">
							<div class="row">
								<div class="col-sm-4">
									<span class="jcl-dl-label">ID</span>
									<p class="jcl-dl-value jcl-mono">#<?= (int) $mbr['id']; ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">Nama</span>
									<p class="jcl-dl-value"><?= html_escape($mbr['nama']); ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">Agama</span>
									<p class="jcl-dl-value"><?= jcl_field_value($mbr['agama']); ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">Status</span>
									<p class="jcl-dl-value"><?= jcl_field_value($mbr['status']); ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">Email</span>
									<p class="jcl-dl-value"><?= jcl_field_value($mbr['email']); ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">No. HP/Telp</span>
									<p class="jcl-dl-value jcl-mono"><?= jcl_field_value($mbr['noHp']); ?></p>
								</div>
								<div class="col-12">
									<span class="jcl-dl-label">Alamat</span>
									<p class="jcl-dl-value"><?= jcl_field_value($mbr['alamat']); ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">Negara</span>
									<p class="jcl-dl-value"><?= jcl_field_value($mbr['negara']); ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">Kota/Kabupaten</span>
									<p class="jcl-dl-value"><?= jcl_field_value($mbr['kotakabupaten']); ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">Kode Pos</span>
									<p class="jcl-dl-value jcl-mono"><?= jcl_field_value($mbr['kodepos']); ?></p>
								</div>
								<div class="col-12">
									<span class="jcl-dl-label">Deskripsi</span>
									<p class="jcl-dl-value mb-0"><?= jcl_field_value($mbr['deskripsi']); ?></p>
								</div>
							</div>
						</div>
						<div class="col-md-4 mt-4 mt-md-0">
							<div class="jcl-profile-card">
								<div class="jcl-profile-band" aria-hidden="true"></div>
								<div class="jcl-profile-summary">
									<img class="jcl-profile-avatar" src="<?= base_url('assets/foto/' . html_escape($mbr['foto'])); ?>" alt="Foto <?= html_escape($mbr['nama']); ?>">
									<h5 class="jcl-profile-name"><?= html_escape($mbr['nama']); ?></h5>
									<p class="jcl-profile-role">Awak Buah Kapal</p>
									<a class="btn btn-primary btn-block mb-2" href="<?= base_url('member/print1/' . (int) $mbr['id']); ?>">
										<?= jcl_icon('printer', 16); ?>
										<span>Cetak Profil</span>
									</a>
									<button type="button" class="btn btn-secondary btn-block" data-dismiss="modal">Tutup</button>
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
		<div class="modal-dialog modal-dialog-centered jcl-modal-sm" role="document">
			<div class="modal-content">
				<form action="<?= base_url('member/hapus/' . (int) $mbr['id']); ?>" method="post">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<div class="modal-header">
						<h4 class="modal-title" id="hapusCrewTitle-<?= (int) $mbr['id']; ?>">Hapus Anggota</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
					</div>
					<div class="modal-body">
						<p class="mb-2">Anda yakin ingin menghapus data anggota <strong><?= html_escape($mbr['nama']); ?></strong>?</p>
						<p class="jcl-danger-note">Tindakan ini tidak dapat dibatalkan.</p>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
						<button type="submit" class="btn btn-danger">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
<?php endforeach; ?>
