<div class="jcl-page">
	<?= $this->session->flashdata('message'); ?>

	<div class="jcl-page-head">
		<div>
			<h1 class="jcl-page-title">Formulir Keberangkatan</h1>
			<p class="jcl-page-subtitle">Tentukan tanggal berlayar, perkiraan tiba, dan centang anggota kru yang ikut melaut.</p>
		</div>
	</div>

	<div class="jcl-split-card">
		<div class="row no-gutters">
			<div class="col-lg-5 d-none d-lg-block jcl-split-media jcl-split-media--schedule">
				<div class="jcl-split-caption">
					<h2>Pengajuan Izin Berlayar</h2>
					<p>Data keberangkatan akan dikirim ke admin pelabuhan untuk diverifikasi sebelum kapal bertolak.</p>
				</div>
			</div>
			<div class="col-lg-7">
				<div class="jcl-card-body">
					<form action="<?= base_url('home/insertBerangkat'); ?>" method="post">
						<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

						<div class="form-group">
							<label for="idkapal" class="jcl-field-label">ID Kapal</label>
							<input type="text" class="form-control jcl-mono" id="idkapal" name="idkapal" value="<?= html_escape($user['id_kapal']); ?>" readonly>
						</div>

						<div class="row">
							<div class="col-sm-6">
								<div class="form-group">
									<label for="tgl-keberangkatan" class="jcl-field-label">Tanggal keberangkatan</label>
									<input type="text" id="tgl-keberangkatan" class="form-control date-picker jcl-mono" name="Keberangkatan" placeholder="Pilih tanggal (BB/HH/TTTT)" autocomplete="off" required>
								</div>
							</div>
							<div class="col-sm-6">
								<div class="form-group">
									<label for="tgl-tiba" class="jcl-field-label">Perkiraan tanggal tiba</label>
									<input type="text" id="tgl-tiba" class="form-control date-picker jcl-mono" name="Tiba" placeholder="Pilih tanggal (BB/HH/TTTT)" autocomplete="off" required>
								</div>
							</div>
						</div>

						<div class="form-group mt-2">
							<span class="jcl-field-label">Pilih kru yang ikut berlayar</span>
							<div class="jcl-card">
								<div class="jcl-table-scroll" tabindex="0" role="region" aria-label="Daftar kru kapal">
									<table class="table jcl-table">
										<thead>
											<tr>
												<th scope="col">Nama</th>
												<th scope="col">No. HP</th>
												<th scope="col" class="text-center">Ikut</th>
											</tr>
										</thead>
										<tbody>
											<?php if (empty($anggota)) : ?>
												<tr>
													<td colspan="3" class="text-center text-muted py-4">Belum ada anggota kapal. Tambahkan anggota terlebih dahulu di menu Anggota.</td>
												</tr>
											<?php else : ?>
												<?php foreach ($anggota as $item) : ?>
													<tr>
														<td class="font-weight-medium"><?= html_escape($item->nama); ?></td>
														<td class="jcl-mono"><?= html_escape($item->noHp); ?></td>
														<td class="text-center">
															<input type="checkbox" class="jcl-checkbox" id="anggota-<?= (int) $item->id; ?>" name="anggotaIkut[]" value="<?= (int) $item->id; ?>" aria-label="Pilih <?= html_escape($item->nama); ?>">
														</td>
													</tr>
												<?php endforeach; ?>
											<?php endif; ?>
										</tbody>
									</table>
								</div>
							</div>
						</div>

						<button type="submit" class="btn btn-primary btn-block mt-4">
							<?= jcl_icon('ship', 16); ?>
							<span>Kirim Pengajuan Keberangkatan</span>
						</button>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
