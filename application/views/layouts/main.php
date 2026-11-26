<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="utf-8">
	<title>
		<?= isset($title) && !empty($title)
			? $title . ' | SMK Muhammadiyah 1 Klaten Utara'
			: 'SMK Muhammadiyah 1 Klaten Utara' ?>
	</title>

	<link rel="shortcut icon" href="<?= base_url('assets/img/icon.png') ?>" type="image/x-icon" />

	<link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">

	<!-- TAILWIND -->
	<script src="https://cdn.tailwindcss.com"></script>

	<!-- LUCIDE -->
	<script src="https://unpkg.com/lucide@latest"></script>

	<!-- BOOTSTRAP -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

	<!-- ALPINE JS -->
	<script src="//unpkg.com/alpinejs" defer></script>
</head>

<body class="bg-background text-foreground">

	<?php $this->load->view('partials/header', ['articlesJson' => $articlesJson ?? '[]']); ?>

	<main class="min-h-screen">
		<?= $content ?>
	</main>

	<?php $this->load->view('partials/footer'); ?>


	<script src="<?= base_url('assets/js/hero.js') ?>"></script>
	<script src="<?= base_url('assets/js/article-section.js') ?>"></script>
	<script src="<?= base_url('assets/js/article-sidebar.js') ?>"></script>
	<script src="https://unpkg.com/lucide@latest"></script>
	<script>
		lucide.createIcons();
	</script>






</body>

</html>