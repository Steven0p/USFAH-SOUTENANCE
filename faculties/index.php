<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$search = trim((string) ($_GET['q'] ?? ''));
$status = (string) ($_GET['status'] ?? '');

$sql = 'SELECT id, name, code, responsible_name, status FROM faculties WHERE 1=1';
$params = [];

if ($search !== '') {
    $sql .= ' AND (name LIKE :search OR code LIKE :search)';
    $params['search'] = '%' . $search . '%';
}
if ($status !== '') {
    $sql .= ' AND status = :status';
    $params['status'] = $status;
}
$sql .= ' ORDER BY name';

$statement = $pdo->prepare($sql);
$statement->execute($params);
$faculties = $statement->fetchAll();

$pageTitle = 'Facultés';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Configuration</p><h1>Facultés</h1><p class="muted">Structurez les unités académiques de l'établissement.</p></div>
    <a class="button primary" href="create.php">Ajouter une faculté</a>
</section>

<form method="get" class="filters-bar">
    <div class="field"><label for="q">Recherche</label><input id="q" name="q" placeholder="Nom ou code" value="<?= e($search) ?>"></div>
    <div class="field">
        <label for="status">Statut</label>
        <select id="status" name="status">
            <option value="">Tous</option>
            <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Active</option>
            <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Inactive</option>
        </select>
    </div>
    <button class="button secondary" type="submit">Filtrer</button>
</form>

<?php if (empty($faculties)): ?>
    <section class="module-list"><h2>Aucune faculté</h2><p class="muted">Commencez la configuration de votre établissement.</p></section>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Nom</th><th>Code</th><th>Responsable</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($faculties as $f): ?>
                <tr>
                    <td><?= e($f['name']) ?></td>
                    <td><?= e($f['code']) ?></td>
                    <td><?= e($f['responsible_name'] ?? '—') ?></td>
                    <td><span class="badge <?= $f['status'] === 'active' ? '' : 'neutral' ?>"><?= e($f['status'] === 'active' ? 'Active' : 'Inactive') ?></span></td>
                    <td class="actions">
                        <a href="edit.php?id=<?= (int) $f['id'] ?>">Modifier</a>
                        <form method="post" action="delete.php" onsubmit="return confirm('Supprimer cette faculté ?');">
                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $f['id'] ?>">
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
