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
        'defense_date' => trim((string) ($_POST['defense_date'] ?? '')),
        'defense_time' => trim((string) ($_POST['defense_time'] ?? '')),
        'room_id' => (int) ($_POST['room_id'] ?? 0),
    ];
    $president = (int) ($_POST['president_id'] ?? 0);
    $examiner = (int) ($_POST['examiner_id'] ?? 0);
    $rapporteur = (int) ($_POST['rapporteur_id'] ?? 0);
    $errors = [];

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Votre session a expiré. Veuillez réessayer.';
    }
    if ($data['thesis_id'] <= 0 || $data['room_id'] <= 0) {
        $errors[] = 'Veuillez sélectionner un mémoire et une salle.';
    }
    if ($data['defense_date'] === '' || $data['defense_time'] === '') {
        $errors[] = 'La date et l\'heure sont obligatoires.';
    }
    if ($president <= 0 || $examiner <= 0 || $rapporteur <= 0) {
        $errors[] = 'Veuillez désigner un président, un examinateur et un rapporteur.';
    } elseif (count(array_unique([$president, $examiner, $rapporteur])) !== 3) {
        $errors[] = 'Le président, l\'examinateur et le rapporteur doivent être trois personnes différentes.';
    }

    if (empty($errors)) {
        $check = $pdo->prepare("SELECT id FROM theses WHERE id = :id AND status = 'Autorisé à soutenir'");
        $check->execute(['id' => $data['thesis_id']]);
        if (!$check->fetch()) {
            $errors[] = 'Seul un mémoire au statut « Autorisé à soutenir » peut être programmé.';
        }
    }

    if (empty($errors)) {
        $conflict = $pdo->prepare("SELECT id FROM defenses WHERE room_id = :room_id AND defense_date = :defense_date AND defense_time = :defense_time AND status != 'Annulée'");
        $conflict->execute(['room_id' => $data['room_id'], 'defense_date' => $data['defense_date'], 'defense_time' => $data['defense_time']]);
        if ($conflict->fetch()) {
            $errors[] = 'Cette salle est déjà réservée pour une autre soutenance à cette date et cette heure.';
        }
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $statement = $pdo->prepare("INSERT INTO defenses (thesis_id, defense_date, defense_time, room_id, status) VALUES (:thesis_id, :defense_date, :defense_time, :room_id, 'Programmée')");
            $statement->execute($data);
            $defenseId = (int) $pdo->lastInsertId();

            $juryStatement = $pdo->prepare('INSERT INTO defense_jury (defense_id, jury_member_id, role) VALUES (:defense_id, :jury_member_id, :role)');
            $juryStatement->execute(['defense_id' => $defenseId, 'jury_member_id' => $president, 'role' => 'Président']);
            $juryStatement->execute(['defense_id' => $defenseId, 'jury_member_id' => $examiner, 'role' => 'Examinateur']);
            $juryStatement->execute(['defense_id' => $defenseId, 'jury_member_id' => $rapporteur, 'role' => 'Rapporteur']);

            $pdo->commit();
        } catch (PDOException $exception) {
            $pdo->rollBack();
            throw $exception;
        }

        clearOld();
        flash('success', 'Soutenance programmée avec succès.');
        redirect('index.php');
    }

    keepOld($data);
    flash('error', implode(' ', $errors));
    redirect('create.php');
}

$theses = $pdo->query("SELECT t.id, t.title, s.first_name, s.last_name
    FROM theses t JOIN students s ON s.id = t.student_id
    WHERE t.status = 'Autorisé à soutenir'
      AND NOT EXISTS (SELECT 1 FROM defenses d WHERE d.thesis_id = t.id AND d.status IN ('Programmée', 'Réalisée'))
    ORDER BY t.title")->fetchAll();
$rooms = $pdo->query("SELECT id, name FROM rooms WHERE availability = 'disponible' ORDER BY name")->fetchAll();
$juryMembers = $pdo->query('SELECT id, first_name, last_name FROM jury_members ORDER BY last_name, first_name')->fetchAll();

$pageTitle = 'Programmer une soutenance';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Planification</p><h1>Programmer une soutenance</h1></div>
    <a class="button secondary" href="index.php">Retour à la liste</a>
</section>
<section class="form-page">
    <?php if (empty($theses)): ?>
        <div class="empty-state"><h3>Aucun mémoire éligible</h3><p>Seuls les mémoires au statut « Autorisé à soutenir » sans soutenance déjà programmée peuvent être planifiés.</p></div>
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
        <div><label for="defense_date">Date</label><input id="defense_date" name="defense_date" type="date" value="<?= old('defense_date') ?>" required></div>
        <div><label for="defense_time">Heure</label><input id="defense_time" name="defense_time" type="time" value="<?= old('defense_time') ?>" required></div>
        <div class="full">
            <label for="room_id">Salle</label>
            <select id="room_id" name="room_id" required>
                <option value="">— Sélectionner —</option>
                <?php foreach ($rooms as $r): ?><option value="<?= (int) $r['id'] ?>"><?= e($r['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="president_id">Président du jury</label>
            <select id="president_id" name="president_id" required>
                <option value="">— Sélectionner —</option>
                <?php foreach ($juryMembers as $j): ?><option value="<?= (int) $j['id'] ?>"><?= e($j['first_name'] . ' ' . $j['last_name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="examiner_id">Examinateur</label>
            <select id="examiner_id" name="examiner_id" required>
                <option value="">— Sélectionner —</option>
                <?php foreach ($juryMembers as $j): ?><option value="<?= (int) $j['id'] ?>"><?= e($j['first_name'] . ' ' . $j['last_name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="rapporteur_id">Rapporteur</label>
            <select id="rapporteur_id" name="rapporteur_id" required>
                <option value="">— Sélectionner —</option>
                <?php foreach ($juryMembers as $j): ?><option value="<?= (int) $j['id'] ?>"><?= e($j['first_name'] . ' ' . $j['last_name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="full form-actions"><button class="button primary" type="submit">Programmer</button></div>
    </form>
    <?php endif; ?>
</section>
<?php clearOld(); require __DIR__ . '/../includes/footer.php'; ?>
