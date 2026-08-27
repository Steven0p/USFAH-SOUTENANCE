<?php
require_once __DIR__ . '/../config/auth.php'; requireAuth();
$pageTitle = 'Modifier un étudiant'; require __DIR__ . '/../includes/header.php';
?><section class="page-heading"><div><p class="eyebrow">Répertoire</p><h1>Modifier un étudiant</h1><p class="muted">La modification sera disponible après activation de la base de données.</p></div><a class="button secondary" href="index.php">Retour à la liste</a></section><?php require __DIR__ . '/../includes/footer.php';
