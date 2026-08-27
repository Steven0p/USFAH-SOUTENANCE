<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();

$pageTitle = 'Tableau de bord';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div>
        <p class="eyebrow">Vue d'ensemble</p>
        <h1>Tableau de bord</h1>
        <p class="muted">Retrouvez les éléments essentiels de la campagne de soutenances.</p>
    </div>
    <a class="button primary" href="<?= $basePath ?>/defenses/index.php">Voir le calendrier</a>
</section>
<section class="stats-grid">
    <article class="stat-card"><span>Étudiants</span><strong>0</strong><small>À enregistrer</small></article>
    <article class="stat-card"><span>Mémoires</span><strong>0</strong><small>En suivi</small></article>
    <article class="stat-card"><span>Soutenances</span><strong>0</strong><small>Planifiées</small></article>
    <article class="stat-card"><span>Résultats</span><strong>0</strong><small>À publier</small></article>
</section>
<section class="content-section">
    <div class="section-heading"><div><p class="eyebrow">Démarrage</p><h2>Prochaines étapes</h2></div></div>
    <div class="empty-state"><h3>Votre espace est prêt</h3><p>Commencez par ajouter les facultés, programmes et étudiants de votre établissement.</p><a class="button secondary" href="<?= $basePath ?>/faculties/index.php">Configurer les facultés</a></div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
