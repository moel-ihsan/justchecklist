	</main>
	<footer class="jcl-footer">
		<div class="jcl-footer-inner">
			<a href="<?= base_url('admin'); ?>">JustCheckList</a>
			<div id="copyright">
				&copy; <span data-current-year><?= date('Y'); ?></span>, Dirancang oleh
				<a href="<?= base_url('admin'); ?>">KELOMPOK C DY</a>. Dikembangkan oleh
				<a href="<?= base_url('admin'); ?>">RPL2019</a>.
			</div>
		</div>
	</footer>

	<!-- Undang Anggota Modal -->
	<div id="undangAnggota" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="undangAnggotaTitle" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered jcl-modal-sm" role="document">
			<div class="modal-content">
				<form action="<?= base_url('admin/index'); ?>" method="post">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<div class="modal-header">
						<h4 class="modal-title" id="undangAnggotaTitle">Undang Anggota Kapal</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
					</div>
					<div class="modal-body">
						<?php if (empty($invitable_members)) : ?>
							<p class="text-muted mb-0">Semua akun anggota kapal yang terdaftar sudah terhubung dengan pelabuhan Anda.</p>
						<?php else : ?>
							<div class="form-group mb-0">
								<label for="invite-member-name" class="jcl-field-label">Pilih akun anggota kapal</label>
								<select id="invite-member-name" name="nama" class="form-control jcl-select" required>
									<option value="" disabled selected>Pilih anggota terdaftar</option>
									<?php foreach ($invitable_members as $cand) : ?>
										<option value="<?= html_escape($cand->nama); ?>">
											<?= html_escape($cand->nama); ?> (ID Kapal #<?= (int) $cand->id_kapal; ?> - <?= html_escape($cand->email); ?>)
										</option>
									<?php endforeach; ?>
								</select>
							</div>
						<?php endif; ?>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
						<button type="submit" class="btn btn-primary"<?= empty($invitable_members) ? ' disabled' : ''; ?>>Tambahkan</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<script src="<?= base_url('assets/js/core/jquery.min.js'); ?>"></script>
	<script src="<?= base_url('assets/js/core/popper.min.js'); ?>"></script>
	<script src="<?= base_url('assets/js/core/bootstrap.min.js'); ?>"></script>
	<script src="<?= base_url('assets/js/plugins/bootstrap-datepicker.js'); ?>"></script>
	<script src="<?= base_url('assets/vendor/chart.js/Chart.min.js'); ?>"></script>
	<script src="<?= jcl_asset('assets/js/app.js'); ?>"></script>
</body>

</html>
