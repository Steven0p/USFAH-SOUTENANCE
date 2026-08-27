<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$search = trim((string) ($_GET['q'] ?? ''));
$facultyId = (int) ($_GET['faculty_id'] ?? 0);

$sql = 'SELECT p.id, p.name, p.level, p.duration, p.type, f.name AS faculty_name
        FROM programs p JOIN faculties f ON f.id = p.faculty_id WHERE 1=1';
$params = [];

if ($search !== '') {
    $sql .= ' AND p.name LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($facultyId > 0) {
    $sql .= ' AND p.faculty_id = :faculty_id';
    $params['faculty_id'] = $facultyId;
}
$sql .= ' ORDER BY f.name, p.name';

$statement = $pdo->prepare($sql);
$statement->execute($params);
$programs = $statement->fetchAll();

$faculties = $pdo->query('SELECT id, name FROM faculties ORDER BY name')->fetchAll();

$pageTitle = 'Programmes';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Configuration</p><h1>Programmes</h1><p class="muted">Associez chaque programme à une faculté.</p></div>
    <a class="button primary" href="create.php">Ajouter un programme</a>
</section>

<form method="get" class="filters-bar">
    <div class="field"><label for="q">Recherche</label><input id="q" name="q" placeholder="Nom du programme" value="<?= e($search) ?>"></div>
    <div class="field">
        <label for="faculty_id">Faculté</label>
        <select id="faculty_id" name="faculty_id">
            <option value="">Toutes</option>
            <?php foreach ($faculties as $f): ?>
                <option value="<?= (int) $f['id'] ?>" <?= $facultyId === (int) $f['id'] ? 'selected' : '' ?>><?= e($f['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button class="button secondary" type="submit">Filtrer</button>
</form>

<?php if (empty($programs)): ?>
    <section class="module-list"><h2>Aucun programme</h2><p class="muted">Ajoutez un programme rattaché à une faculté.</p></section>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Programme</th><th>Faculté</th><th>Niveau</th><th>Type</th><th>Durée</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($programs as $p): ?>
                <tr>
                    <td><?= e($p['name']) ?></td>
                    <td><?= e($p['faculty_name']) ?></td>
                    <td><?= e($p['level']) ?></td>
                    <td><span class="badge"><?= e($p['type']) ?></span></td>
                    <td><?= e($p['duration'] ?? '—') ?></td>
                    <td class="actions">
                        <a href="edit.php?id=<?= (int) $p['id'] ?>">Modifier</a>
                        <form method="post" action="delete.php" onsubmit="return confirm('Supprimer ce programme ?');">
                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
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
