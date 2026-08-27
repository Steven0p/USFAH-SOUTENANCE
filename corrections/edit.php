<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$statuses = ['À faire', 'En cours', 'Soumise', 'Validée'];

$id = (int) ($_GET['id'] ?? 0);
$statement = $pdo->prepare('SELECT c.*, t.title FROM corrections c JOIN theses t ON t.id = c.thesis_id WHERE c.id = :id');
$statement->execute(['id' => $id]);
$correction = $statement->fetch();

if (!$correction) {
    flash('error', 'Correction introuvable.');
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'description' => trim((string) ($_POST['description'] ?? '')),
        'due_date' => trim((string) ($_POST['due_date'] ?? '')) ?: null,
        'status' => (string) ($_POST['status'] ?? 'À faire'),
        'validation_date' => trim((string) ($_POST['validation_date'] ?? '')) ?: null,
    ];
    $errors = [];

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Votre session a expiré. Veuillez réessayer.';
    }
    if ($data['description'] === '') {
        $errors[] = 'La description de la correction est obligatoire.';
    }
    if (!in_array($data['status'], $statuses, true)) {
        $errors[] = 'Statut invalide.';
    }
    if ($data['status'] === 'Validée' && !$data['validation_date']) {
        $errors[] = 'Veuillez indiquer la date de validation.';
    }

    if (empty($errors)) {
        $statement = $pdo->prepare('UPDATE corrections SET description = :description, due_date = :due_date, status = :status, validation_date = :validation_date WHERE id = :id');
        $statement->execute([...$data, 'id' => $id]);
        clearOld();
        flash('success', 'Correction mise à jour.');
        redirect('index.php');
    }

    keepOld($data);
    flash('error', implode(' ', $errors));
    redirect('edit.php?id=' . $id);
}

$pageTitle = 'Modifier une correction';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Suivi académique</p><h1>Modifier une correction</h1><p class="muted"><?= e($correction['title']) ?></p></div>
    <a class="button secondary" href="index.php">Retour à la liste</a>
</section>
<section class="form-page">
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div class="full"><label for="description">Description</label><textarea id="description" name="description" required><?= old('description', $correction['description']) ?></textarea></div>
        <div><label for="due_date">Date limite</label><input id="due_date" name="due_date" type="date" value="<?= old('due_date', (string) $correction['due_date']) ?>"></div>
        <div>
            <label for="status">Statut</label>
            <select id="status" name="status">
                <?php foreach ($statuses as $s): ?><option value="<?= e($s) ?>" <?= $correction['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="full"><label for="validation_date">Date de validation</label><input id="validation_date" name="validation_date" type="date" value="<?= old('validation_date', (string) $correction['validation_date']) ?>"></div>
        <div class="full form-actions"><button class="button primary" type="submit">Enregistrer</button></div>
    </form>
</section>
<?php clearOld(); require __DIR__ . '/../includes/footer.php'; ?>
