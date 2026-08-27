<?php
require_once __DIR__ . '/../config/auth.php'; requireAuth();
$pageTitle = 'Détail étudiant'; require __DIR__ . '/../includes/header.php';
?><section class="page-heading"><div><p class="eyebrow">Répertoire</p><h1>Détail étudiant</h1><p class="muted">Les informations détaillées apparaîtront après l'enregistrement d'un étudiant.</p></div><a class="button secondary" href="index.php">Retour à la liste</a></section><?php require __DIR__ . '/../includes/footer.php';
