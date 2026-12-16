<div class="container-fluid p-5 mt-5">
	<div class="row justify-content-center">
		<div class="col-xl-10 col-lg-12 col-md-9">
			<?= $this->session->flashdata('message'); ?>
			<div class="card o-hidden border-0 shadow-lg my-5">
				<div class="card-body p-0">
					<div class="row">
						<div class="col-lg-6 d-none d-lg-block bg-schedule-image"></div>
						<div class="col-lg-6">
							<div class="p-5">
								<div class="text-center">
									<h1 class="h4 text-gray-900 text-uppercase mb-4">Formulir Keberangkatan</h1>
									<hr>
								</div>
								<form class="user" action="<?= base_url('home/insertBerangkat'); ?>" method="post">
									<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
									<div class="form-group">
										<label for="idkapal" class="jcl-field-label">ID Kapal</label>
										<input type="text" class="form-control form-control-user" id="idkapal" name="idkapal" value="<?= html_escape($user['id_kapal']); ?>" readonly>
									</div>
									<div class="form-group">
										<label for="tgl-keberangkatan" class="jcl-field-label">Keberangkatan</label>
										<input type="text" id="tgl-keberangkatan" class="form-control date-picker" name="Keberangkatan" placeholder="Masukkan Jadwal..." data-datepicker-color="primary" autocomplete="off" required>
									</div>
									<div class="form-group">
										<label for="tgl-tiba" class="jcl-field-label">Tiba</label>
										<input type="text" id="tgl-tiba" class="form-control date-picker" name="Tiba" placeholder="Masukkan Jadwal..." data-datepicker-color="primary" autocomplete="off" required>
									</div>
									<div class="form-group mt-4">
										<span class="jcl-field-label d-block">ID Anggota</span>
										<div class="table-wrapper mt-0">
											<div class="table-responsive">
												<table class="table table-striped table-hover">
													<thead>
														<tr>
															<th scope="col">Nama</th>
															<th scope="col">No. HP</th>
															<th scope="col">Aksi</th>
														</tr>
													</thead>
													<tbody>
														<?php if (empty($anggota)) : ?>
															<tr>
																<td colspan="3" class="text-center text-muted">Belum ada anggota kapal. Tambahkan anggota terlebih dahulu.</td>
															</tr>
														<?php else : ?>
															<?php foreach ($anggota as $item) : ?>
																<tr>
																	<td><?= html_escape($item->nama); ?></td>
																	<td><?= html_escape($item->noHp); ?></td>
																	<td>
																		<span class="custom-checkbox">
																			<input type="checkbox" id="anggota-<?= (int) $item->id; ?>" name="anggotaIkut[]" value="<?= (int) $item->id; ?>">
																			<label for="anggota-<?= (int) $item->id; ?>" aria-label="Pilih <?= html_escape($item->nama); ?>"></label>
																		</span>
																	</td>
																</tr>
															<?php endforeach; ?>
														<?php endif; ?>
													</tbody>
												</table>
											</div>
										</div>
									</div>
									<button type="submit" class="btn btn-primary btn-user btn-block btn-round">
										Kirim
									</button>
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
