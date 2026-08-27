<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$search = trim((string) ($_GET['q'] ?? ''));

$sql = 'SELECT id, first_name, last_name, email, specialty, institution, title FROM supervisors WHERE 1=1';
$params = [];
if ($search !== '') {
    $sql .= ' AND (first_name LIKE :search OR last_name LIKE :search OR specialty LIKE :search)';
    $params['search'] = '%' . $search . '%';
}
$sql .= ' ORDER BY last_name, first_name';

$statement = $pdo->prepare($sql);
$statement->execute($params);
$supervisors = $statement->fetchAll();

$pageTitle = 'Encadreurs';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Répertoire</p><h1>Encadreurs</h1><p class="muted">Professeurs et professionnels autorisés à encadrer un mémoire.</p></div>
    <a class="button primary" href="create.php">Ajouter un encadreur</a>
</section>

<form method="get" class="filters-bar">
    <div class="field"><label for="q">Recherche</label><input id="q" name="q" placeholder="Nom ou spécialité" value="<?= e($search) ?>"></div>
    <button class="button secondary" type="submit">Filtrer</button>
</form>

<?php if (empty($supervisors)): ?>
    <section class="module-list"><h2>Aucun encadreur</h2><p class="muted">Ajoutez un premier encadreur.</p></section>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Nom</th><th>Email</th><th>Spécialité</th><th>Institution</th><th>Titre</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($supervisors as $s): ?>
                <tr>
                    <td><?= e($s['first_name'] . ' ' . $s['last_name']) ?></td>
                    <td><?= e($s['email']) ?></td>
                    <td><?= e($s['specialty'] ?: '—') ?></td>
                    <td><?= e($s['institution'] ?: '—') ?></td>
                    <td><?= e($s['title'] ?: '—') ?></td>
                    <td class="actions">
                        <a href="edit.php?id=<?= (int) $s['id'] ?>">Modifier</a>
                        <form method="post" action="delete.php" onsubmit="return confirm('Supprimer cet encadreur ?');">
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
