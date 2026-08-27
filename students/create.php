<?php
require_once __DIR__ . '/../config/auth.php'; requireAuth();
$pageTitle = 'Ajouter un étudiant'; require __DIR__ . '/../includes/header.php';
?><section class="page-heading"><div><p class="eyebrow">Répertoire</p><h1>Ajouter un étudiant</h1><p class="muted">Le formulaire d'inscription sera disponible ici.</p></div><a class="button secondary" href="index.php">Retour à la liste</a></section><section class="module-list"><h2>Formulaire à configurer</h2><p class="muted">Connectez la base de données pour activer l'enregistrement des étudiants.</p></section><?php require __DIR__ . '/../includes/footer.php';
