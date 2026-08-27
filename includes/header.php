<?php

declare(strict_types=1);

$pageTitle = $pageTitle ?? 'USFAH Soutenance';
$basePath = '/usfah-soutenance';
require_once __DIR__ . '/../config/auth.php';
?><!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= htmlspecialchars($pageTitle) ?> | USFAH</title>
	<link rel="stylesheet" href="<?= $basePath ?>/assets/css/app.css">
</head>
<body>
<?php require __DIR__ . '/navbar.php'; ?>
<div class="app-layout">
	<?php if (isAuthenticated()): ?>
		<?php require __DIR__ . '/sidebar.php'; ?>
	<?php endif; ?>
	<main class="main-content">
