<?php
require_once __DIR__ . '/../config/auth.php'; requireAuth();
$pageTitle = 'Mémoires'; require __DIR__ . '/../includes/header.php';
?><section class="page-heading"><div><p class="eyebrow">Production académique</p><h1>Mémoires</h1><p class="muted">Suivez les titres, dépôts et validations des travaux.</p></div><a class="button primary" href="#">Ajouter un mémoire</a></section><section class="module-list"><h2>Aucun mémoire</h2><p class="muted">Les travaux déposés seront affichés ici.</p></section><?php require __DIR__ . '/../includes/footer.php';
