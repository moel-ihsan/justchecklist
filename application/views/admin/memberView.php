<div class="jcl-page">
	<div class="jcl-page-head">
		<div>
			<h1 class="jcl-page-title">Daftar ABK Kapal</h1>
			<p class="jcl-page-subtitle">Rincian awak kapal yang terdaftar di bawah anggota kapal terpilih.</p>
		</div>
		<div class="jcl-page-actions">
			<a href="<?= base_url('admin/member'); ?>" class="btn btn-secondary">
				<?= jcl_icon('arrow-left', 16); ?>
				<span>Kembali ke Daftar Anggota</span>
			</a>
		</div>
	</div>

	<section class="jcl-card" aria-labelledby="admin-crew-table-title">
		<div class="jcl-card-header">
			<h2 id="admin-crew-table-title" class="jcl-card-title">Awak Buah Kapal</h2>
			<span class="jcl-id-chip"><?= count($lihatanggota); ?> orang</span>
		</div>
		<div class="jcl-table-scroll" tabindex="0" role="region" aria-labelledby="admin-crew-table-title">
			<table class="table jcl-table">
				<thead>
					<tr>
						<th scope="col">No</th>
						<th scope="col">Foto</th>
						<th scope="col">Nama</th>
						<th scope="col">Email</th>
						<th scope="col">Alamat</th>
						<th scope="col">No. HP/Telp</th>
						<th scope="col" class="text-right">Detail</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($lihatanggota)) : ?>
						<tr>
							<td colspan="7" class="text-center text-muted py-5">Belum ada data ABK untuk kapal ini.</td>
						</tr>
					<?php else : ?>
						<?php $no = 1; ?>
						<?php foreach ($lihatanggota as $lihat) : ?>
							<tr>
								<td class="jcl-mono"><?= $no++; ?></td>
								<td>
									<a href="#cekAnggota-<?= (int) $lihat->id; ?>" data-toggle="modal" aria-label="Lihat profil <?= html_escape($lihat->nama); ?>">
										<img class="jcl-avatar-sm" src="<?= base_url('assets/foto/' . html_escape($lihat->foto)); ?>" alt="Foto <?= html_escape($lihat->nama); ?>" data-toggle="tooltip" title="Lihat profil" data-placement="top" />
									</a>
								</td>
								<td class="font-weight-medium"><?= html_escape($lihat->nama); ?></td>
								<td><?= html_escape($lihat->email); ?></td>
								<td><?= html_escape($lihat->alamat); ?></td>
								<td class="jcl-mono"><?= html_escape($lihat->noHp); ?></td>
								<td class="text-right">
									<a href="#cekAnggota-<?= (int) $lihat->id; ?>" data-toggle="modal" class="jcl-icon-btn jcl-icon-btn--primary" title="Lihat profil" aria-label="Lihat profil <?= html_escape($lihat->nama); ?>">
										<?= jcl_icon('eye', 17); ?>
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

<?php foreach ($lihatanggota as $lihat) : ?>
	<div id="cekAnggota-<?= (int) $lihat->id; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="cekCrewTitle-<?= (int) $lihat->id; ?>" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable jcl-modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="cekCrewTitle-<?= (int) $lihat->id; ?>">Profil ABK</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-md-8">
							<div class="row">
								<div class="col-sm-4">
									<span class="jcl-dl-label">ID</span>
									<p class="jcl-dl-value jcl-mono">#<?= (int) $lihat->id; ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">Nama</span>
									<p class="jcl-dl-value"><?= html_escape($lihat->nama); ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">Agama</span>
									<p class="jcl-dl-value"><?= jcl_field_value($lihat->agama); ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">Status</span>
									<p class="jcl-dl-value"><?= jcl_field_value($lihat->status); ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">Email</span>
									<p class="jcl-dl-value"><?= jcl_field_value($lihat->email); ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">No. HP/Telp</span>
									<p class="jcl-dl-value jcl-mono"><?= jcl_field_value($lihat->noHp); ?></p>
								</div>
								<div class="col-12">
									<span class="jcl-dl-label">Alamat</span>
									<p class="jcl-dl-value"><?= jcl_field_value($lihat->alamat); ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">Negara</span>
									<p class="jcl-dl-value"><?= jcl_field_value($lihat->negara); ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">Kota/Kabupaten</span>
									<p class="jcl-dl-value"><?= jcl_field_value($lihat->kotakabupaten); ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">Kode Pos</span>
									<p class="jcl-dl-value jcl-mono"><?= jcl_field_value($lihat->kodepos); ?></p>
								</div>
								<div class="col-12">
									<span class="jcl-dl-label">Deskripsi</span>
									<p class="jcl-dl-value mb-0"><?= jcl_field_value($lihat->deskripsi); ?></p>
								</div>
							</div>
						</div>
						<div class="col-md-4 mt-4 mt-md-0">
							<div class="jcl-profile-card">
								<div class="jcl-profile-band" aria-hidden="true"></div>
								<div class="jcl-profile-summary">
									<img class="jcl-profile-avatar" src="<?= base_url('assets/foto/' . html_escape($lihat->foto)); ?>" alt="Foto <?= html_escape($lihat->nama); ?>">
									<h5 class="jcl-profile-name"><?= html_escape($lihat->nama); ?></h5>
									<p class="jcl-profile-role">Awak Kapal</p>
									<button type="button" class="btn btn-secondary btn-block" data-dismiss="modal">Tutup</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php endforeach; ?>
