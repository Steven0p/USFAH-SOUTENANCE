<?php
require_once __DIR__ . '/../config/auth.php'; requireAuth();
$pageTitle = 'Corrections'; require __DIR__ . '/../includes/header.php';
?><section class="page-heading"><div><p class="eyebrow">Suivi</p><h1>Corrections</h1><p class="muted">Suivez les corrections demandées par les jurys.</p></div></section><section class="module-list"><h2>Aucune correction</h2><p class="muted">Les demandes de correction apparaîtront ici.</p></section><?php require __DIR__ . '/../includes/footer.php';
