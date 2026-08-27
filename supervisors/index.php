<?php
require_once __DIR__ . '/../config/auth.php'; requireAuth();
$pageTitle = 'Encadreurs'; require __DIR__ . '/../includes/header.php';
?><section class="page-heading"><div><p class="eyebrow">Accompagnement</p><h1>Encadreurs</h1><p class="muted">Référencez les enseignants qui accompagnent les mémoires.</p></div><a class="button primary" href="#">Ajouter un encadreur</a></section><section class="module-list"><h2>Aucun encadreur</h2><p class="muted">Les encadreurs enregistrés seront affichés ici.</p></section><?php require __DIR__ . '/../includes/footer.php';
