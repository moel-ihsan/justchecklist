<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Profil Anggota - <?= html_escape($member['nama']); ?></title>
	<link rel="icon" href="<?= base_url('favicon.svg'); ?>" type="image/svg+xml">
	<link rel="icon" href="<?= base_url('favicon.ico'); ?>" sizes="any">
	<link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('assets/brand/icons/favicon-32.png'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>

<body data-auto-print="true">
	<header id="title" class="jcl-print-title jcl-print-brand">
		<h1 class="mb-0">Profil Anggota</h1>
		<img class="jcl-print-logo" src="<?= base_url('assets/brand/logo/logo-full-light.svg'); ?>" alt="Logo JustCheckList">
	</header>
	<main class="container">
		<table class="table mt-2 data jcl-print-table">
			<tbody>
				<tr>
					<th scope="row">ID</th>
					<td><?= (int) $member['id']; ?></td>
				</tr>
				<tr>
					<th scope="row">NAMA</th>
					<td><?= html_escape($member['nama']); ?></td>
				</tr>
				<tr>
					<th scope="row">AGAMA</th>
					<td><?= html_escape($member['agama']); ?></td>
				</tr>
				<tr>
					<th scope="row">STATUS</th>
					<td><?= html_escape($member['status']); ?></td>
				</tr>
				<tr>
					<th scope="row">EMAIL</th>
					<td><?= html_escape($member['email']); ?></td>
				</tr>
				<tr>
					<th scope="row">NO. HP/TELP</th>
					<td><?= html_escape($member['noHp']); ?></td>
				</tr>
				<tr>
					<th scope="row">ALAMAT</th>
					<td><?= html_escape($member['alamat']); ?></td>
				</tr>
				<tr>
					<th scope="row">NEGARA</th>
					<td><?= html_escape($member['negara']); ?></td>
				</tr>
				<tr>
					<th scope="row">KOTA/KABUPATEN</th>
					<td><?= html_escape($member['kotakabupaten']); ?></td>
				</tr>
				<tr>
					<th scope="row">KODE POS</th>
					<td><?= html_escape($member['kodepos']); ?></td>
				</tr>
				<tr>
					<th scope="row">DESKRIPSI</th>
					<td><?= html_escape($member['deskripsi']); ?></td>
				</tr>
			</tbody>
		</table>
	</main>
	<script src="<?= base_url('assets/js/app.js'); ?>"></script>
</body>

</html>
