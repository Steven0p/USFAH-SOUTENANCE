<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$decision = (string) ($_GET['decision'] ?? '');
$decisions = ['Admis', 'Admis avec corrections', 'Ajourné'];

$sql = 'SELECT res.id, res.final_grade, res.mention, res.decision, res.validation_date,
               t.title, s.first_name, s.last_name
        FROM results res
        JOIN defenses d ON d.id = res.defense_id
        JOIN theses t ON t.id = d.thesis_id
        JOIN students s ON s.id = t.student_id
        WHERE 1=1';
$params = [];
if ($decision !== '') {
    $sql .= ' AND res.decision = :decision';
    $params['decision'] = $decision;
}
$sql .= ' ORDER BY res.validation_date DESC';

$statement = $pdo->prepare($sql);
$statement->execute($params);
$results = $statement->fetchAll();

$pageTitle = 'Résultats';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Évaluation</p><h1>Résultats</h1><p class="muted">Résultats officiels des soutenances réalisées.</p></div>
    <a class="button primary" href="create.php">Saisir un résultat</a>
</section>

<form method="get" class="filters-bar">
    <div class="field">
        <label for="decision">Décision</label>
        <select id="decision" name="decision">
            <option value="">Toutes</option>
            <?php foreach ($decisions as $d): ?><option value="<?= e($d) ?>" <?= $decision === $d ? 'selected' : '' ?>><?= e($d) ?></option><?php endforeach; ?>
        </select>
    </div>
    <button class="button secondary" type="submit">Filtrer</button>
</form>

<?php if (empty($results)): ?>
    <section class="module-list"><h2>Aucun résultat</h2><p class="muted">Aucun résultat n'a encore été enregistré.</p></section>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Mémoire</th><th>Étudiant</th><th>Note</th><th>Mention</th><th>Décision</th><th>Validation</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($results as $r): ?>
                <tr>
                    <td><?= e($r['title']) ?></td>
                    <td><?= e($r['first_name'] . ' ' . $r['last_name']) ?></td>
                    <td><?= e((string) $r['final_grade']) ?>/100</td>
                    <td><?= e($r['mention']) ?></td>
                    <td><span class="badge <?= $r['decision'] === 'Ajourné' ? 'danger' : ($r['decision'] === 'Admis' ? '' : 'warn') ?>"><?= e($r['decision']) ?></span></td>
                    <td><?= formatDate($r['validation_date']) ?></td>
                    <td class="actions">
                        <a href="edit.php?id=<?= (int) $r['id'] ?>">Modifier</a>
                        <form method="post" action="delete.php" onsubmit="return confirm('Supprimer ce résultat ?');">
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
