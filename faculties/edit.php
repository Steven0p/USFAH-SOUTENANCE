<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$id = (int) ($_GET['id'] ?? 0);
$statement = $pdo->prepare('SELECT * FROM faculties WHERE id = :id');
$statement->execute(['id' => $id]);
$faculty = $statement->fetch();

if (!$faculty) {
    flash('error', 'Faculté introuvable.');
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => trim((string) ($_POST['name'] ?? '')),
        'code' => trim((string) ($_POST['code'] ?? '')),
        'description' => trim((string) ($_POST['description'] ?? '')),
        'responsible_name' => trim((string) ($_POST['responsible_name'] ?? '')),
        'status' => (string) ($_POST['status'] ?? 'active'),
    ];
    $errors = [];

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Votre session a expiré. Veuillez réessayer.';
    }
    if ($data['name'] === '' || $data['code'] === '') {
        $errors[] = 'Le nom et le code de la faculté sont obligatoires.';
    }
    if (!in_array($data['status'], ['active', 'inactive'], true)) {
        $errors[] = 'Statut invalide.';
    }

    if (empty($errors)) {
        $check = $pdo->prepare('SELECT id FROM faculties WHERE code = :code AND id != :id');
        $check->execute(['code' => $data['code'], 'id' => $id]);
        if ($check->fetch()) {
            $errors[] = 'Ce code de faculté est déjà utilisé.';
        }
    }

    if (empty($errors)) {
        $statement = $pdo->prepare('UPDATE faculties SET name = :name, code = :code, description = :description, responsible_name = :responsible_name, status = :status WHERE id = :id');
        $statement->execute([...$data, 'id' => $id]);
        clearOld();
        flash('success', 'Faculté mise à jour.');
        redirect('index.php');
    }

    keepOld($data);
    flash('error', implode(' ', $errors));
    redirect('edit.php?id=' . $id);
}

$pageTitle = 'Modifier une faculté';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Configuration</p><h1>Modifier une faculté</h1></div>
    <a class="button secondary" href="index.php">Retour à la liste</a>
</section>
<section class="form-page">
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div><label for="name">Nom de la faculté</label><input id="name" name="name" value="<?= old('name', $faculty['name']) ?>" required></div>
        <div><label for="code">Code</label><input id="code" name="code" value="<?= old('code', $faculty['code']) ?>" required></div>
        <div><label for="responsible_name">Responsable</label><input id="responsible_name" name="responsible_name" value="<?= old('responsible_name', (string) $faculty['responsible_name']) ?>"></div>
        <div>
            <label for="status">Statut</label>
            <select id="status" name="status">
                <option value="active" <?= $faculty['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= $faculty['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>
        <div class="full"><label for="description">Description</label><textarea id="description" name="description"><?= old('description', (string) $faculty['description']) ?></textarea></div>
        <div class="full form-actions"><button class="button primary" type="submit">Enregistrer</button></div>
    </form>
</section>
<?php clearOld(); require __DIR__ . '/../includes/footer.php'; ?>
