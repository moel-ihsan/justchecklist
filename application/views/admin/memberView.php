<div class="container-fluid p-5 mt-5 jcl-min-h-screen">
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
					</tr>
				</thead>
				<tbody>
					<?php if (empty($lihatanggota)) : ?>
						<tr>
							<td colspan="6" class="text-center text-muted py-4">Belum ada data ABK untuk kapal ini.</td>
						</tr>
					<?php else : ?>
						<?php $no = 1; ?>
						<?php foreach ($lihatanggota as $lihat) : ?>
							<tr>
								<td><?= $no++; ?></td>
								<td>
									<a href="#cekAnggota-<?= (int) $lihat->id; ?>" class="view" data-toggle="modal" rel="tooltip" title="Klik di sini untuk melihat profil" data-placement="top" aria-label="Lihat profil <?= html_escape($lihat->nama); ?>">
										<img class="gambar" src="<?= base_url('assets/foto/' . html_escape($lihat->foto)); ?>" alt="Foto <?= html_escape($lihat->nama); ?>" />
									</a>
								</td>
								<td><?= html_escape($lihat->nama); ?></td>
								<td><?= html_escape($lihat->email); ?></td>
								<td><?= html_escape($lihat->alamat); ?></td>
								<td><?= html_escape($lihat->noHp); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<?php foreach ($lihatanggota as $lihat) : ?>
	<!-- Cek Data Anggota Modal -->
	<div id="cekAnggota-<?= (int) $lihat->id; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="cekCrewTitle-<?= (int) $lihat->id; ?>" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="user-profle p-3">
					<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
					<div class="row">
						<div class="col-md-8">
							<div class="card">
								<div class="card-header pb-4 pt-4 text-info">
									<h5 class="title" id="cekCrewTitle-<?= (int) $lihat->id; ?>">Profil Anggota</h5>
								</div>
								<div class="card-body">
									<div class="p-2">
										<div class="row">
											<div class="col-md-5 pr-1">
												<div class="form-group">
													<h6>ID</h6>
													<p class="profile-list"><?= (int) $lihat->id; ?></p>
												</div>
											</div>
											<div class="col-md-3 pr-1">
												<div class="form-group">
													<h6>Nama</h6>
													<p class="profile-list"><?= html_escape($lihat->nama); ?></p>
												</div>
											</div>
											<div class="col-md-4 pr-1">
												<div class="form-group">
													<h6>Agama</h6>
													<p class="profile-list"><?= html_escape($lihat->agama); ?></p>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-md-5 pr-1">
												<div class="form-group">
													<h6>Status</h6>
													<p class="profile-list"><?= html_escape($lihat->status); ?></p>
												</div>
											</div>
											<div class="col-md-3 pr-1">
												<div class="form-group">
													<h6>Email</h6>
													<p class="profile-list"><?= html_escape($lihat->email); ?></p>
												</div>
											</div>
											<div class="col-md-4 pr-1">
												<div class="form-group">
													<h6>No. HP/Telp</h6>
													<p class="profile-list"><?= html_escape($lihat->noHp); ?></p>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-md-12 pr-1">
												<div class="form-group">
													<h6>Alamat</h6>
													<p class="profile-list"><?= html_escape($lihat->alamat); ?></p>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-md-4 pr-1">
												<div class="form-group text-warning">
													<h6>Negara</h6>
													<p class="profile-list"><?= html_escape($lihat->negara); ?></p>
												</div>
											</div>
											<div class="col-md-4 pr-1">
												<div class="form-group text-warning">
													<h6>Kota/Kabupaten</h6>
													<p class="profile-list"><?= html_escape($lihat->kotakabupaten); ?></p>
												</div>
											</div>
											<div class="col-md-4 pr-1">
												<div class="form-group text-warning">
													<h6>Kode Pos</h6>
													<p class="profile-list"><?= html_escape($lihat->kodepos); ?></p>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-md-12">
												<div class="form-group">
													<h6>Deskripsi</h6>
													<p class="profile-list"><?= html_escape($lihat->deskripsi); ?></p>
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
										<img class="avatar border-gray rounded-circle" src="<?= base_url('assets/foto/' . html_escape($lihat->foto)); ?>" alt="Foto <?= html_escape($lihat->nama); ?>">
										<h5 class="title text-primary"><?= html_escape($lihat->nama); ?></h5>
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
<?php endforeach; ?>
