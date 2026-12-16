<div class="jcl-page">
	<?= $this->session->flashdata('message'); ?>

	<div class="jcl-page-head">
		<div>
			<h1 class="jcl-page-title">Konfirmasi Jadwal Tiba</h1>
			<p class="jcl-page-subtitle">Laporkan kedatangan kapal tepat waktu atau catat penyebab keterlambatan.</p>
		</div>
		<div class="jcl-page-actions">
			<a href="<?= base_url('home/berangkat'); ?>" class="btn btn-primary">
				<?= jcl_icon('plus', 16); ?>
				<span>Ajukan Keberangkatan</span>
			</a>
		</div>
	</div>

	<section class="jcl-card" aria-labelledby="tiba-table-title">
		<div class="jcl-card-header">
			<h2 id="tiba-table-title" class="jcl-card-title">Daftar Pelayaran Aktif</h2>
			<span class="jcl-id-chip"><?= count($keberangkatan); ?> jadwal</span>
		</div>
		<div class="jcl-table-scroll" tabindex="0" role="region" aria-labelledby="tiba-table-title">
			<table class="table jcl-table">
				<thead>
					<tr>
						<th scope="col">No</th>
						<th scope="col">Berangkat</th>
						<th scope="col">Perkiraan Tiba</th>
						<th scope="col">Kru Ikut</th>
						<th scope="col">Status</th>
						<th scope="col">Waktu Konfirmasi</th>
						<th scope="col" class="text-right">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($keberangkatan)) : ?>
						<tr>
							<td colspan="7" class="text-center text-muted py-5">Tidak ada jadwal tiba yang menunggu konfirmasi.</td>
						</tr>
					<?php else : ?>
						<?php $no = 1; ?>
						<?php foreach ($keberangkatan as $k) : ?>
							<tr>
								<td class="jcl-mono"><?= $no++; ?></td>
								<td class="jcl-mono jcl-date-cell"><?= html_escape(jcl_date_id($k->keberangkatan)); ?></td>
								<td class="jcl-mono jcl-date-cell"><?= html_escape(jcl_date_id($k->tiba)); ?></td>
								<td>
									<div class="jcl-avatar-stack">
										<?php foreach ($k->crew_list as $anggota) : ?>
											<img class="jcl-avatar-sm" src="<?= base_url('assets/foto/' . html_escape($anggota->foto)); ?>" alt="Foto <?= html_escape($anggota->nama); ?>" data-toggle="tooltip" title="<?= html_escape($anggota->nama); ?>" />
										<?php endforeach; ?>
									</div>
								</td>
								<td><?= jcl_status_badge($k->status); ?></td>
								<td class="jcl-mono jcl-date-cell"><?= html_escape(jcl_date_id($k->waktu_konfirmasi, TRUE)); ?></td>
								<td class="text-right text-nowrap">
									<?php if ($k->status === 'diterima') : ?>
										<?php if (strtotime($k->tiba) > time()) : ?>
											<a href="#konfirmasiTepat-<?= (int) $k->id; ?>" class="btn btn-sm btn-primary" data-toggle="modal">
												<?= jcl_icon('check-circle', 15); ?>
												<span>Konfirmasi Tiba</span>
											</a>
										<?php else : ?>
											<a href="#konfirmasiTiba-<?= (int) $k->id; ?>" class="btn btn-sm btn-warning" data-toggle="modal">
												<?= jcl_icon('clock', 15); ?>
												<span>Lapor Terlambat</span>
											</a>
										<?php endif; ?>
									<?php elseif ($k->status === 'ditolak') : ?>
										<a href="#hapusAnggota-<?= (int) $k->id; ?>" class="jcl-icon-btn jcl-icon-btn--danger" data-toggle="modal" title="Hapus pengajuan ditolak" aria-label="Hapus pengajuan ditolak">
											<?= jcl_icon('trash', 17); ?>
										</a>
									<?php else : ?>
										<span class="text-muted" style="font-size: 13px;">Menunggu admin</span>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</section>
