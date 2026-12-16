<div class="jcl-page">
	<?= $this->session->flashdata('message'); ?>

	<div class="jcl-page-head">
		<div>
			<h1 class="jcl-page-title">Ringkasan Operasional</h1>
			<p class="jcl-page-subtitle">Pantauan aktivitas keberangkatan, jumlah nelayan, dan ketepatan waktu armada.</p>
		</div>
	</div>

	<div class="row mb-4">
		<div class="col-md-4 mb-3 mb-md-0">
			<div class="jcl-stat-card">
				<div class="jcl-stat-label">
					<span class="jcl-status-dot" style="color: var(--jcl-primary);" aria-hidden="true"></span>
					<span>Total keberangkatan</span>
				</div>
				<div class="jcl-stat-value">
					<?= (int) $total_keberangkatan; ?><span class="jcl-stat-unit">kapal</span>
				</div>
				<div class="jcl-stat-note">Tercatat pada log pelabuhan</div>
			</div>
		</div>

		<div class="col-md-4 mb-3 mb-md-0">
			<div class="jcl-stat-card">
				<div class="jcl-stat-label">
					<span class="jcl-status-dot" style="color: var(--jcl-warning);" aria-hidden="true"></span>
					<span>Jumlah nelayan</span>
				</div>
				<div class="jcl-stat-value">
					<?= (int) $total_nelayan; ?><span class="jcl-stat-unit">orang</span>
				</div>
				<div class="jcl-stat-note">Kru dan nakhoda terdaftar</div>
			</div>
		</div>

		<div class="col-md-4">
			<div class="jcl-stat-card">
				<div class="jcl-stat-label">
					<span class="jcl-status-dot" style="color: var(--jcl-danger);" aria-hidden="true"></span>
					<span>Kasus keterlambatan</span>
				</div>
				<div class="jcl-stat-value">
					<?= (int) $total_keterlambatan; ?><span class="jcl-stat-unit">kapal</span>
				</div>
				<div class="jcl-stat-note">Kedatangan melewati jadwal tiba</div>
			</div>
		</div>
	</div>

	<div class="row mb-4">
		<div class="col-lg-7 mb-4 mb-lg-0">
			<section class="jcl-card h-100" aria-labelledby="chart-departure-title">
				<div class="jcl-card-header">
					<div>
						<h2 id="chart-departure-title" class="jcl-card-title">Keberangkatan Bulanan</h2>
						<p class="jcl-card-meta">Jumlah kapal yang berlayar per bulan</p>
					</div>
				</div>
				<div class="jcl-card-body">
					<div class="jcl-chart-wrap">
						<canvas
							id="bar-chart"
							aria-label="Statistik kapal yang berlayar per bulan"
							role="img"
							data-labels="<?= html_escape(json_encode($bulan)); ?>"
							data-values="<?= html_escape(json_encode($jumlah_nelayan_berlayar)); ?>"
						></canvas>
					</div>
				</div>
			</section>
		</div>

		<div class="col-lg-5">
			<section class="jcl-card h-100" aria-labelledby="chart-delay-title">
				<div class="jcl-card-header">
					<div>
						<h2 id="chart-delay-title" class="jcl-card-title">Faktor Keterlambatan</h2>
						<p class="jcl-card-meta">Sebaran penyebab keterlambatan kapal</p>
					</div>
				</div>
				<div class="jcl-card-body">
					<div class="jcl-chart-wrap">
						<canvas
							id="line-chart"
							aria-label="Statistik faktor keterlambatan kapal"
							role="img"
							data-series="<?= html_escape(json_encode($jumlah_keterlambatan)); ?>"
						></canvas>
					</div>
				</div>
			</section>
		</div>
	</div>

	<section class="jcl-card" aria-labelledby="jadwal-table-title">
		<div class="jcl-card-header">
			<div>
				<h2 id="jadwal-table-title" class="jcl-card-title">Jadwal Keberangkatan</h2>
				<p class="jcl-card-meta">Daftar pelayaran terbaru yang tercatat di sistem</p>
			</div>
			<span class="jcl-id-chip"><?= count($keberangkatan); ?> data</span>
		</div>
		<div class="jcl-table-scroll" tabindex="0" role="region" aria-labelledby="jadwal-table-title">
			<table class="table jcl-table">
				<thead>
					<tr>
						<th scope="col">ID Keberangkatan</th>
						<th scope="col">Tanggal Berangkat</th>
						<th scope="col">Perkiraan Tiba</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($keberangkatan)) : ?>
						<tr>
							<td colspan="3" class="text-center text-muted py-5">Belum ada data jadwal keberangkatan.</td>
						</tr>
					<?php else : ?>
						<?php foreach ($keberangkatan as $k) : ?>
							<tr>
								<td><span class="jcl-id-chip">#<?= (int) $k->id; ?></span></td>
								<td class="jcl-mono jcl-date-cell"><?= html_escape(jcl_date_id($k->keberangkatan)); ?></td>
								<td class="jcl-mono jcl-date-cell"><?= html_escape(jcl_date_id($k->tiba)); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</section>
</div>
