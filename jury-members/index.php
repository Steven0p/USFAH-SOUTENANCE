<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$search = trim((string) ($_GET['q'] ?? ''));

$sql = 'SELECT id, first_name, last_name, email, specialty, institution FROM jury_members WHERE 1=1';
$params = [];
if ($search !== '') {
    $sql .= ' AND (first_name LIKE :search OR last_name LIKE :search OR specialty LIKE :search)';
    $params['search'] = '%' . $search . '%';
}
$sql .= ' ORDER BY last_name, first_name';

$statement = $pdo->prepare($sql);
$statement->execute($params);
$members = $statement->fetchAll();

$pageTitle = 'Membres de jury';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Répertoire</p><h1>Membres de jury</h1><p class="muted">Personnes pouvant siéger dans un jury de soutenance.</p></div>
    <a class="button primary" href="create.php">Ajouter un membre</a>
</section>

<form method="get" class="filters-bar">
    <div class="field"><label for="q">Recherche</label><input id="q" name="q" placeholder="Nom ou spécialité" value="<?= e($search) ?>"></div>
    <button class="button secondary" type="submit">Filtrer</button>
</form>

<?php if (empty($members)): ?>
    <section class="module-list"><h2>Aucun membre de jury</h2><p class="muted">Ajoutez un premier membre.</p></section>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Nom</th><th>Email</th><th>Spécialité</th><th>Institution</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($members as $m): ?>
                <tr>
                    <td><?= e($m['first_name'] . ' ' . $m['last_name']) ?></td>
                    <td><?= e($m['email']) ?></td>
                    <td><?= e($m['specialty'] ?: '—') ?></td>
                    <td><?= e($m['institution'] ?: '—') ?></td>
                    <td class="actions">
                        <a href="edit.php?id=<?= (int) $m['id'] ?>">Modifier</a>
                        <form method="post" action="delete.php" onsubmit="return confirm('Supprimer ce membre de jury ?');">
                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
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
