<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$mentions = ['Passable', 'Assez bien', 'Bien', 'Très bien', 'Excellent'];
$decisions = ['Admis', 'Admis avec corrections', 'Ajourné'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'defense_id' => (int) ($_POST['defense_id'] ?? 0),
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
    if ($data['defense_id'] <= 0) {
        $errors[] = 'Veuillez sélectionner une soutenance.';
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
        $check = $pdo->prepare("SELECT d.id FROM defenses d
            LEFT JOIN results res ON res.defense_id = d.id
            WHERE d.id = :id AND d.status = 'Réalisée' AND res.id IS NULL");
        $check->execute(['id' => $data['defense_id']]);
        if (!$check->fetch()) {
            $errors[] = 'Un résultat ne peut être enregistré que pour une soutenance « Réalisée » sans résultat existant.';
        }
    }

    if (empty($errors)) {
        $statement = $pdo->prepare('INSERT INTO results (defense_id, final_grade, mention, decision, jury_comments, validation_date)
            VALUES (:defense_id, :final_grade, :mention, :decision, :jury_comments, :validation_date)');
        $statement->execute($data);
        clearOld();
        flash('success', 'Résultat enregistré avec succès.');
        redirect('index.php');
    }

    keepOld($data);
    flash('error', implode(' ', $errors));
    redirect('create.php');
}

$defenses = $pdo->query("SELECT d.id, t.title, s.first_name, s.last_name
    FROM defenses d
    JOIN theses t ON t.id = d.thesis_id
    JOIN students s ON s.id = t.student_id
    LEFT JOIN results res ON res.defense_id = d.id
    WHERE d.status = 'Réalisée' AND res.id IS NULL
    ORDER BY d.defense_date DESC")->fetchAll();

$pageTitle = 'Saisir un résultat';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Évaluation</p><h1>Saisir un résultat</h1></div>
    <a class="button secondary" href="index.php">Retour à la liste</a>
</section>
<section class="form-page">
    <?php if (empty($defenses)): ?>
        <div class="empty-state"><h3>Aucune soutenance éligible</h3><p>Seules les soutenances « Réalisées » sans résultat déjà saisi peuvent recevoir un résultat.</p></div>
    <?php else: ?>
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div class="full">
            <label for="defense_id">Soutenance</label>
            <select id="defense_id" name="defense_id" required>
                <option value="">— Sélectionner —</option>
                <?php foreach ($defenses as $d): ?><option value="<?= (int) $d['id'] ?>"><?= e($d['title'] . ' — ' . $d['first_name'] . ' ' . $d['last_name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div><label for="final_grade">Note finale (/100)</label><input id="final_grade" name="final_grade" type="number" step="0.01" min="0" max="100" value="<?= old('final_grade') ?>" required></div>
        <div>
            <label for="mention">Mention</label>
            <select id="mention" name="mention">
                <?php foreach ($mentions as $m): ?><option value="<?= e($m) ?>"><?= e($m) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="decision">Décision</label>
            <select id="decision" name="decision">
                <?php foreach ($decisions as $d): ?><option value="<?= e($d) ?>"><?= e($d) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div><label for="validation_date">Date de validation</label><input id="validation_date" name="validation_date" type="date" value="<?= old('validation_date') ?>" required></div>
        <div class="full"><label for="jury_comments">Commentaires du jury</label><textarea id="jury_comments" name="jury_comments"><?= old('jury_comments') ?></textarea></div>
        <div class="full form-actions"><button class="button primary" type="submit">Enregistrer</button></div>
    </form>
    <?php endif; ?>
</section>
<?php clearOld(); require __DIR__ . '/../includes/footer.php'; ?>
