<div class="container-fluid p-5 mt-5 jcl-min-h-screen">
	<?= $this->session->flashdata('message'); ?>
	<div class="table-wrapper shadow-lg">
		<div class="table-title">
			<div class="row">
				<div class="col-sm-6">
					<h2>DAFTAR <b>ANGGOTA</b></h2>
				</div>
			</div>
		</div>
		<div class="table-responsive">
			<table class="table table-striped table-hover">
				<thead>
					<tr>
						<th scope="col">ID</th>
						<th scope="col">Foto</th>
						<th scope="col">Nama</th>
						<th scope="col">Email</th>
						<th scope="col">Alamat</th>
						<th scope="col">No. HP/Telp</th>
						<th scope="col">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($members)) : ?>
						<tr>
							<td colspan="7" class="text-center text-muted py-4">Belum ada anggota kapal terdaftar. Gunakan menu Undang Anggota untuk menambahkan.</td>
						</tr>
					<?php else : ?>
						<?php $no = 1; ?>
						<?php foreach ($members as $anggota) : ?>
							<tr>
								<td><?= $no++; ?></td>
								<td>
									<a href="#cekAnggota-<?= (int) $anggota->id; ?>" data-target="#cekAnggota-<?= (int) $anggota->id; ?>" class="view" data-toggle="modal" aria-label="Lihat profil <?= html_escape($anggota->nama); ?>">
										<img class="gambar" src="<?= base_url('assets/profil/' . html_escape($anggota->gambar)); ?>" alt="Foto <?= html_escape($anggota->nama); ?>" rel="tooltip" title="Klik di sini untuk melihat profil" data-placement="top" />
									</a>
								</td>
								<td><?= html_escape($anggota->nama); ?></td>
								<td><?= html_escape($anggota->email); ?></td>
								<td><?= html_escape($anggota->alamat); ?></td>
								<td><?= html_escape($anggota->no_hp); ?></td>
								<td>
									<a href="#hapusAnggota-<?= (int) $anggota->id; ?>" data-toggle="modal" class="delete" aria-label="Hapus <?= html_escape($anggota->nama); ?>">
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

<?php foreach ($members as $anggota) : ?>
	<!-- Cek Data Anggota Modal -->
	<div id="cekAnggota-<?= (int) $anggota->id; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="cekAnggotaTitle-<?= (int) $anggota->id; ?>" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="user-profle p-3">
					<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
					<div class="row">
						<div class="col-md-8">
							<div class="card">
								<div class="card-header pb-4 pt-4 text-info">
									<h5 class="title" id="cekAnggotaTitle-<?= (int) $anggota->id; ?>">Profil Anggota</h5>
								</div>
								<div class="card-body">
									<div class="p-2">
										<div class="row">
											<div class="col-md-5 pr-1">
												<div class="form-group">
													<label>ID Kapal</label>
													<p class="profile-list"><?= html_escape($anggota->id_kapal); ?></p>
												</div>
											</div>
											<div class="col-md-3 pr-1">
												<div class="form-group">
													<label>Nama</label>
													<p class="profile-list"><?= html_escape($anggota->nama); ?></p>
												</div>
											</div>
											<div class="col-md-4 pr-1">
												<div class="form-group">
													<label>Email</label>
													<p class="profile-list"><?= html_escape($anggota->email); ?></p>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-md-5 pr-1">
												<div class="form-group">
													<label>Status</label>
													<p class="profile-list"><?= html_escape($anggota->status); ?></p>
												</div>
											</div>
											<div class="col-md-3 pr-1">
												<div class="form-group">
													<label>Agama</label>
													<p class="profile-list"><?= html_escape($anggota->agama); ?></p>
												</div>
											</div>
											<div class="col-md-4 pr-1">
												<div class="form-group">
													<label>No. HP/Telp</label>
													<p class="profile-list"><?= html_escape($anggota->no_hp); ?></p>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-md-12 pr-1">
												<div class="form-group">
													<label>Alamat</label>
													<p class="profile-list"><?= html_escape($anggota->alamat); ?></p>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-md-5 pr-1">
												<div class="form-group">
													<label>Negara</label>
													<p class="profile-list"><?= html_escape($anggota->negara); ?></p>
												</div>
											</div>
											<div class="col-md-6 pr-1">
												<div class="form-group">
													<label>Kode Pos</label>
													<p class="profile-list"><?= html_escape($anggota->kode_pos); ?></p>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-md-12">
												<div class="form-group">
													<label>Deskripsi</label>
													<p class="profile-list"><?= html_escape($anggota->deskripsi); ?></p>
												</div>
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
										<img class="avatar border-gray rounded-circle" src="<?= base_url('assets/profil/' . html_escape($anggota->gambar)); ?>" width="100" height="100" alt="Foto <?= html_escape($anggota->nama); ?>" />
										<h5 class="title text-primary"><?= html_escape($anggota->nama); ?></h5>
										<div>
											<a href="<?= base_url('admin/memberView?id=' . (int) $anggota->id); ?>" class="btn btn-info">Lihat Anggota</a>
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
	<div id="hapusAnggota-<?= (int) $anggota->id; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapusAnggotaTitle-<?= (int) $anggota->id; ?>" aria-hidden="true">
		<div class="modal-dialog jcl-modal-sm" role="document">
			<div class="modal-content">
				<form action="<?= base_url('admin/delete'); ?>" method="post">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<div class="modal-header">
						<h4 class="modal-title" id="hapusAnggotaTitle-<?= (int) $anggota->id; ?>">Hapus Anggota</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
					</div>
					<div class="modal-body">
						<p>Anda yakin ingin menghapus data anggota <strong><?= html_escape($anggota->nama); ?></strong>?</p>
						<p class="text-warning"><small>Keputusan tidak dapat diulang.</small></p>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
						<button type="submit" class="btn btn-danger" value="<?= (int) $anggota->relation_id; ?>" name="id">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
<?php endforeach; ?>
