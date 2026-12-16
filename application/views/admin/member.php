<div class="jcl-page">
	<?= $this->session->flashdata('message'); ?>

	<div class="jcl-page-head">
		<div>
			<h1 class="jcl-page-title">Daftar Anggota Kapal</h1>
			<p class="jcl-page-subtitle">Akun pemilik atau nakhoda kapal yang terhubung dengan pelabuhan Anda.</p>
		</div>
		<div class="jcl-page-actions">
			<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#undangAnggota">
				<?= jcl_icon('user-plus', 16); ?>
				<span>Undang Anggota</span>
			</button>
		</div>
	</div>

	<section class="jcl-card" aria-labelledby="admin-member-table-title">
		<div class="jcl-card-header">
			<h2 id="admin-member-table-title" class="jcl-card-title">Kapal Binaan</h2>
			<span class="jcl-id-chip"><?= count($members); ?> anggota</span>
		</div>
		<div class="jcl-table-scroll" tabindex="0" role="region" aria-labelledby="admin-member-table-title">
			<table class="table jcl-table">
				<thead>
					<tr>
						<th scope="col">No</th>
						<th scope="col">Profil</th>
						<th scope="col">Nama</th>
						<th scope="col">Email</th>
						<th scope="col">Alamat</th>
						<th scope="col">No. HP/Telp</th>
						<th scope="col" class="text-right pr-4">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($members)) : ?>
						<tr>
							<td colspan="7" class="text-center text-muted py-5">Belum ada anggota kapal terdaftar. Klik Undang Anggota untuk menambahkan.</td>
						</tr>
					<?php else : ?>
						<?php $no = 1; ?>
						<?php foreach ($members as $anggota) : ?>
							<tr>
								<td class="jcl-mono"><?= $no++; ?></td>
								<td>
									<a href="#cekAnggota-<?= (int) $anggota->id; ?>" data-target="#cekAnggota-<?= (int) $anggota->id; ?>" data-toggle="modal" aria-label="Lihat profil <?= html_escape($anggota->nama); ?>">
										<img class="jcl-avatar-sm" src="<?= base_url('assets/profil/' . html_escape($anggota->gambar)); ?>" alt="Foto <?= html_escape($anggota->nama); ?>" data-toggle="tooltip" title="Lihat profil" data-placement="top" />
									</a>
								</td>
								<td class="font-weight-medium"><?= html_escape($anggota->nama); ?></td>
								<td><?= html_escape($anggota->email); ?></td>
								<td><?= html_escape($anggota->alamat); ?></td>
								<td class="jcl-mono"><?= html_escape($anggota->no_hp); ?></td>
								<td class="text-right text-nowrap">
									<a href="#cekAnggota-<?= (int) $anggota->id; ?>" data-toggle="modal" class="jcl-icon-btn jcl-icon-btn--primary" title="Lihat profil" aria-label="Lihat profil <?= html_escape($anggota->nama); ?>">
										<?= jcl_icon('eye', 17); ?>
									</a>
									<a href="#hapusAnggota-<?= (int) $anggota->id; ?>" data-toggle="modal" class="jcl-icon-btn jcl-icon-btn--danger" title="Hapus" aria-label="Hapus <?= html_escape($anggota->nama); ?>">
										<?= jcl_icon('trash', 17); ?>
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

<?php foreach ($members as $anggota) : ?>
	<!-- Detail Profil Anggota Modal -->
	<div id="cekAnggota-<?= (int) $anggota->id; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="cekAnggotaTitle-<?= (int) $anggota->id; ?>" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable jcl-modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="cekAnggotaTitle-<?= (int) $anggota->id; ?>">Profil Anggota</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-md-8">
							<div class="row">
								<div class="col-sm-4">
									<span class="jcl-dl-label">ID Kapal</span>
									<p class="jcl-dl-value jcl-mono"><?= html_escape($anggota->id_kapal); ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">Nama</span>
									<p class="jcl-dl-value"><?= html_escape($anggota->nama); ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">Email</span>
									<p class="jcl-dl-value"><?= html_escape($anggota->email); ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">Status</span>
									<p class="jcl-dl-value"><?= jcl_field_value($anggota->status); ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">Agama</span>
									<p class="jcl-dl-value"><?= jcl_field_value($anggota->agama); ?></p>
								</div>
								<div class="col-sm-4">
									<span class="jcl-dl-label">No. HP/Telp</span>
									<p class="jcl-dl-value jcl-mono"><?= jcl_field_value($anggota->no_hp); ?></p>
								</div>
								<div class="col-12">
									<span class="jcl-dl-label">Alamat</span>
									<p class="jcl-dl-value"><?= jcl_field_value($anggota->alamat); ?></p>
								</div>
								<div class="col-sm-6">
									<span class="jcl-dl-label">Negara</span>
									<p class="jcl-dl-value"><?= jcl_field_value($anggota->negara); ?></p>
								</div>
								<div class="col-sm-6">
									<span class="jcl-dl-label">Kode Pos</span>
									<p class="jcl-dl-value jcl-mono"><?= jcl_field_value($anggota->kode_pos); ?></p>
								</div>
								<div class="col-12">
									<span class="jcl-dl-label">Deskripsi</span>
									<p class="jcl-dl-value mb-0"><?= jcl_field_value($anggota->deskripsi); ?></p>
								</div>
							</div>
						</div>
						<div class="col-md-4 mt-4 mt-md-0">
							<div class="jcl-profile-card">
								<div class="jcl-profile-band" aria-hidden="true"></div>
								<div class="jcl-profile-summary">
									<img class="jcl-profile-avatar" src="<?= base_url('assets/profil/' . html_escape($anggota->gambar)); ?>" alt="Foto <?= html_escape($anggota->nama); ?>" />
									<h5 class="jcl-profile-name"><?= html_escape($anggota->nama); ?></h5>
									<p class="jcl-profile-role">Kapal ID <span class="jcl-mono"><?= html_escape($anggota->id_kapal); ?></span></p>
									<a href="<?= base_url('admin/memberView?id=' . (int) $anggota->id); ?>" class="btn btn-primary btn-block mb-2">
										<?= jcl_icon('users', 16); ?>
										<span>Lihat Daftar ABK</span>
									</a>
									<button type="button" class="btn btn-secondary btn-block" data-dismiss="modal">Tutup</button>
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
		<div class="modal-dialog modal-dialog-centered jcl-modal-sm" role="document">
			<div class="modal-content">
				<form action="<?= base_url('admin/delete'); ?>" method="post">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<div class="modal-header">
						<h4 class="modal-title" id="hapusAnggotaTitle-<?= (int) $anggota->id; ?>">Hapus Anggota</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
					</div>
					<div class="modal-body">
						<p class="mb-2">Anda yakin ingin menghapus <strong><?= html_escape($anggota->nama); ?></strong> dari daftar kapal binaan?</p>
						<p class="jcl-danger-note">Tindakan ini tidak dapat dibatalkan.</p>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
						<button type="submit" class="btn btn-danger" value="<?= (int) $anggota->relation_id; ?>" name="id">Hapus</button>
					</div>
				</form>
			</div>
		</div>
	</div>
<?php endforeach; ?>
