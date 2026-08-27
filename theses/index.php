<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$statuses = ['En préparation', 'Soumis', 'Validé', 'À corriger', 'Autorisé à soutenir', 'Soutenu'];

$search = trim((string) ($_GET['q'] ?? ''));
$facultyId = (int) ($_GET['faculty_id'] ?? 0);
$status = (string) ($_GET['status'] ?? '');
$academicYear = trim((string) ($_GET['academic_year'] ?? ''));

$sql = 'SELECT t.id, t.title, t.academic_year, t.status, s.first_name, s.last_name, s.faculty_id,
               sup.first_name AS sup_first, sup.last_name AS sup_last
        FROM theses t
        JOIN students s ON s.id = t.student_id
        JOIN supervisors sup ON sup.id = t.supervisor_id
        WHERE 1=1';
$params = [];

if ($search !== '') {
    $sql .= ' AND (t.title LIKE :search OR s.first_name LIKE :search OR s.last_name LIKE :search)';
    $params['search'] = '%' . $search . '%';
}
if ($facultyId > 0) {
    $sql .= ' AND s.faculty_id = :faculty_id';
    $params['faculty_id'] = $facultyId;
}
if ($status !== '') {
    $sql .= ' AND t.status = :status';
    $params['status'] = $status;
}
if ($academicYear !== '') {
    $sql .= ' AND t.academic_year = :academic_year';
    $params['academic_year'] = $academicYear;
}
$sql .= ' ORDER BY t.created_at DESC';

$statement = $pdo->prepare($sql);
$statement->execute($params);
$theses = $statement->fetchAll();

$faculties = $pdo->query('SELECT id, name FROM faculties ORDER BY name')->fetchAll();

$pageTitle = 'Mémoires';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Suivi académique</p><h1>Mémoires</h1><p class="muted">Suivez le parcours de chaque mémoire, de sa préparation à la soutenance.</p></div>
    <a class="button primary" href="create.php">Ajouter un mémoire</a>
</section>

<form method="get" class="filters-bar">
    <div class="field"><label for="q">Recherche</label><input id="q" name="q" placeholder="Titre ou étudiant" value="<?= e($search) ?>"></div>
    <div class="field">
        <label for="faculty_id">Faculté</label>
        <select id="faculty_id" name="faculty_id">
            <option value="">Toutes</option>
            <?php foreach ($faculties as $f): ?><option value="<?= (int) $f['id'] ?>" <?= $facultyId === (int) $f['id'] ? 'selected' : '' ?>><?= e($f['name']) ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label for="status">Statut</label>
        <select id="status" name="status">
            <option value="">Tous</option>
            <?php foreach ($statuses as $s): ?><option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="field"><label for="academic_year">Année académique</label><input id="academic_year" name="academic_year" placeholder="2025-2026" value="<?= e($academicYear) ?>"></div>
    <button class="button secondary" type="submit">Filtrer</button>
</form>

<?php if (empty($theses)): ?>
    <section class="module-list"><h2>Aucun mémoire</h2><p class="muted">Ajoutez le premier sujet de mémoire.</p></section>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Titre</th><th>Étudiant</th><th>Encadreur</th><th>Année</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($theses as $t): ?>
                <tr>
                    <td><?= e($t['title']) ?></td>
                    <td><?= e($t['first_name'] . ' ' . $t['last_name']) ?></td>
                    <td><?= e($t['sup_first'] . ' ' . $t['sup_last']) ?></td>
                    <td><?= e($t['academic_year']) ?></td>
                    <td><span class="badge"><?= e($t['status']) ?></span></td>
                    <td class="actions">
                        <a href="show.php?id=<?= (int) $t['id'] ?>">Voir</a>
                        <a href="edit.php?id=<?= (int) $t['id'] ?>">Modifier</a>
                        <form method="post" action="delete.php" onsubmit="return confirm('Supprimer ce mémoire ?');">
                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                            <button type="submit" class="danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
