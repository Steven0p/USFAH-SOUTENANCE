<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$statuses = ['Programmée', 'Reportée', 'Réalisée', 'Annulée'];
$status = (string) ($_GET['status'] ?? '');
$search = trim((string) ($_GET['q'] ?? ''));

$sql = 'SELECT d.id, d.defense_date, d.defense_time, d.status, t.title, r.name AS room_name,
               s.first_name, s.last_name
        FROM defenses d
        JOIN theses t ON t.id = d.thesis_id
        JOIN students s ON s.id = t.student_id
        JOIN rooms r ON r.id = d.room_id
        WHERE 1=1';
$params = [];
if ($status !== '') {
    $sql .= ' AND d.status = :status';
    $params['status'] = $status;
}
if ($search !== '') {
    $sql .= ' AND (t.title LIKE :search OR s.first_name LIKE :search OR s.last_name LIKE :search)';
    $params['search'] = '%' . $search . '%';
}
$sql .= ' ORDER BY d.defense_date DESC, d.defense_time DESC';

$statement = $pdo->prepare($sql);
$statement->execute($params);
$defenses = $statement->fetchAll();

$pageTitle = 'Soutenances';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Planification</p><h1>Soutenances</h1><p class="muted">Calendrier des soutenances programmées et réalisées.</p></div>
    <a class="button primary" href="create.php">Programmer une soutenance</a>
</section>

<form method="get" class="filters-bar">
    <div class="field"><label for="q">Recherche</label><input id="q" name="q" placeholder="Titre ou étudiant" value="<?= e($search) ?>"></div>
    <div class="field">
        <label for="status">Statut</label>
        <select id="status" name="status">
            <option value="">Tous</option>
            <?php foreach ($statuses as $s): ?><option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
        </select>
    </div>
    <button class="button secondary" type="submit">Filtrer</button>
</form>

<?php if (empty($defenses)): ?>
    <section class="module-list"><h2>Aucune soutenance</h2><p class="muted">Programmez la première soutenance.</p></section>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Mémoire</th><th>Étudiant</th><th>Date</th><th>Heure</th><th>Salle</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($defenses as $d): ?>
                <tr>
                    <td><?= e($d['title']) ?></td>
                    <td><?= e($d['first_name'] . ' ' . $d['last_name']) ?></td>
                    <td><?= formatDate($d['defense_date']) ?></td>
                    <td><?= formatTime($d['defense_time']) ?></td>
                    <td><?= e($d['room_name']) ?></td>
                    <td><span class="badge <?= $d['status'] === 'Annulée' ? 'danger' : ($d['status'] === 'Réalisée' ? '' : 'warn') ?>"><?= e($d['status']) ?></span></td>
                    <td class="actions">
                        <a href="show.php?id=<?= (int) $d['id'] ?>">Voir</a>
                        <a href="edit.php?id=<?= (int) $d['id'] ?>">Modifier</a>
                        <form method="post" action="delete.php" onsubmit="return confirm('Supprimer cette soutenance ?');">
                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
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
