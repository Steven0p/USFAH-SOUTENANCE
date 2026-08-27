<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$id = (int) ($_GET['id'] ?? 0);
$statement = $pdo->prepare('SELECT s.*, f.name AS faculty_name, p.name AS program_name
    FROM students s JOIN faculties f ON f.id = s.faculty_id JOIN programs p ON p.id = s.program_id
    WHERE s.id = :id');
$statement->execute(['id' => $id]);
$student = $statement->fetch();

if (!$student) {
    flash('error', 'Étudiant introuvable.');
    redirect('index.php');
}

$thesisStatement = $pdo->prepare('SELECT t.*, sup.first_name AS sup_first, sup.last_name AS sup_last
    FROM theses t JOIN supervisors sup ON sup.id = t.supervisor_id
    WHERE t.student_id = :id ORDER BY t.created_at DESC');
$thesisStatement->execute(['id' => $id]);
$theses = $thesisStatement->fetchAll();

$pageTitle = 'Détail étudiant';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Répertoire</p><h1><?= e($student['first_name'] . ' ' . $student['last_name']) ?></h1><p class="muted"><?= e($student['matricule']) ?></p></div>
    <a class="button secondary" href="index.php">Retour à la liste</a>
</section>

<div class="detail-grid">
    <div class="detail-card"><span>Adresse e-mail</span><strong><?= e($student['email']) ?></strong></div>
    <div class="detail-card"><span>Téléphone</span><strong><?= e($student['phone'] ?: '—') ?></strong></div>
    <div class="detail-card"><span>Faculté</span><strong><?= e($student['faculty_name']) ?></strong></div>
    <div class="detail-card"><span>Programme</span><strong><?= e($student['program_name']) ?></strong></div>
    <div class="detail-card"><span>Niveau</span><strong><?= e($student['level'] ?: '—') ?></strong></div>
    <div class="detail-card"><span>Année académique</span><strong><?= e($student['academic_year']) ?></strong></div>
    <div class="detail-card"><span>Sexe</span><strong><?= $student['sex'] === 'M' ? 'Masculin' : 'Féminin' ?></strong></div>
    <div class="detail-card"><span>Date de naissance</span><strong><?= formatDate($student['birth_date']) ?></strong></div>
    <div class="detail-card"><span>Statut</span><strong><span class="badge <?= $student['status'] === 'actif' ? '' : 'neutral' ?>"><?= e(ucfirst($student['status'])) ?></span></strong></div>
</div>

<section class="content-section">
    <div class="section-heading"><div><p class="eyebrow">Parcours</p><h2>Mémoires</h2></div></div>
    <?php if (empty($theses)): ?>
        <div class="empty-state"><h3>Aucun mémoire enregistré</h3><p>Ce candidat n'a pas encore soumis de sujet de mémoire.</p></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Titre</th><th>Encadreur</th><th>Année académique</th><th>Statut</th></tr></thead>
                <tbody>
                <?php foreach ($theses as $t): ?>
                    <tr>
                        <td><a href="<?= $basePath ?>/theses/show.php?id=<?= (int) $t['id'] ?>"><?= e($t['title']) ?></a></td>
                        <td><?= e($t['sup_first'] . ' ' . $t['sup_last']) ?></td>
                        <td><?= e($t['academic_year']) ?></td>
                        <td><span class="badge"><?= e($t['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
