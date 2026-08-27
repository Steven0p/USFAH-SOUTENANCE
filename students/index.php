<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$search = trim((string) ($_GET['q'] ?? ''));
$facultyId = (int) ($_GET['faculty_id'] ?? 0);
$programId = (int) ($_GET['program_id'] ?? 0);

$sql = 'SELECT s.id, s.matricule, s.first_name, s.last_name, s.email, s.level, s.status,
               f.name AS faculty_name, p.name AS program_name
        FROM students s
        JOIN faculties f ON f.id = s.faculty_id
        JOIN programs p ON p.id = s.program_id
        WHERE 1=1';
$params = [];

if ($search !== '') {
    $sql .= ' AND (s.matricule LIKE :search OR s.first_name LIKE :search OR s.last_name LIKE :search)';
    $params['search'] = '%' . $search . '%';
}
if ($facultyId > 0) {
    $sql .= ' AND s.faculty_id = :faculty_id';
    $params['faculty_id'] = $facultyId;
}
if ($programId > 0) {
    $sql .= ' AND s.program_id = :program_id';
    $params['program_id'] = $programId;
}
$sql .= ' ORDER BY s.last_name, s.first_name';

$statement = $pdo->prepare($sql);
$statement->execute($params);
$students = $statement->fetchAll();

$faculties = $pdo->query('SELECT id, name FROM faculties ORDER BY name')->fetchAll();
$programs = $pdo->query('SELECT id, name FROM programs ORDER BY name')->fetchAll();

$pageTitle = 'Étudiants';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Répertoire</p><h1>Étudiants</h1><p class="muted">Gérez les candidats inscrits à une soutenance.</p></div>
    <a class="button primary" href="create.php">Ajouter un étudiant</a>
</section>

<form method="get" class="filters-bar">
    <div class="field"><label for="q">Recherche</label><input id="q" name="q" placeholder="Matricule ou nom" value="<?= e($search) ?>"></div>
    <div class="field">
        <label for="faculty_id">Faculté</label>
        <select id="faculty_id" name="faculty_id">
            <option value="">Toutes</option>
            <?php foreach ($faculties as $f): ?>
                <option value="<?= (int) $f['id'] ?>" <?= $facultyId === (int) $f['id'] ? 'selected' : '' ?>><?= e($f['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label for="program_id">Programme</label>
        <select id="program_id" name="program_id">
            <option value="">Tous</option>
            <?php foreach ($programs as $p): ?>
                <option value="<?= (int) $p['id'] ?>" <?= $programId === (int) $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button class="button secondary" type="submit">Filtrer</button>
</form>

<?php if (empty($students)): ?>
    <section class="module-list"><h2>Aucun étudiant</h2><p class="muted">La liste apparaîtra ici après votre première inscription.</p></section>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Matricule</th><th>Nom</th><th>Faculté</th><th>Programme</th><th>Niveau</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($students as $s): ?>
                <tr>
                    <td><?= e($s['matricule']) ?></td>
                    <td><?= e($s['first_name'] . ' ' . $s['last_name']) ?></td>
                    <td><?= e($s['faculty_name']) ?></td>
                    <td><?= e($s['program_name']) ?></td>
                    <td><?= e($s['level']) ?></td>
                    <td><span class="badge <?= $s['status'] === 'actif' ? '' : 'neutral' ?>"><?= e(ucfirst($s['status'])) ?></span></td>
                    <td class="actions">
                        <a href="show.php?id=<?= (int) $s['id'] ?>">Voir</a>
                        <a href="edit.php?id=<?= (int) $s['id'] ?>">Modifier</a>
                        <form method="post" action="delete.php" onsubmit="return confirm('Supprimer cet étudiant ?');">
                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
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
