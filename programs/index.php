<?php
require_once __DIR__ . '/../config/auth.php'; requireAuth();
$pageTitle = 'Programmes'; require __DIR__ . '/../includes/header.php';
?><section class="page-heading"><div><p class="eyebrow">Configuration</p><h1>Programmes</h1><p class="muted">Organisez les filières et niveaux de formation.</p></div><a class="button primary" href="#">Ajouter un programme</a></section><section class="module-list"><h2>Aucun programme</h2><p class="muted">Les programmes configurés seront affichés ici.</p></section><?php require __DIR__ . '/../includes/footer.php';
