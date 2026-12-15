	</main>
	<footer class="footer footer-default bg-dark">
		<div class="container text-light">
			<nav aria-label="Footer navigation">
				<ul>
					<li>
						<a href="<?= base_url('admin'); ?>">
							@ copy JUST CHECK LIST
						</a>
					</li>
				</ul>
			</nav>
			<div class="copyright" id="copyright">
				&copy; <span data-current-year></span>, Designed by
				<a href="<?= base_url('admin'); ?>"> KELOMPOK C DY</a>. Coded by
				<a href="<?= base_url('admin'); ?>">RPL2019</a>.
			</div>
		</div>
	</footer>

	<!-- Undang Anggota Modal -->
	<div id="undangAnggota" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="undangAnggotaTitle" aria-hidden="true">
		<div class="modal-dialog jcl-modal-sm" role="document">
			<div class="modal-content">
				<form action="<?= base_url('admin/index'); ?>" method="post">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<div class="modal-header">
						<h4 class="modal-title" id="undangAnggotaTitle">Undang Anggota</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
					</div>
					<div class="modal-body">
						<div class="col-md-12 p-1">
							<div class="form-group">
								<label for="invite-member-name">Cari Anggota</label>
								<input type="search" id="invite-member-name" name="nama" class="form-control" placeholder="Nama" required>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="submit" class="btn btn-success">OK</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<script src="<?= base_url('assets/js/core/jquery.min.js'); ?>"></script>
	<script src="<?= base_url('assets/js/core/popper.min.js'); ?>"></script>
	<script src="<?= base_url('assets/js/core/bootstrap.min.js'); ?>"></script>
	<script src="<?= base_url('assets/js/plugins/bootstrap-datepicker.js'); ?>"></script>
	<script src="<?= base_url('assets/js/now-ui-kit.js?v=1.3.0'); ?>"></script>
	<script src="<?= base_url('assets/vendor/chart.js/Chart.min.js'); ?>"></script>
	<script src="<?= base_url('assets/js/app.js'); ?>"></script>
</body>

</html>
