<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Profil Anggota - <?= html_escape($member['nama']); ?></title>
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
			<div>
				<h1 class="h3 mb-1">Profil Anggota Kapal</h1>
				<p class="mb-0 text-muted" style="font-size: 13px;">ID <span class="jcl-mono">#<?= (int) $member['id']; ?></span></p>
			</div>
			<img class="jcl-print-logo" src="<?= base_url('assets/brand/logo/logo-full-light.svg'); ?>" alt="Logo JustCheckList">
		</header>
		<table class="table table-bordered jcl-print-table">
			<tbody>
				<tr>
					<th scope="row">ID</th>
					<td class="jcl-mono">#<?= (int) $member['id']; ?></td>
				</tr>
				<tr>
					<th scope="row">Nama</th>
					<td><?= html_escape($member['nama']); ?></td>
				</tr>
				<tr>
					<th scope="row">Agama</th>
					<td><?= html_escape($member['agama']); ?></td>
				</tr>
				<tr>
					<th scope="row">Status</th>
					<td><?= html_escape($member['status']); ?></td>
				</tr>
				<tr>
					<th scope="row">Email</th>
					<td><?= html_escape($member['email']); ?></td>
				</tr>
				<tr>
					<th scope="row">No. HP/Telp</th>
					<td class="jcl-mono"><?= html_escape($member['noHp']); ?></td>
				</tr>
				<tr>
					<th scope="row">Alamat</th>
					<td><?= html_escape($member['alamat']); ?></td>
				</tr>
				<tr>
					<th scope="row">Negara</th>
					<td><?= html_escape($member['negara']); ?></td>
				</tr>
				<tr>
					<th scope="row">Kota/Kabupaten</th>
					<td><?= html_escape($member['kotakabupaten']); ?></td>
				</tr>
				<tr>
					<th scope="row">Kode Pos</th>
					<td class="jcl-mono"><?= html_escape($member['kodepos']); ?></td>
				</tr>
				<tr>
					<th scope="row">Deskripsi</th>
					<td><?= html_escape($member['deskripsi']); ?></td>
				</tr>
			</tbody>
		</table>
	</main>
	<script src="<?= jcl_asset('assets/js/app.js'); ?>"></script>
</body>

</html>
