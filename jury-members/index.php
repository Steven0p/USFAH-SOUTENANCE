<?php
require_once __DIR__ . '/../config/auth.php'; requireAuth();
$pageTitle = 'Membres du jury'; require __DIR__ . '/../includes/header.php';
?><section class="page-heading"><div><p class="eyebrow">Évaluation</p><h1>Membres du jury</h1><p class="muted">Composez les jurys et gérez leurs disponibilités.</p></div><a class="button primary" href="#">Ajouter un membre</a></section><section class="module-list"><h2>Aucun membre</h2><p class="muted">Les membres du jury seront affichés ici.</p></section><?php require __DIR__ . '/../includes/footer.php';
