<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$totalStudents = (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$totalTheses = (int) $pdo->query('SELECT COUNT(*) FROM theses')->fetchColumn();
$thesesInPrep = (int) $pdo->query("SELECT COUNT(*) FROM theses WHERE status = 'En préparation'")->fetchColumn();
$thesesAuthorized = (int) $pdo->query("SELECT COUNT(*) FROM theses WHERE status = 'Autorisé à soutenir'")->fetchColumn();
$defensesScheduled = (int) $pdo->query("SELECT COUNT(*) FROM defenses WHERE status = 'Programmée'")->fetchColumn();
$defensesToday = (int) $pdo->query("SELECT COUNT(*) FROM defenses WHERE defense_date = CURDATE() AND status != 'Annulée'")->fetchColumn();
$defensesThisMonth = (int) $pdo->query("SELECT COUNT(*) FROM defenses WHERE MONTH(defense_date) = MONTH(CURDATE()) AND YEAR(defense_date) = YEAR(CURDATE()) AND status != 'Annulée'")->fetchColumn();
$defensesRealized = (int) $pdo->query("SELECT COUNT(*) FROM defenses WHERE status = 'Réalisée'")->fetchColumn();
$studentsAdmitted = (int) $pdo->query("SELECT COUNT(DISTINCT t.student_id) FROM results res
    JOIN defenses d ON d.id = res.defense_id
    JOIN theses t ON t.id = d.thesis_id
    WHERE res.decision IN ('Admis', 'Admis avec corrections')")->fetchColumn();

$upcoming = $pdo->query("SELECT d.id, d.defense_date, d.defense_time, t.title, r.name AS room_name, s.first_name, s.last_name
    FROM defenses d
    JOIN theses t ON t.id = d.thesis_id
    JOIN students s ON s.id = t.student_id
    JOIN rooms r ON r.id = d.room_id
    WHERE d.status = 'Programmée' AND d.defense_date >= CURDATE()
    ORDER BY d.defense_date, d.defense_time
    LIMIT 5")->fetchAll();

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
    <article class="stat-card"><span>Étudiants</span><strong><?= $totalStudents ?></strong><small>Inscrits</small></article>
    <article class="stat-card"><span>Mémoires</span><strong><?= $totalTheses ?></strong><small>Enregistrés</small></article>
    <article class="stat-card"><span>Soutenances programmées</span><strong><?= $defensesScheduled ?></strong><small>À venir</small></article>
    <article class="stat-card"><span>Étudiants admis</span><strong><?= $studentsAdmitted ?></strong><small>Résultats validés</small></article>
</section>
<section class="stats-grid" style="margin-top:14px;">
    <article class="stat-card"><span>Mémoires en préparation</span><strong><?= $thesesInPrep ?></strong><small>En cours de rédaction</small></article>
    <article class="stat-card"><span>Autorisés à soutenir</span><strong><?= $thesesAuthorized ?></strong><small>Prêts pour soutenance</small></article>
    <article class="stat-card"><span>Soutenances aujourd'hui</span><strong><?= $defensesToday ?></strong><small><?= date('d/m/Y') ?></small></article>
    <article class="stat-card"><span>Soutenances ce mois-ci</span><strong><?= $defensesThisMonth ?></strong><small><?= $defensesRealized ?> réalisées au total</small></article>
</section>

<section class="content-section">
    <div class="section-heading"><div><p class="eyebrow">Planification</p><h2>Prochaines soutenances</h2></div></div>
    <?php if (empty($upcoming)): ?>
        <div class="empty-state"><h3>Aucune soutenance à venir</h3><p>Programmez une soutenance depuis le module « Soutenances ».</p><a class="button secondary" href="<?= $basePath ?>/defenses/create.php">Programmer une soutenance</a></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Mémoire</th><th>Étudiant</th><th>Date</th><th>Heure</th><th>Salle</th></tr></thead>
                <tbody>
                <?php foreach ($upcoming as $d): ?>
                    <tr>
                        <td><a href="<?= $basePath ?>/defenses/show.php?id=<?= (int) $d['id'] ?>"><?= e($d['title']) ?></a></td>
                        <td><?= e($d['first_name'] . ' ' . $d['last_name']) ?></td>
                        <td><?= formatDate($d['defense_date']) ?></td>
                        <td><?= formatTime($d['defense_time']) ?></td>
                        <td><?= e($d['room_name']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
