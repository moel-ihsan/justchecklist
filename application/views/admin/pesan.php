<!-- Admin departure verification view -->
<div class="jcl-page">
	<div class="jcl-page-head">
		<div>
			<h1 class="jcl-page-title">Verifikasi Pengajuan Keberangkatan</h1>
			<p class="jcl-page-subtitle">Periksa jadwal dan daftar kru sebelum menyetujui atau menolak izin berlayar.</p>
		</div>
		<div class="jcl-page-actions">
			<a href="<?= base_url('admin/inbox'); ?>" class="btn btn-secondary">
				<?= jcl_icon('arrow-left', 16); ?>
				<span>Kembali ke Pesan Masuk</span>
			</a>
		</div>
	</div>

	<div class="jcl-split-card">
		<div class="row no-gutters">
			<div class="col-lg-5 d-none d-lg-block jcl-split-media jcl-split-media--preview">
				<div class="jcl-split-caption">
					<h2>Pengajuan #<?= (int) $keterangan->id; ?></h2>
					<p>Kapal ID <?= html_escape($keterangan->id_kapal); ?>. Pastikan seluruh kru terdata sebelum konfirmasi.</p>
				</div>
			</div>
			<div class="col-lg-7">
				<div class="jcl-card-body">
					<div class="d-flex align-items-center justify-content-between mb-4">
						<span class="jcl-id-chip">#<?= (int) $keterangan->id; ?></span>
						<?= jcl_status_badge($keterangan->status); ?>
					</div>

					<div class="row">
						<div class="col-sm-4">
							<span class="jcl-dl-label">ID Kapal</span>
							<p class="jcl-dl-value jcl-mono"><?= html_escape($keterangan->id_kapal); ?></p>
						</div>
						<div class="col-sm-4">
							<span class="jcl-dl-label">Tanggal Berangkat</span>
							<p class="jcl-dl-value jcl-mono"><?= html_escape(jcl_date_id($keterangan->keberangkatan)); ?></p>
						</div>
						<div class="col-sm-4">
							<span class="jcl-dl-label">Perkiraan Tiba</span>
							<p class="jcl-dl-value jcl-mono"><?= html_escape(jcl_date_id($keterangan->tiba)); ?></p>
						</div>
					</div>

					<div class="mt-2 mb-4">
						<span class="jcl-dl-label mb-2">Daftar Kru yang Ikut Berlayar</span>
						<div class="jcl-card">
							<div class="jcl-table-scroll" tabindex="0" role="region" aria-label="Daftar kru yang ikut berlayar">
								<table class="table jcl-table">
									<thead>
										<tr>
											<th scope="col">ID</th>
											<th scope="col">Foto</th>
											<th scope="col">Nama</th>
										</tr>
									</thead>
									<tbody>
										<?php if (empty($keterangan->crew_list)) : ?>
											<tr>
												<td colspan="3" class="text-center text-muted py-4">Tidak ada data anggota.</td>
											</tr>
										<?php else : ?>
											<?php foreach ($keterangan->crew_list as $anggota) : ?>
												<tr>
													<td class="jcl-mono">#<?= (int) $anggota->id; ?></td>
													<td>
														<img class="jcl-avatar-sm" src="<?= base_url('assets/foto/' . html_escape($anggota->foto)); ?>" alt="Foto <?= html_escape($anggota->nama); ?>" />
													</td>
													<td class="font-weight-medium"><?= html_escape($anggota->nama); ?></td>
												</tr>
											<?php endforeach; ?>
										<?php endif; ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-6 mb-2 mb-sm-0">
							<form action="<?= base_url('admin/inbox'); ?>" method="post">
								<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
								<input type="hidden" name="id" value="<?= (int) $keterangan->id; ?>">
								<input type="hidden" name="status" value="diterima">
								<button type="submit" class="btn btn-success btn-block">
									<?= jcl_icon('check-circle', 16); ?>
									<span>Setujui Keberangkatan</span>
								</button>
							</form>
						</div>
						<div class="col-sm-6">
							<form action="<?= base_url('admin/inbox'); ?>" method="post">
								<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
								<input type="hidden" name="id" value="<?= (int) $keterangan->id; ?>">
								<input type="hidden" name="status" value="ditolak">
								<button type="submit" class="btn btn-danger btn-block">
									<?= jcl_icon('alert-circle', 16); ?>
									<span>Tolak Pengajuan</span>
								</button>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
