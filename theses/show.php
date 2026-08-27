<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$id = (int) ($_GET['id'] ?? 0);
$statement = $pdo->prepare('SELECT t.*, s.first_name AS stu_first, s.last_name AS stu_last, s.matricule,
        sup.first_name AS sup_first, sup.last_name AS sup_last
    FROM theses t
    JOIN students s ON s.id = t.student_id
    JOIN supervisors sup ON sup.id = t.supervisor_id
    WHERE t.id = :id');
$statement->execute(['id' => $id]);
$thesis = $statement->fetch();

if (!$thesis) {
    flash('error', 'Mémoire introuvable.');
    redirect('index.php');
}

$correctionsStatement = $pdo->prepare('SELECT * FROM corrections WHERE thesis_id = :id ORDER BY created_at DESC');
$correctionsStatement->execute(['id' => $id]);
$corrections = $correctionsStatement->fetchAll();

$defenseStatement = $pdo->prepare('SELECT d.*, r.name AS room_name FROM defenses d JOIN rooms r ON r.id = d.room_id WHERE d.thesis_id = :id ORDER BY d.defense_date DESC');
$defenseStatement->execute(['id' => $id]);
$defenses = $defenseStatement->fetchAll();

$pageTitle = 'Détail mémoire';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Suivi académique</p><h1><?= e($thesis['title']) ?></h1><p class="muted"><span class="badge"><?= e($thesis['status']) ?></span></p></div>
    <a class="button secondary" href="index.php">Retour à la liste</a>
</section>

<div class="detail-grid">
    <div class="detail-card"><span>Étudiant</span><strong><a href="<?= $basePath ?>/students/show.php?id=<?= (int) $thesis['student_id'] ?>"><?= e($thesis['stu_first'] . ' ' . $thesis['stu_last']) ?></a> (<?= e($thesis['matricule']) ?>)</strong></div>
    <div class="detail-card"><span>Encadreur</span><strong><?= e($thesis['sup_first'] . ' ' . $thesis['sup_last']) ?></strong></div>
    <div class="detail-card"><span>Domaine de recherche</span><strong><?= e($thesis['research_field'] ?: '—') ?></strong></div>
    <div class="detail-card"><span>Année académique</span><strong><?= e($thesis['academic_year']) ?></strong></div>
    <div class="detail-card"><span>Date de soumission</span><strong><?= formatDate($thesis['submission_date']) ?></strong></div>
</div>

<?php if ($thesis['summary']): ?>
    <section class="content-section">
        <div class="section-heading"><div><p class="eyebrow">Résumé</p><h2>Résumé du mémoire</h2></div></div>
        <div class="module-list"><p class="muted"><?= nl2br(e($thesis['summary'])) ?></p></div>
    </section>
<?php endif; ?>

<section class="content-section">
    <div class="section-heading"><div><p class="eyebrow">Suivi</p><h2>Corrections</h2></div></div>
    <?php if (empty($corrections)): ?>
        <div class="empty-state"><h3>Aucune correction</h3><p>Aucune correction n'a été demandée pour ce mémoire.</p></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Description</th><th>Échéance</th><th>Statut</th></tr></thead>
                <tbody>
                <?php foreach ($corrections as $c): ?>
                    <tr><td><?= e($c['description']) ?></td><td><?= formatDate($c['due_date']) ?></td><td><span class="badge"><?= e($c['status']) ?></span></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="content-section">
    <div class="section-heading"><div><p class="eyebrow">Planification</p><h2>Soutenance</h2></div></div>
    <?php if (empty($defenses)): ?>
        <div class="empty-state"><h3>Aucune soutenance programmée</h3><p>Ce mémoire n'a pas encore de date de soutenance.</p></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Date</th><th>Heure</th><th>Salle</th><th>Statut</th></tr></thead>
                <tbody>
                <?php foreach ($defenses as $d): ?>
                    <tr>
                        <td><a href="<?= $basePath ?>/defenses/show.php?id=<?= (int) $d['id'] ?>"><?= formatDate($d['defense_date']) ?></a></td>
                        <td><?= formatTime($d['defense_time']) ?></td>
                        <td><?= e($d['room_name']) ?></td>
                        <td><span class="badge"><?= e($d['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
