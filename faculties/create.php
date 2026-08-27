<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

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
        $check = $pdo->prepare('SELECT id FROM faculties WHERE code = :code');
        $check->execute(['code' => $data['code']]);
        if ($check->fetch()) {
            $errors[] = 'Ce code de faculté est déjà utilisé.';
        }
    }

    if (empty($errors)) {
        $statement = $pdo->prepare('INSERT INTO faculties (name, code, description, responsible_name, status) VALUES (:name, :code, :description, :responsible_name, :status)');
        $statement->execute($data);
        clearOld();
        flash('success', 'Faculté ajoutée avec succès.');
        redirect('index.php');
    }

    keepOld($data);
    flash('error', implode(' ', $errors));
    redirect('create.php');
}

$pageTitle = 'Ajouter une faculté';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Configuration</p><h1>Ajouter une faculté</h1></div>
    <a class="button secondary" href="index.php">Retour à la liste</a>
</section>
<section class="form-page">
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div><label for="name">Nom de la faculté</label><input id="name" name="name" value="<?= old('name') ?>" required></div>
        <div><label for="code">Code</label><input id="code" name="code" value="<?= old('code') ?>" required></div>
        <div><label for="responsible_name">Responsable</label><input id="responsible_name" name="responsible_name" value="<?= old('responsible_name') ?>"></div>
        <div>
            <label for="status">Statut</label>
            <select id="status" name="status">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
        <div class="full"><label for="description">Description</label><textarea id="description" name="description"><?= old('description') ?></textarea></div>
        <div class="full form-actions"><button class="button primary" type="submit">Enregistrer</button></div>
    </form>
</section>
<?php clearOld(); require __DIR__ . '/../includes/footer.php'; ?>
