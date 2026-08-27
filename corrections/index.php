<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$statuses = ['À faire', 'En cours', 'Soumise', 'Validée'];
$status = (string) ($_GET['status'] ?? '');

$sql = 'SELECT c.id, c.description, c.due_date, c.status, t.title, s.first_name, s.last_name
        FROM corrections c
        JOIN theses t ON t.id = c.thesis_id
        JOIN students s ON s.id = t.student_id
        WHERE 1=1';
$params = [];
if ($status !== '') {
    $sql .= ' AND c.status = :status';
    $params['status'] = $status;
}
$sql .= ' ORDER BY c.due_date IS NULL, c.due_date';

$statement = $pdo->prepare($sql);
$statement->execute($params);
$corrections = $statement->fetchAll();

$pageTitle = 'Corrections';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Suivi académique</p><h1>Corrections</h1><p class="muted">Suivez les corrections demandées sur les mémoires.</p></div>
    <a class="button primary" href="create.php">Demander une correction</a>
</section>

<form method="get" class="filters-bar">
    <div class="field">
        <label for="status">Statut</label>
        <select id="status" name="status">
            <option value="">Tous</option>
            <?php foreach ($statuses as $s): ?><option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
        </select>
    </div>
    <button class="button secondary" type="submit">Filtrer</button>
</form>

<?php if (empty($corrections)): ?>
    <section class="module-list"><h2>Aucune correction</h2><p class="muted">Aucune correction n'a été demandée pour le moment.</p></section>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Mémoire</th><th>Étudiant</th><th>Description</th><th>Échéance</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($corrections as $c): ?>
                <tr>
                    <td><?= e($c['title']) ?></td>
                    <td><?= e($c['first_name'] . ' ' . $c['last_name']) ?></td>
                    <td><?= e(mb_strimwidth($c['description'], 0, 60, '…')) ?></td>
                    <td><?= formatDate($c['due_date']) ?></td>
                    <td><span class="badge <?= $c['status'] === 'Validée' ? '' : 'warn' ?>"><?= e($c['status']) ?></span></td>
                    <td class="actions">
                        <a href="edit.php?id=<?= (int) $c['id'] ?>">Modifier</a>
                        <form method="post" action="delete.php" onsubmit="return confirm('Supprimer cette correction ?');">
                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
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
