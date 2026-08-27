<?php
require_once __DIR__ . '/../config/auth.php'; requireAuth();
$pageTitle = 'Soutenances'; require __DIR__ . '/../includes/header.php';
?><section class="page-heading"><div><p class="eyebrow">Planification</p><h1>Soutenances</h1><p class="muted">Planifiez les sessions et consultez le calendrier des passages.</p></div><a class="button primary" href="#">Planifier une soutenance</a></section><section class="module-list"><h2>Aucune soutenance planifiée</h2><p class="muted">Le calendrier se remplira dès qu'une soutenance sera enregistrée.</p></section><?php require __DIR__ . '/../includes/footer.php';
