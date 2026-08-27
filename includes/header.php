<?php

declare(strict_types=1);

$pageTitle = $pageTitle ?? 'USFAH Soutenance';
$basePath = '/usfah-soutenance';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/helpers.php';
?><!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= e($pageTitle) ?> | USFAH</title>
	<script src="https://cdn.tailwindcss.com"></script>
	<script>
		tailwind.config = {
			theme: {
				extend: {
					colors: {
						ink: '#172126', muted: '#6c7979', paper: '#f7f8f3',
						teal: '#0e716c', coral: '#e9785d', line: '#dfe5df', soft: '#e6f1ed',
					},
					fontFamily: {
						sans: ['DM Sans', 'sans-serif'],
						display: ['Space Grotesk', 'sans-serif'],
					},
				},
			},
		};
	</script>
	<link rel="stylesheet" href="<?= $basePath ?>/assets/css/app.css">
</head>
<body>
<?php require __DIR__ . '/navbar.php'; ?>
<div class="app-layout">
	<?php if (isAuthenticated()): ?>
		<?php require __DIR__ . '/sidebar.php'; ?>
	<?php endif; ?>
	<main class="main-content">
	<?php foreach (consumeFlashes() as $flash): ?>
		<div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
	<?php endforeach; ?>
