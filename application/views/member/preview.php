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
								<?php if (empty($departure)) : ?>
									<p class="text-center text-muted py-4">Belum ada data keberangkatan untuk ditampilkan.</p>
									<a href="<?= base_url('home/berangkat'); ?>" class="btn btn-primary btn-user btn-block btn-round">Buat Keberangkatan</a>
								<?php else : ?>
									<form class="user" action="<?= base_url('home'); ?>" method="get">
										<div class="form-group">
											<label for="idKapal">ID Kapal</label>
											<input type="text" class="form-control form-control-user" id="idKapal" value="<?= html_escape($departure->id_kapal); ?>" readonly>
										</div>
										<div class="form-group">
											<label for="previewBerangkat">Keberangkatan</label>
											<input type="text" class="form-control form-control-user" id="previewBerangkat" value="<?= html_escape($departure->keberangkatan); ?>" readonly>
										</div>
										<div class="form-group">
											<label for="previewTiba">Tiba</label>
											<input type="text" class="form-control form-control-user" id="previewTiba" value="<?= html_escape($departure->tiba); ?>" readonly>
										</div>
										<div class="form-group">
											<label>Daftar Anggota</label>
											<div class="table-wrapper mt-4 pt-0">
												<div class="table-responsive">
													<table class="table table-striped table-hover">
														<thead>
															<tr>
																<th scope="col">Nama</th>
																<th scope="col">No. HP</th>
															</tr>
														</thead>
														<tbody>
															<?php if (empty($departure->crew_list)) : ?>
																<tr>
																	<td colspan="2" class="text-center text-muted">Tidak ada anggota terdaftar.</td>
																</tr>
															<?php else : ?>
																<?php foreach ($departure->crew_list as $item) : ?>
																	<tr>
																		<td><?= html_escape($item->nama); ?></td>
																		<td><?= html_escape($item->noHp); ?></td>
																	</tr>
																<?php endforeach; ?>
															<?php endif; ?>
														</tbody>
													</table>
												</div>
											</div>
										</div>
										<button type="submit" class="btn btn-success btn-user btn-block btn-round">
											Ajukan
										</button>
										<a href="<?= base_url('home/berangkat'); ?>" class="btn btn-danger btn-user btn-block btn-round">
											Kembali
										</a>
									</form>
								<?php endif; ?>
								<hr>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
