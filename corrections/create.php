<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'thesis_id' => (int) ($_POST['thesis_id'] ?? 0),
        'description' => trim((string) ($_POST['description'] ?? '')),
        'due_date' => trim((string) ($_POST['due_date'] ?? '')) ?: null,
    ];
    $errors = [];

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Votre session a expiré. Veuillez réessayer.';
    }
    if ($data['thesis_id'] <= 0) {
        $errors[] = 'Veuillez sélectionner un mémoire.';
    }
    if ($data['description'] === '') {
        $errors[] = 'La description de la correction est obligatoire.';
    }

    if (empty($errors)) {
        $check = $pdo->prepare("SELECT id FROM theses WHERE id = :id AND status = 'À corriger'");
        $check->execute(['id' => $data['thesis_id']]);
        if (!$check->fetch()) {
            $errors[] = 'Une correction ne peut être demandée que pour un mémoire au statut « À corriger ».';
        }
    }

    if (empty($errors)) {
        $statement = $pdo->prepare("INSERT INTO corrections (thesis_id, description, due_date, status) VALUES (:thesis_id, :description, :due_date, 'À faire')");
        $statement->execute($data);
        clearOld();
        flash('success', 'Correction ajoutée avec succès.');
        redirect('index.php');
    }

    keepOld($data);
    flash('error', implode(' ', $errors));
    redirect('create.php');
}

$theses = $pdo->query("SELECT t.id, t.title, s.first_name, s.last_name
    FROM theses t JOIN students s ON s.id = t.student_id
    WHERE t.status = 'À corriger' ORDER BY t.title")->fetchAll();

$pageTitle = 'Demander une correction';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Suivi académique</p><h1>Demander une correction</h1></div>
    <a class="button secondary" href="index.php">Retour à la liste</a>
</section>
<section class="form-page">
    <?php if (empty($theses)): ?>
        <div class="empty-state"><h3>Aucun mémoire éligible</h3><p>Seuls les mémoires au statut « À corriger » peuvent recevoir une nouvelle correction.</p></div>
    <?php else: ?>
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div class="full">
            <label for="thesis_id">Mémoire</label>
            <select id="thesis_id" name="thesis_id" required>
                <option value="">— Sélectionner —</option>
                <?php foreach ($theses as $t): ?><option value="<?= (int) $t['id'] ?>"><?= e($t['title'] . ' — ' . $t['first_name'] . ' ' . $t['last_name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="full"><label for="description">Description de la correction demandée</label><textarea id="description" name="description" required><?= old('description') ?></textarea></div>
        <div><label for="due_date">Date limite</label><input id="due_date" name="due_date" type="date" value="<?= old('due_date') ?>"></div>
        <div class="full form-actions"><button class="button primary" type="submit">Enregistrer</button></div>
    </form>
    <?php endif; ?>
</section>
<?php clearOld(); require __DIR__ . '/../includes/footer.php'; ?>
