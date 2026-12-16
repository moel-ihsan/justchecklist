<!DOCTYPE html>
<html lang="id">

<head>
	<title>Data Anggota</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" href="<?= base_url('favicon.svg'); ?>" type="image/svg+xml">
	<link rel="icon" href="<?= base_url('favicon.ico'); ?>" sizes="any">
	<link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('assets/brand/icons/favicon-32.png'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>

<body data-auto-print="true">
	<main class="container">
		<header class="jcl-print-brand mt-4 mb-4 pb-3 border-bottom">
			<img class="jcl-print-logo" src="<?= base_url('assets/brand/logo/logo-full-light.svg'); ?>" alt="Logo JustCheckList">
			<h1 class="h2 mb-0">DAFTAR ANGGOTA</h1>
		</header>
		<table class="table">
			<thead>
				<tr>
					<th scope="col">No</th>
					<th scope="col">Foto</th>
					<th scope="col">Nama</th>
					<th scope="col">Email</th>
					<th scope="col">No.HP/Telp</th>
				</tr>
			</thead>
			<tbody>
				<?php $no = 1; ?>
				<?php foreach ($tb_member as $mbr) : ?>
					<tr>
						<td><?= $no++; ?></td>
						<td>
							<img class="avatar border-gray rounded-circle" src="<?= base_url('assets/foto/' . html_escape($mbr['foto'])); ?>" width="50" height="50" alt="Foto <?= html_escape($mbr['nama']); ?>">
						</td>
						<td><?= html_escape($mbr['nama']); ?></td>
						<td><?= html_escape($mbr['email']); ?></td>
						<td><?= html_escape($mbr['noHp']); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</main>
	<script src="<?= base_url('assets/js/app.js'); ?>"></script>
</body>

</html>
