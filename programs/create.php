<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$types = ['Licence', 'Diplôme', 'Maîtrise'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'faculty_id' => (int) ($_POST['faculty_id'] ?? 0),
        'name' => trim((string) ($_POST['name'] ?? '')),
        'level' => trim((string) ($_POST['level'] ?? '')),
        'duration' => trim((string) ($_POST['duration'] ?? '')),
        'type' => (string) ($_POST['type'] ?? ''),
    ];
    $errors = [];

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Votre session a expiré. Veuillez réessayer.';
    }
    if ($data['name'] === '' || $data['level'] === '') {
        $errors[] = 'Le nom et le niveau du programme sont obligatoires.';
    }
    if ($data['faculty_id'] <= 0) {
        $errors[] = 'Veuillez sélectionner une faculté.';
    }
    if (!in_array($data['type'], $types, true)) {
        $errors[] = 'Type de programme invalide.';
    }

    if (empty($errors)) {
        $statement = $pdo->prepare('INSERT INTO programs (faculty_id, name, level, duration, type) VALUES (:faculty_id, :name, :level, :duration, :type)');
        $statement->execute($data);
        clearOld();
        flash('success', 'Programme ajouté avec succès.');
        redirect('index.php');
    }

    keepOld($data);
    flash('error', implode(' ', $errors));
    redirect('create.php');
}

$faculties = $pdo->query('SELECT id, name FROM faculties ORDER BY name')->fetchAll();

$pageTitle = 'Ajouter un programme';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Configuration</p><h1>Ajouter un programme</h1></div>
    <a class="button secondary" href="index.php">Retour à la liste</a>
</section>
<section class="form-page">
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div class="full">
            <label for="faculty_id">Faculté</label>
            <select id="faculty_id" name="faculty_id" required>
                <option value="">— Sélectionner —</option>
                <?php foreach ($faculties as $f): ?>
                    <option value="<?= (int) $f['id'] ?>"><?= e($f['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div><label for="name">Nom du programme</label><input id="name" name="name" value="<?= old('name') ?>" required></div>
        <div><label for="level">Niveau</label><input id="level" name="level" value="<?= old('level') ?>" placeholder="Ex. L1, M2" required></div>
        <div><label for="duration">Durée</label><input id="duration" name="duration" value="<?= old('duration') ?>" placeholder="Ex. 4 ans"></div>
        <div>
            <label for="type">Type</label>
            <select id="type" name="type">
                <?php foreach ($types as $t): ?><option value="<?= e($t) ?>"><?= e($t) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="full form-actions"><button class="button primary" type="submit">Enregistrer</button></div>
    </form>
</section>
<?php clearOld(); require __DIR__ . '/../includes/footer.php'; ?>