</div>

<?php foreach ($keberangkatan as $k) : ?>
	<!-- Hapus Pengajuan Ditolak Modal -->
	<div id="hapusAnggota-<?= (int) $k->id; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapusTibaTitle-<?= (int) $k->id; ?>" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered jcl-modal-sm" role="document">
			<div class="modal-content">
				<form action="<?= base_url('home/hapustiba'); ?>" method="post">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<div class="modal-header">
						<h4 class="modal-title" id="hapusTibaTitle-<?= (int) $k->id; ?>">Hapus Pengajuan</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
					</div>
					<div class="modal-body">
						<p class="mb-2">Anda yakin ingin menghapus pengajuan keberangkatan ini?</p>
						<p class="jcl-danger-note">Tindakan ini tidak dapat dibatalkan.</p>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
						<button type="submit" class="btn btn-danger" name="tolak" value="<?= (int) $k->id; ?>">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Konfirmasi Tiba Tepat Waktu Modal -->
	<div id="konfirmasiTepat-<?= (int) $k->id; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="konfirmasiTepatTitle-<?= (int) $k->id; ?>" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered jcl-modal-sm" role="document">
			<div class="modal-content">
				<form action="<?= base_url('home/tiba'); ?>" method="post">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<div class="modal-header">
						<h4 class="modal-title" id="konfirmasiTepatTitle-<?= (int) $k->id; ?>">Konfirmasi Kedatangan</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
					</div>
					<div class="modal-body">
						<p class="mb-1">Konfirmasi bahwa kapal telah tiba tepat waktu untuk jadwal <span class="jcl-id-chip">#<?= (int) $k->id; ?></span>?</p>
						<p class="text-muted mb-0" style="font-size: 13px;">Data pelayaran akan dipindahkan ke riwayat jadwal.</p>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
						<button value="<?= (int) $k->id; ?>" name="id" type="submit" class="btn btn-success">Konfirmasi Tiba</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Konfirmasi Keterlambatan Modal -->
	<div id="konfirmasiTiba-<?= (int) $k->id; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="konfirmasiTibaTitle-<?= (int) $k->id; ?>" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered jcl-modal-sm" role="document">
			<div class="modal-content">
				<form action="<?= base_url('home/terlambat'); ?>" method="post">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<div class="modal-header">
						<h4 class="modal-title" id="konfirmasiTibaTitle-<?= (int) $k->id; ?>">Konfirmasi Keterlambatan</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
					</div>
					<div class="modal-body">
						<div class="form-group">
							<label for="terlambat-id-<?= (int) $k->id; ?>" class="jcl-field-label">ID Keberangkatan</label>
							<input type="text" class="form-control jcl-mono" id="terlambat-id-<?= (int) $k->id; ?>" value="<?= (int) $k->id; ?>" name="id" readonly>
						</div>
						<div class="form-group mb-0">
							<span class="jcl-field-label">Pilih penyebab keterlambatan</span>
							<label class="jcl-check-option">
								<input class="jcl-checkbox js-delay-reason" name="keterangan" type="checkbox" value="kapal rusak">
								<span>Kapal rusak</span>
							</label>
							<label class="jcl-check-option">
								<input class="jcl-checkbox js-delay-reason" name="keterangan" type="checkbox" value="cuaca buruk">
								<span>Cuaca buruk</span>
							</label>
							<label class="jcl-check-option mb-0">
								<input class="jcl-checkbox js-delay-reason" name="keterangan" type="checkbox" value="hasil tangkapan belum mencapai target">
								<span>Hasil tangkapan belum mencapai target</span>
							</label>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
						<button type="submit" class="btn btn-primary">Kirim Konfirmasi</button>
					</div>
				</form>
			</div>
		</div>
	</div>
<?php endforeach; ?>
