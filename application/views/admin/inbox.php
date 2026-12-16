<div class="jcl-page">
	<?= $this->session->flashdata('message'); ?>

	<div class="jcl-page-head">
		<div>
			<h1 class="jcl-page-title">Pesan Masuk</h1>
			<p class="jcl-page-subtitle">Pengajuan keberangkatan kapal yang menunggu verifikasi admin pelabuhan.</p>
		</div>
		<?php if (! empty($konfirmasi)) : ?>
			<span class="jcl-status jcl-status--warning">
				<span class="jcl-status-dot" aria-hidden="true"></span>
				<span><?= count($konfirmasi); ?> menunggu konfirmasi</span>
			</span>
		<?php endif; ?>
	</div>

	<?php if (empty($konfirmasi)) : ?>
		<div class="jcl-card">
			<div class="jcl-card-body text-center py-5">
				<p class="mb-1 font-weight-medium">Tidak ada pesan masuk</p>
				<p class="text-muted mb-0">Belum ada pengajuan keberangkatan yang menunggu konfirmasi saat ini.</p>
			</div>
		</div>
	<?php else : ?>
		<div class="row">
			<?php foreach ($konfirmasi as $konfir) : ?>
				<div class="col-xl-3 col-lg-4 col-md-6 mb-4">
					<article class="jcl-inbox-card">
						<div>
							<div class="jcl-inbox-top mb-3">
								<span class="jcl-id-chip">#<?= (int) $konfir->id; ?></span>
								<?= jcl_status_badge('dalam proses'); ?>
							</div>
							<p class="mb-3" style="font-size: 13px; color: var(--jcl-text-secondary);">
								Kapal <span class="jcl-mono font-weight-medium">ID <?= html_escape($konfir->id_kapal); ?></span>
							</p>
							<div class="jcl-inbox-dates">
								<div>
									<span class="jcl-inbox-date-label">Berangkat</span>
									<span class="jcl-inbox-date-val"><?= html_escape(jcl_date_id($konfir->keberangkatan)); ?></span>
								</div>
								<div>
									<span class="jcl-inbox-date-label">Tiba</span>
									<span class="jcl-inbox-date-val"><?= html_escape(jcl_date_id($konfir->tiba)); ?></span>
								</div>
							</div>
						</div>
						<a href="<?= base_url('admin/pesan?id=' . (int) $konfir->id); ?>" class="btn btn-primary btn-block">
							<?= jcl_icon('eye', 16); ?>
							<span>Periksa Pengajuan</span>
						</a>
					</article>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>
