<div class="container-fluid p-5 mt-5">
	<div class="row justify-content-center">
		<div class="col-xl-10 col-lg-12 col-md-9">
			<div class="card o-hidden border-0 shadow-lg my-5">
				<div class="card-body p-0">
					<div class="row">
						<div class="col-lg-6 d-none d-lg-block bg-preview-image"></div>
						<div class="col-lg-6">
							<div class="p-5">
								<div class="text-center">
									<h1 class="h4 text-gray-900 mb-4">Formulir Keberangkatan</h1>
									<hr>
								</div>
								<div class="user">
									<div class="form-group">
										<label for="idKapal">ID Kapal</label>
										<input type="text" class="form-control form-control-user" id="idKapal" value="<?= html_escape($keterangan->id_kapal); ?>" readonly>
									</div>
									<div class="form-group">
										<label for="tglKeberangkatan">Keberangkatan</label>
										<input type="text" class="form-control form-control-user" id="tglKeberangkatan" value="<?= html_escape($keterangan->keberangkatan); ?>" readonly>
									</div>
									<div class="form-group">
										<label for="tglTiba">Tiba</label>
										<input type="text" class="form-control form-control-user" id="tglTiba" value="<?= html_escape($keterangan->tiba); ?>" readonly>
									</div>
									<div class="form-group">
										<label>Daftar Anggota</label>
										<div class="table-wrapper mt-4 pt-0">
											<div class="table-responsive">
												<table class="table table-striped table-hover">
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
																<td colspan="3" class="text-center text-muted">Tidak ada data anggota.</td>
															</tr>
														<?php else : ?>
															<?php foreach ($keterangan->crew_list as $anggota) : ?>
																<tr>
																	<td><?= (int) $anggota->id; ?></td>
																	<td>
																		<img class="gambar" src="<?= base_url('assets/foto/' . html_escape($anggota->foto)); ?>" alt="Foto <?= html_escape($anggota->nama); ?>" />
																	</td>
																	<td><?= html_escape($anggota->nama); ?></td>
																</tr>
															<?php endforeach; ?>
														<?php endif; ?>
													</tbody>
												</table>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-6">
											<form action="<?= base_url('admin/inbox'); ?>" method="post">
												<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
												<input type="hidden" name="id" value="<?= (int) $keterangan->id; ?>">
												<input type="hidden" name="status" value="diterima">
												<button type="submit" class="btn btn-success btn-user btn-block btn-round">Konfirmasi</button>
											</form>
										</div>
										<div class="col-md-6">
											<form action="<?= base_url('admin/inbox'); ?>" method="post">
												<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
												<input type="hidden" name="id" value="<?= (int) $keterangan->id; ?>">
												<input type="hidden" name="status" value="ditolak">
												<button type="submit" class="btn btn-danger btn-user btn-block btn-round">Tolak</button>
											</form>
										</div>
									</div>
									<a href="<?= base_url('admin/inbox'); ?>" class="btn btn-warning btn-user btn-block btn-round">
										Kembali
									</a>
								</div>
								<hr>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
