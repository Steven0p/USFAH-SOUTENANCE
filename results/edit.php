<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$mentions = ['Passable', 'Assez bien', 'Bien', 'Très bien', 'Excellent'];
$decisions = ['Admis', 'Admis avec corrections', 'Ajourné'];

$id = (int) ($_GET['id'] ?? 0);
$statement = $pdo->prepare('SELECT res.*, t.title, s.first_name, s.last_name
    FROM results res
    JOIN defenses d ON d.id = res.defense_id
    JOIN theses t ON t.id = d.thesis_id
    JOIN students s ON s.id = t.student_id
    WHERE res.id = :id');
$statement->execute(['id' => $id]);
$result = $statement->fetch();

if (!$result) {
    flash('error', 'Résultat introuvable.');
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'final_grade' => trim((string) ($_POST['final_grade'] ?? '')),
        'mention' => (string) ($_POST['mention'] ?? ''),
        'decision' => (string) ($_POST['decision'] ?? ''),
        'jury_comments' => trim((string) ($_POST['jury_comments'] ?? '')),
        'validation_date' => trim((string) ($_POST['validation_date'] ?? '')),
    ];
    $errors = [];

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Votre session a expiré. Veuillez réessayer.';
    }
    if (!is_numeric($data['final_grade']) || (float) $data['final_grade'] < 0 || (float) $data['final_grade'] > 100) {
        $errors[] = 'La note finale doit être un nombre entre 0 et 100.';
    }
    if (!in_array($data['mention'], $mentions, true)) {
        $errors[] = 'Mention invalide.';
    }
    if (!in_array($data['decision'], $decisions, true)) {
        $errors[] = 'Décision invalide.';
    }
    if ($data['validation_date'] === '') {
        $errors[] = 'La date de validation est obligatoire.';
    }

    if (empty($errors)) {
        $statement = $pdo->prepare('UPDATE results SET final_grade = :final_grade, mention = :mention, decision = :decision, jury_comments = :jury_comments, validation_date = :validation_date WHERE id = :id');
        $statement->execute([...$data, 'id' => $id]);
        clearOld();
        flash('success', 'Résultat mis à jour.');
        redirect('index.php');
    }

    keepOld($data);
    flash('error', implode(' ', $errors));
    redirect('edit.php?id=' . $id);
}

$pageTitle = 'Modifier un résultat';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Évaluation</p><h1>Modifier un résultat</h1><p class="muted"><?= e($result['title']) ?> — <?= e($result['first_name'] . ' ' . $result['last_name']) ?></p></div>
    <a class="button secondary" href="index.php">Retour à la liste</a>
</section>
<section class="form-page">
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div><label for="final_grade">Note finale (/100)</label><input id="final_grade" name="final_grade" type="number" step="0.01" min="0" max="100" value="<?= old('final_grade', (string) $result['final_grade']) ?>" required></div>
        <div>
            <label for="mention">Mention</label>
            <select id="mention" name="mention">
                <?php foreach ($mentions as $m): ?><option value="<?= e($m) ?>" <?= $result['mention'] === $m ? 'selected' : '' ?>><?= e($m) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="decision">Décision</label>
            <select id="decision" name="decision">
                <?php foreach ($decisions as $d): ?><option value="<?= e($d) ?>" <?= $result['decision'] === $d ? 'selected' : '' ?>><?= e($d) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div><label for="validation_date">Date de validation</label><input id="validation_date" name="validation_date" type="date" value="<?= old('validation_date', $result['validation_date']) ?>" required></div>
        <div class="full"><label for="jury_comments">Commentaires du jury</label><textarea id="jury_comments" name="jury_comments"><?= old('jury_comments', (string) $result['jury_comments']) ?></textarea></div>
        <div class="full form-actions"><button class="button primary" type="submit">Enregistrer</button></div>
    </form>
</section>
<?php clearOld(); require __DIR__ . '/../includes/footer.php'; ?>
