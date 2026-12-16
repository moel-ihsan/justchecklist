<div class="jcl-page">
	<div class="jcl-page-head">
		<div>
			<h1 class="jcl-page-title">Riwayat Jadwal</h1>
			<p class="jcl-page-subtitle">Catatan seluruh pelayaran kapal yang telah selesai dikonfirmasi.</p>
		</div>
	</div>

	<section class="jcl-card" aria-labelledby="history-table-title">
		<div class="jcl-card-header">
			<h2 id="history-table-title" class="jcl-card-title">Log Pelayaran Selesai</h2>
			<span class="jcl-id-chip"><?= count($keberangkatan); ?> riwayat</span>
		</div>
		<div class="jcl-table-scroll" tabindex="0" role="region" aria-labelledby="history-table-title">
			<table class="table jcl-table">
				<thead>
					<tr>
						<th scope="col">No</th>
						<th scope="col">Berangkat</th>
						<th scope="col">Perkiraan Tiba</th>
						<th scope="col">Kru Ikut</th>
						<th scope="col">Status</th>
						<th scope="col">Waktu Konfirmasi</th>
						<th scope="col">Ketepatan</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($keberangkatan)) : ?>
						<tr>
							<td colspan="7" class="text-center text-muted py-5">Belum ada riwayat pelayaran yang selesai.</td>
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
								<td><?= jcl_status_badge($k->keterangan); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</section>
</div>
