<div class="jcl-page">
	<div class="jcl-page-head">
		<div>
			<h1 class="jcl-page-title">Ringkasan Pengajuan Keberangkatan</h1>
			<p class="jcl-page-subtitle">Pengajuan Anda telah tercatat dan menunggu konfirmasi admin pelabuhan</p>
		</div>
	</div>

	<div class="jcl-split-card">
		<div class="row no-gutters">
			<div class="col-lg-5 d-none d-lg-block jcl-split-media jcl-split-media--preview">
				<div class="jcl-split-caption">
					<h2>Pengajuan Tercatat</h2>
					<p>Pantau status persetujuan pada menu Jadwal &rarr; Konfirmasi Tiba.</p>
				</div>
			</div>
			<div class="col-lg-7">
				<div class="jcl-card-body">
					<?php if (empty($departure)) : ?>
						<p class="text-center text-muted py-4">Belum ada data keberangkatan untuk ditampilkan</p>
						<a href="<?= base_url('home/berangkat'); ?>" class="btn btn-primary btn-block">Buat Pengajuan Keberangkatan</a>
					<?php else : ?>
						<div class="alert alert-success jcl-alert mb-4" role="status">
							<span class="jcl-alert-icon" aria-hidden="true"><?= jcl_icon('check-circle', 18); ?></span>
							<span class="jcl-alert-text">Pengajuan keberangkatan <strong>#<?= (int) $departure->id; ?></strong> berhasil dikirim dan sedang menunggu konfirmasi admin</span>
						</div>

						<div class="row">
							<div class="col-sm-4">
								<span class="jcl-dl-label">ID Kapal</span>
								<p class="jcl-dl-value jcl-mono"><?= html_escape($departure->id_kapal); ?></p>
							</div>
							<div class="col-sm-4">
								<span class="jcl-dl-label">Tanggal Berangkat</span>
								<p class="jcl-dl-value jcl-mono"><?= html_escape(jcl_date_id($departure->keberangkatan)); ?></p>
							</div>
							<div class="col-sm-4">
								<span class="jcl-dl-label">Perkiraan Tiba</span>
								<p class="jcl-dl-value jcl-mono"><?= html_escape(jcl_date_id($departure->tiba)); ?></p>
							</div>
						</div>

						<div class="mt-2 mb-4">
							<span class="jcl-dl-label mb-2">Daftar Kru Terdaftar</span>
							<div class="jcl-card">
								<div class="jcl-table-scroll" tabindex="0" role="region" aria-label="Daftar kru terdaftar">
									<table class="table jcl-table">
										<thead>
											<tr>
												<th scope="col">Nama</th>
												<th scope="col">No. HP</th>
											</tr>
										</thead>
										<tbody>
											<?php if (empty($departure->crew_list)) : ?>
												<tr>
													<td colspan="2" class="text-center text-muted py-4">Tidak ada anggota terdaftar</td>
												</tr>
											<?php else : ?>
												<?php foreach ($departure->crew_list as $item) : ?>
													<tr>
														<td class="font-weight-medium"><?= html_escape($item->nama); ?></td>
														<td class="jcl-mono"><?= html_escape($item->noHp); ?></td>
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
								<a href="<?= base_url('home/tiba'); ?>" class="btn btn-primary btn-block">Lihat Status di Jadwal Tiba</a>
							</div>
							<div class="col-sm-6">
								<a href="<?= base_url('home'); ?>" class="btn btn-secondary btn-block">Kembali ke Beranda</a>
							</div>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>
