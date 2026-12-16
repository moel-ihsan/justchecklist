<div class="container-fluid p-5 mt-5 jcl-min-h-screen">
	<?= $this->session->flashdata('message'); ?>
	<div class="table-wrapper shadow-lg">
		<div class="table-title">
			<div class="row">
				<div class="col-sm-6">
					<h2>KONFIRMASI <b>JADWAL TIBA</b></h2>
				</div>
			</div>
		</div>
		<div class="table-responsive">
			<table class="table table-striped table-hover">
				<thead>
					<tr>
						<th scope="col">ID Kapal</th>
						<th scope="col">Keberangkatan</th>
						<th scope="col">Tiba</th>
						<th scope="col">Anggota</th>
						<th scope="col">Status</th>
						<th scope="col">Aksi</th>
						<th scope="col">Waktu Konfirmasi</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($keberangkatan)) : ?>
						<tr>
							<td colspan="7" class="text-center text-muted py-4">Tidak ada jadwal tiba yang menunggu konfirmasi.</td>
						</tr>
					<?php else : ?>
						<?php $no = 1; ?>
						<?php foreach ($keberangkatan as $k) : ?>
							<tr>
								<td><?= $no++; ?></td>
								<td><?= html_escape(date('d M Y', strtotime($k->keberangkatan))); ?></td>
								<td><?= html_escape(date('d M Y', strtotime($k->tiba))); ?></td>
								<td>
									<?php foreach ($k->crew_list as $anggota) : ?>
										<img class="gambar" src="<?= base_url('assets/foto/' . html_escape($anggota->foto)); ?>" alt="Foto <?= html_escape($anggota->nama); ?>" title="<?= html_escape($anggota->nama); ?>" />
									<?php endforeach; ?>
								</td>
								<?php if ($k->status === 'diterima') : ?>
									<td><span class="badge badge-success text-light"><?= html_escape($k->status); ?></span></td>
									<td>
										<?php if (strtotime($k->tiba) > time()) : ?>
											<a href="#konfirmasiTepat-<?= (int) $k->id; ?>" class="konfirmasi mr-3" data-toggle="modal" aria-label="Konfirmasi tiba tepat waktu">
												<i class="material-icons" data-toggle="tooltip" title="Konfirmasi Tiba" aria-hidden="true">&#xe0cf;</i>
											</a>
										<?php else : ?>
											<a href="#konfirmasiTiba-<?= (int) $k->id; ?>" class="konfirmasi mr-3" data-toggle="modal" aria-label="Konfirmasi keterlambatan tiba">
												<i class="material-icons" data-toggle="tooltip" title="Konfirmasi Tiba" aria-hidden="true">&#xe0cf;</i>
											</a>
										<?php endif; ?>
									</td>
								<?php elseif ($k->status === 'ditolak') : ?>
									<td><span class="badge badge-danger text-light"><?= html_escape($k->status); ?></span></td>
									<td>
										<a href="#hapusAnggota-<?= (int) $k->id; ?>" class="konfirmasi" data-toggle="modal" aria-label="Hapus pengajuan ditolak">
											<i class="material-icons" data-toggle="tooltip" title="Hapus" aria-hidden="true">&#xE872;</i>
										</a>
									</td>
								<?php else : ?>
									<td><span class="badge badge-warning text-light"><?= html_escape($k->status); ?></span></td>
									<td>Mohon Tunggu...</td>
								<?php endif; ?>
								<td><?= html_escape($k->waktu_konfirmasi); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<?php foreach ($keberangkatan as $k) : ?>
	<!-- Hapus Pengajuan Ditolak Modal -->
	<div id="hapusAnggota-<?= (int) $k->id; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapusTibaTitle-<?= (int) $k->id; ?>" aria-hidden="true">
		<div class="modal-dialog jcl-modal-sm" role="document">
			<div class="modal-content">
				<form action="<?= base_url('home/hapustiba'); ?>" method="post">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<div class="modal-header">
						<h4 class="modal-title" id="hapusTibaTitle-<?= (int) $k->id; ?>">Hapus Pengajuan</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
					</div>
					<div class="modal-body">
						<p>Anda yakin ingin menghapus pengajuan keberangkatan ini?</p>
						<p class="text-warning"><small>Keputusan tidak dapat diulang.</small></p>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
						<button type="submit" class="btn btn-danger" name="tolak" value="<?= (int) $k->id; ?>">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Konfirmasi Tiba Tepat Waktu Modal -->
	<div id="konfirmasiTepat-<?= (int) $k->id; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="konfirmasiTepatTitle-<?= (int) $k->id; ?>" aria-hidden="true">
		<div class="modal-dialog jcl-modal-sm" role="document">
			<div class="modal-content">
				<form action="<?= base_url('home/tiba'); ?>" method="post">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<div class="modal-header">
						<h4 class="modal-title" id="konfirmasiTepatTitle-<?= (int) $k->id; ?>">Konfirmasi</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
					</div>
					<div class="modal-body">
						<p>Konfirmasi kedatangan kapal tepat waktu?</p>
						<p class="text-success"><small>Terima kasih.</small></p>
					</div>
					<div class="modal-footer">
						<button value="<?= (int) $k->id; ?>" name="id" type="submit" class="btn btn-success">OK</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Konfirmasi Keterlambatan Modal -->
	<div id="konfirmasiTiba-<?= (int) $k->id; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="konfirmasiTibaTitle-<?= (int) $k->id; ?>" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="row justify-content-center">
					<div class="col-lg-10">
						<div class="card my-5">
							<div class="card-body p-0">
								<div class="row">
									<div class="col-lg-6 d-none d-lg-block bg-schedule-image"></div>
									<div class="col-lg-6">
										<div class="p-5">
											<div class="text-center">
												<h4 class="h4 text-gray-900 mb-4" id="konfirmasiTibaTitle-<?= (int) $k->id; ?>">Formulir Konfirmasi Keterlambatan</h4>
												<hr>
											</div>
											<form class="user" action="<?= base_url('home/terlambat'); ?>" method="post">
												<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
												<div class="form-group">
													<label for="terlambat-id-<?= (int) $k->id; ?>">ID</label>
													<input type="text" class="form-control form-control-user" id="terlambat-id-<?= (int) $k->id; ?>" value="<?= (int) $k->id; ?>" name="id" readonly>
												</div>
												<div class="form-group">
													<label>Sebab Keterlambatan</label>
													<div class="form-check">
														<label class="form-check-label">
															<input class="form-check-input js-delay-reason" name="keterangan" type="checkbox" value="kapal rusak">
															Kapal rusak
															<span class="form-check-sign"><span class="check"></span></span>
														</label>
													</div>
													<div class="form-check">
														<label class="form-check-label">
															<input class="form-check-input js-delay-reason" name="keterangan" type="checkbox" value="cuaca buruk">
															Cuaca buruk
															<span class="form-check-sign"><span class="check"></span></span>
														</label>
													</div>
													<div class="form-check">
														<label class="form-check-label">
															<input class="form-check-input js-delay-reason" name="keterangan" type="checkbox" value="hasil tangkapan belum mencapai target">
															Minim target
															<span class="form-check-sign"><span class="check"></span></span>
														</label>
													</div>
													<button type="submit" class="btn btn-warning btn-user btn-block btn-round">
														Konfirmasi
													</button>
													<button type="button" class="btn btn-danger btn-user btn-block btn-round" data-dismiss="modal">
														Batal
													</button>
												</div>
											</form>
											<hr>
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
<?php endforeach; ?>
