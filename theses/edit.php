<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$statuses = ['En préparation', 'Soumis', 'Validé', 'À corriger', 'Autorisé à soutenir', 'Soutenu'];

$id = (int) ($_GET['id'] ?? 0);
$statement = $pdo->prepare('SELECT * FROM theses WHERE id = :id');
$statement->execute(['id' => $id]);
$thesis = $statement->fetch();

if (!$thesis) {
    flash('error', 'Mémoire introuvable.');
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'student_id' => (int) ($_POST['student_id'] ?? 0),
        'title' => trim((string) ($_POST['title'] ?? '')),
        'summary' => trim((string) ($_POST['summary'] ?? '')),
        'research_field' => trim((string) ($_POST['research_field'] ?? '')),
        'supervisor_id' => (int) ($_POST['supervisor_id'] ?? 0),
        'submission_date' => trim((string) ($_POST['submission_date'] ?? '')) ?: null,
        'academic_year' => trim((string) ($_POST['academic_year'] ?? '')),
        'status' => (string) ($_POST['status'] ?? 'En préparation'),
    ];
    $errors = [];

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Votre session a expiré. Veuillez réessayer.';
    }
    if ($data['title'] === '') {
        $errors[] = 'Le titre du mémoire est obligatoire.';
    }
    if ($data['student_id'] <= 0 || $data['supervisor_id'] <= 0) {
        $errors[] = 'Veuillez sélectionner un étudiant et un encadreur.';
    }
    if ($data['academic_year'] === '') {
        $errors[] = 'L\'année académique est obligatoire.';
    }
    if (!in_array($data['status'], $statuses, true)) {
        $errors[] = 'Statut invalide.';
    }

    if (empty($errors) && $data['student_id'] > 0) {
        $check = $pdo->prepare("SELECT id FROM theses WHERE student_id = :student_id AND status != 'Soutenu' AND id != :id");
        $check->execute(['student_id' => $data['student_id'], 'id' => $id]);
        if ($check->fetch()) {
            $errors[] = 'Cet étudiant a déjà un autre mémoire actif en cours.';
        }
    }

    if (empty($errors)) {
        $statement = $pdo->prepare('UPDATE theses SET student_id = :student_id, title = :title, summary = :summary, research_field = :research_field,
            supervisor_id = :supervisor_id, submission_date = :submission_date, academic_year = :academic_year, status = :status WHERE id = :id');
        $statement->execute([...$data, 'id' => $id]);
        clearOld();
        flash('success', 'Mémoire mis à jour.');
        redirect('index.php');
    }

    keepOld($data);
    flash('error', implode(' ', $errors));
    redirect('edit.php?id=' . $id);
}

$students = $pdo->query('SELECT id, matricule, first_name, last_name FROM students ORDER BY last_name, first_name')->fetchAll();
$supervisors = $pdo->query('SELECT id, first_name, last_name FROM supervisors ORDER BY last_name, first_name')->fetchAll();

$pageTitle = 'Modifier un mémoire';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Suivi académique</p><h1>Modifier un mémoire</h1></div>
    <a class="button secondary" href="index.php">Retour à la liste</a>
</section>
<section class="form-page">
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div class="full">
            <label for="student_id">Étudiant</label>
            <select id="student_id" name="student_id" required>
                <?php foreach ($students as $s): ?><option value="<?= (int) $s['id'] ?>" <?= (int) $thesis['student_id'] === (int) $s['id'] ? 'selected' : '' ?>><?= e($s['matricule'] . ' — ' . $s['first_name'] . ' ' . $s['last_name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="full"><label for="title">Titre du mémoire</label><input id="title" name="title" value="<?= old('title', $thesis['title']) ?>" required></div>
        <div class="full"><label for="summary">Résumé</label><textarea id="summary" name="summary"><?= old('summary', (string) $thesis['summary']) ?></textarea></div>
        <div><label for="research_field">Domaine de recherche</label><input id="research_field" name="research_field" value="<?= old('research_field', (string) $thesis['research_field']) ?>"></div>
        <div>
            <label for="supervisor_id">Encadreur</label>
            <select id="supervisor_id" name="supervisor_id" required>
                <?php foreach ($supervisors as $s): ?><option value="<?= (int) $s['id'] ?>" <?= (int) $thesis['supervisor_id'] === (int) $s['id'] ? 'selected' : '' ?>><?= e($s['first_name'] . ' ' . $s['last_name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div><label for="submission_date">Date de soumission</label><input id="submission_date" name="submission_date" type="date" value="<?= old('submission_date', (string) $thesis['submission_date']) ?>"></div>
        <div><label for="academic_year">Année académique</label><input id="academic_year" name="academic_year" value="<?= old('academic_year', $thesis['academic_year']) ?>" required></div>
        <div class="full">
            <label for="status">Statut</label>
            <select id="status" name="status">
                <?php foreach ($statuses as $s): ?><option value="<?= e($s) ?>" <?= $thesis['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="full form-actions"><button class="button primary" type="submit">Enregistrer</button></div>
    </form>
</section>
<?php clearOld(); require __DIR__ . '/../includes/footer.php'; ?>
