<div class="container-fluid p-5 mt-5 jcl-min-h-screen">
	<?= $this->session->flashdata('message'); ?>
	<?php if (empty($konfirmasi)) : ?>
		<div class="card shadow-sm text-center p-5">
			<div class="card-body">
				<h4 class="card-title mb-2">Tidak ada pesan masuk</h4>
				<p class="text-muted mb-0">Belum ada pengajuan keberangkatan yang menunggu konfirmasi.</p>
			</div>
		</div>
	<?php else : ?>
		<div class="row">
			<?php foreach ($konfirmasi as $konfir) : ?>
				<div class="col-xl-3 col-md-6 mb-4">
					<div class="card card-nav-tabs text-center p-1">
						<div class="mt-3 card-header card-header-primary"></div>
						<div class="card-body">
							<h4 class="card-title">ID <?= (int) $konfir->id; ?></h4>
							<a href="<?= base_url('admin/pesan?id=' . (int) $konfir->id); ?>" class="btn btn-primary">Periksa</a>
							<span class="badge badge-danger badge-counter jcl-badge-float">1</span>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>
