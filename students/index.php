<?php
require_once __DIR__ . '/../config/auth.php'; requireAuth();
$pageTitle = 'Étudiants'; require __DIR__ . '/../includes/header.php';
?><section class="page-heading"><div><p class="eyebrow">Répertoire</p><h1>Étudiants</h1><p class="muted">Gérez les candidats inscrits à une soutenance.</p></div><a class="button primary" href="create.php">Ajouter un étudiant</a></section><section class="module-list"><h2>Aucun étudiant</h2><p class="muted">La liste apparaîtra ici après votre première inscription.</p></section><?php require __DIR__ . '/../includes/footer.php';
