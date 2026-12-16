<!DOCTYPE html>
<html lang="id">

<head>
	<title>Daftar Anggota - JustCheckList</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" href="<?= base_url('favicon.svg'); ?>" type="image/svg+xml">
	<link rel="icon" href="<?= base_url('favicon.ico'); ?>" sizes="any">
	<link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('assets/brand/icons/favicon-32.png'); ?>">
	<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Sora:wght@500;600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css'); ?>">
	<link rel="stylesheet" href="<?= jcl_asset('assets/css/style.css'); ?>">
</head>

<body data-auto-print="true" style="background-color: #ffffff;">
	<main class="container">
		<header class="jcl-print-header">
			<img class="jcl-print-logo" src="<?= base_url('assets/brand/logo/logo-full-light.svg'); ?>" alt="Logo JustCheckList">
			<h1 class="h3 mb-0">Daftar Anggota Kapal</h1>
		</header>
		<table class="table jcl-table">
			<thead>
				<tr>
					<th scope="col">No</th>
					<th scope="col">Foto</th>
					<th scope="col">Nama</th>
					<th scope="col">Email</th>
					<th scope="col">No. HP/Telp</th>
				</tr>
			</thead>
			<tbody>
				<?php $no = 1; ?>
				<?php foreach ($tb_member as $mbr) : ?>
					<tr>
						<td class="jcl-mono"><?= $no++; ?></td>
						<td>
							<img class="jcl-avatar-sm" src="<?= base_url('assets/foto/' . html_escape($mbr['foto'])); ?>" alt="Foto <?= html_escape($mbr['nama']); ?>">
						</td>
						<td class="font-weight-medium"><?= html_escape($mbr['nama']); ?></td>
						<td><?= html_escape($mbr['email']); ?></td>
						<td class="jcl-mono"><?= html_escape($mbr['noHp']); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</main>
	<script src="<?= jcl_asset('assets/js/app.js'); ?>"></script>
</body>

</html>
