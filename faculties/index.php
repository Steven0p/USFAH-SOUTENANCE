<?php
require_once __DIR__ . '/../config/auth.php'; requireAuth();
$pageTitle = 'Facultés'; require __DIR__ . '/../includes/header.php';
?><section class="page-heading"><div><p class="eyebrow">Configuration</p><h1>Facultés</h1><p class="muted">Structurez les unités académiques de l'établissement.</p></div><a class="button primary" href="#">Ajouter une faculté</a></section><section class="module-list"><h2>Aucune faculté</h2><p class="muted">Commencez la configuration de votre établissement.</p></section><?php require __DIR__ . '/../includes/footer.php';
