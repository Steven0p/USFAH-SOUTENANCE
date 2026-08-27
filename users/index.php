<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireRole(['admin']);
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        flash('error', 'Votre session a expiré. Veuillez réessayer.');
    } else {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id === (int) currentUser()['id']) {
            flash('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        } else {
            $statement = $pdo->prepare("UPDATE users SET status = IF(status = 'actif', 'inactif', 'actif') WHERE id = :id");
            $statement->execute(['id' => $id]);
            flash('success', 'Statut du compte mis à jour.');
        }
    }
    redirect('index.php');
}

$users = $pdo->query('SELECT id, first_name, last_name, email, role, status FROM users ORDER BY last_name, first_name')->fetchAll();

$pageTitle = 'Utilisateurs';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div>
        <p class="eyebrow">Administration</p>
        <h1>Utilisateurs</h1>
        <p class="muted">Gérez les comptes ayant accès au système.</p>
    </div>
    <a class="button primary" href="create.php">Ajouter un utilisateur</a>
</section>

<?php if (empty($users)): ?>
    <section class="module-list"><h2>Aucun utilisateur</h2><p class="muted">Ajoutez votre premier compte administratif.</p></section>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Statut</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= e($u['first_name'] . ' ' . $u['last_name']) ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td><span class="badge <?= $u['role'] === 'admin' ? '' : 'neutral' ?>"><?= e($u['role'] === 'admin' ? 'Administrateur' : 'Responsable académique') ?></span></td>
                        <td><span class="badge <?= $u['status'] === 'actif' ? '' : 'danger' ?>"><?= e(ucfirst($u['status'])) ?></span></td>
                        <td class="actions">
                            <a href="edit.php?id=<?= (int) $u['id'] ?>">Modifier</a>
                            <form method="post" onsubmit="return confirm('Confirmer le changement de statut ?');">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                <button type="submit" class="<?= $u['status'] === 'actif' ? 'danger' : '' ?>"><?= $u['status'] === 'actif' ? 'Désactiver' : 'Activer' ?></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
