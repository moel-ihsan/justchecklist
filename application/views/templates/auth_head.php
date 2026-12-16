<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="utf-8" />
<?php $this->load->view('templates/brand_meta', array('page_title' => isset($page_title) ? $page_title : 'JustCheckList')); ?>
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title><?= isset($page_title) ? html_escape($page_title) : 'JustCheckList'; ?></title>
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Sora:wght@500;600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet" />
	<link href="<?= base_url('assets/css/bootstrap.min.css'); ?>" rel="stylesheet" />
	<link href="<?= jcl_asset('assets/css/style.css'); ?>" rel="stylesheet" />
</head>
