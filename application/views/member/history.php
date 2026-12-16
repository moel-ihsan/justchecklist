<div class="container-fluid p-5 mt-5 jcl-min-h-screen">
	<div class="table-wrapper shadow-lg">
		<div class="table-title">
			<div class="row">
				<div class="col-sm-6">
					<h2>RIWAYAT <b>JADWAL</b></h2>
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
						<th scope="col">Waktu Konfirmasi</th>
						<th scope="col">Keterangan</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($keberangkatan)) : ?>
						<tr>
							<td colspan="7" class="text-center text-muted py-4">Belum ada riwayat pelayaran yang selesai.</td>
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
								<?php elseif ($k->status === 'ditolak') : ?>
									<td><span class="badge badge-danger text-light"><?= html_escape($k->status); ?></span></td>
								<?php else : ?>
									<td><span class="badge badge-warning text-light"><?= html_escape($k->status); ?></span></td>
								<?php endif; ?>
								<td><?= html_escape(date('H:i:s, d M Y', strtotime($k->waktu_konfirmasi))); ?></td>
								<td><?= html_escape($k->keterangan === 'On Time' ? 'Tepat Waktu' : $k->keterangan); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
