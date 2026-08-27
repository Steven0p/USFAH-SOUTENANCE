<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$search = trim((string) ($_GET['q'] ?? ''));

$sql = 'SELECT id, name, campus, capacity, availability FROM rooms WHERE 1=1';
$params = [];
if ($search !== '') {
    $sql .= ' AND (name LIKE :search OR campus LIKE :search)';
    $params['search'] = '%' . $search . '%';
}
$sql .= ' ORDER BY name';

$statement = $pdo->prepare($sql);
$statement->execute($params);
$rooms = $statement->fetchAll();

$pageTitle = 'Salles';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Logistique</p><h1>Salles</h1><p class="muted">Espaces disponibles pour la tenue des soutenances.</p></div>
    <a class="button primary" href="create.php">Ajouter une salle</a>
</section>

<form method="get" class="filters-bar">
    <div class="field"><label for="q">Recherche</label><input id="q" name="q" placeholder="Nom ou campus" value="<?= e($search) ?>"></div>
    <button class="button secondary" type="submit">Filtrer</button>
</form>

<?php if (empty($rooms)): ?>
    <section class="module-list"><h2>Aucune salle</h2><p class="muted">Ajoutez une première salle.</p></section>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Nom</th><th>Campus</th><th>Capacité</th><th>Disponibilité</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($rooms as $r): ?>
                <tr>
                    <td><?= e($r['name']) ?></td>
                    <td><?= e($r['campus'] ?: '—') ?></td>
                    <td><?= $r['capacity'] !== null ? (int) $r['capacity'] : '—' ?></td>
                    <td><span class="badge <?= $r['availability'] === 'disponible' ? '' : 'danger' ?>"><?= e(ucfirst($r['availability'])) ?></span></td>
                    <td class="actions">
                        <a href="edit.php?id=<?= (int) $r['id'] ?>">Modifier</a>
                        <form method="post" action="delete.php" onsubmit="return confirm('Supprimer cette salle ?');">
                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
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
