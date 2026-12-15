<!-- Dashboard Content -->
<div class="container-fluid pl-5 pr-5 pt-5 mt-5">
	<?= $this->session->flashdata('message'); ?>
	<div class="row">
		<div class="col-xl-4 col-md-6 mb-4">
			<div class="card border-left-success shadow h-100 py-2">
				<div class="card-body">
					<div class="row no-gutters align-items-center">
						<div class="col mr-2">
							<div class="text-xs font-weight-bold text-success text-uppercase mb-1">
								Keberangkatan
							</div>
							<div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $total_keberangkatan; ?> <span>Kapal</span></div>
						</div>
						<div class="col-auto">
							<i class="fas fa-ship jcl-stat-icon" aria-hidden="true"></i>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="col-xl-4 col-md-6 mb-4">
			<div class="card border-left-warning shadow h-100 py-2">
				<div class="card-body">
					<div class="row no-gutters align-items-center">
						<div class="col mr-2">
							<div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
								Jumlah Nelayan
							</div>
							<div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $total_nelayan; ?> <span>Orang</span></div>
						</div>
						<div class="col-auto">
							<i class="fas fa-users jcl-stat-icon" aria-hidden="true"></i>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="col-xl-4 col-md-6 mb-4">
			<div class="card border-left-danger shadow h-100 py-2">
				<div class="card-body">
					<div class="row no-gutters align-items-center">
						<div class="col mr-2">
							<div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
								Keterlambatan
							</div>
							<div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $total_keterlambatan; ?> <span>Kapal</span></div>
						</div>
						<div class="col-auto">
							<i class="fas fa-clock jcl-stat-icon" aria-hidden="true"></i>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="container-fluid pl-5 pr-5">
	<div class="card shadow mb-4">
		<div class="card-header jcl-chart-header">
			<h4 class="ml-4 font-weight-bold text-light">
				<i class="fas fa-ship jcl-chart-header-icon" aria-hidden="true"></i> KEBERANGKATAN
			</h4>
		</div>
		<div class="card-body">
			<canvas
				id="bar-chart"
				width="auto"
				height="100px"
				aria-label="Statistik kapal yang berlayar"
				role="img"
				data-labels="<?= html_escape(json_encode($bulan)); ?>"
				data-values="<?= html_escape(json_encode($jumlah_nelayan_berlayar)); ?>"
			></canvas>
		</div>
	</div>
</div>

<div class="container-fluid pl-5 pr-5">
	<div class="card shadow mb-4">
		<div class="card-header jcl-chart-header">
			<h4 class="ml-4 font-weight-bold text-light">
				<i class="fas fa-clock jcl-chart-header-icon" aria-hidden="true"></i> KETERLAMBATAN
			</h4>
		</div>
		<div class="card-body">
			<canvas
				id="line-chart"
				width="auto"
				height="100px"
				aria-label="Statistik kasus keterlambatan"
				role="img"
				data-series="<?= html_escape(json_encode($jumlah_keterlambatan)); ?>"
			></canvas>
		</div>
	</div>
</div>

<div class="container-fluid pl-5 pr-5">
	<div class="table-wrapper shadow-lg">
		<div class="table-title">
			<div class="row">
				<div class="col-sm-6">
					<h2>TABEL <b>JADWAL</b></h2>
				</div>
			</div>
		</div>
		<div class="table-responsive">
			<table class="table table-striped table-hover">
				<thead>
					<tr>
						<th scope="col" class="jcl-col-id">ID Keberangkatan</th>
						<th scope="col" class="jcl-col-half">Keberangkatan</th>
						<th scope="col" class="jcl-col-half">Tiba</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($keberangkatan)) : ?>
						<tr>
							<td colspan="3" class="text-center text-muted py-4">Belum ada data jadwal keberangkatan.</td>
						</tr>
					<?php else : ?>
						<?php foreach ($keberangkatan as $k) : ?>
							<tr>
								<td><?= (int) $k->id; ?></td>
								<td><?= html_escape(date('d M Y', strtotime($k->keberangkatan))); ?></td>
								<td><?= html_escape(date('d M Y', strtotime($k->tiba))); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
