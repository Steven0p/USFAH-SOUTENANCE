<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$id = (int) ($_GET['id'] ?? 0);
$statement = $pdo->prepare('SELECT d.*, t.title AS thesis_title, t.id AS thesis_id, r.name AS room_name, r.campus,
        s.first_name AS stu_first, s.last_name AS stu_last, s.id AS student_id
    FROM defenses d
    JOIN theses t ON t.id = d.thesis_id
    JOIN students s ON s.id = t.student_id
    JOIN rooms r ON r.id = d.room_id
    WHERE d.id = :id');
$statement->execute(['id' => $id]);
$defense = $statement->fetch();

if (!$defense) {
    flash('error', 'Soutenance introuvable.');
    redirect('index.php');
}

$juryStatement = $pdo->prepare('SELECT dj.role, j.first_name, j.last_name
    FROM defense_jury dj JOIN jury_members j ON j.id = dj.jury_member_id
    WHERE dj.defense_id = :id ORDER BY FIELD(dj.role, "Président", "Examinateur", "Rapporteur")');
$juryStatement->execute(['id' => $id]);
$jury = $juryStatement->fetchAll();

$resultStatement = $pdo->prepare('SELECT * FROM results WHERE defense_id = :id');
$resultStatement->execute(['id' => $id]);
$result = $resultStatement->fetch();

$pageTitle = 'Détail soutenance';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Planification</p><h1><?= e($defense['thesis_title']) ?></h1><p class="muted"><span class="badge"><?= e($defense['status']) ?></span></p></div>
    <a class="button secondary" href="index.php">Retour à la liste</a>
</section>

<div class="detail-grid">
    <div class="detail-card"><span>Étudiant</span><strong><a href="<?= $basePath ?>/students/show.php?id=<?= (int) $defense['student_id'] ?>"><?= e($defense['stu_first'] . ' ' . $defense['stu_last']) ?></a></strong></div>
    <div class="detail-card"><span>Mémoire</span><strong><a href="<?= $basePath ?>/theses/show.php?id=<?= (int) $defense['thesis_id'] ?>"><?= e($defense['thesis_title']) ?></a></strong></div>
    <div class="detail-card"><span>Date</span><strong><?= formatDate($defense['defense_date']) ?></strong></div>
    <div class="detail-card"><span>Heure</span><strong><?= formatTime($defense['defense_time']) ?></strong></div>
    <div class="detail-card"><span>Salle</span><strong><?= e($defense['room_name']) ?> (<?= e($defense['campus'] ?: '—') ?>)</strong></div>
</div>

<section class="content-section">
    <div class="section-heading"><div><p class="eyebrow">Composition</p><h2>Jury</h2></div></div>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Rôle</th><th>Nom</th></tr></thead>
            <tbody>
            <?php foreach ($jury as $j): ?>
                <tr><td><?= e($j['role']) ?></td><td><?= e($j['first_name'] . ' ' . $j['last_name']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="content-section">
    <div class="section-heading"><div><p class="eyebrow">Évaluation</p><h2>Résultat</h2></div></div>
    <?php if (!$result): ?>
        <div class="empty-state">
            <h3>Aucun résultat enregistré</h3>
            <p>Le résultat pourra être saisi une fois la soutenance marquée comme « Réalisée ».</p>
            <?php if ($defense['status'] === 'Réalisée'): ?>
                <a class="button secondary" href="<?= $basePath ?>/results/create.php">Saisir le résultat</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="detail-grid">
            <div class="detail-card"><span>Note finale</span><strong><?= e((string) $result['final_grade']) ?>/100</strong></div>
            <div class="detail-card"><span>Mention</span><strong><?= e($result['mention']) ?></strong></div>
            <div class="detail-card"><span>Décision</span><strong><?= e($result['decision']) ?></strong></div>
            <div class="detail-card"><span>Date de validation</span><strong><?= formatDate($result['validation_date']) ?></strong></div>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
