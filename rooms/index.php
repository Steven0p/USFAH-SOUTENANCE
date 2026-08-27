<?php
require_once __DIR__ . '/../config/auth.php'; requireAuth();
$pageTitle = 'Salles'; require __DIR__ . '/../includes/header.php';
?><section class="page-heading"><div><p class="eyebrow">Logistique</p><h1>Salles</h1><p class="muted">Gérez les espaces disponibles pour les soutenances.</p></div><a class="button primary" href="#">Ajouter une salle</a></section><section class="module-list"><h2>Aucune salle</h2><p class="muted">Les salles disponibles seront affichées ici.</p></section><?php require __DIR__ . '/../includes/footer.php';
