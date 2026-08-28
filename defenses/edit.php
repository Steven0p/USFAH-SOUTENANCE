<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$statuses = ['Programmée', 'Reportée', 'Réalisée', 'Annulée'];

$id = (int) ($_GET['id'] ?? 0);
$statement = $pdo->prepare('SELECT d.*, t.title, s.first_name AS stu_first, s.last_name AS stu_last
    FROM defenses d JOIN theses t ON t.id = d.thesis_id JOIN students s ON s.id = t.student_id
    WHERE d.id = :id');
$statement->execute(['id' => $id]);
$defense = $statement->fetch();

if (!$defense) {
    flash('error', 'Soutenance introuvable.');
    redirect('index.php');
}

$juryStatement = $pdo->prepare('SELECT jury_member_id, role FROM defense_jury WHERE defense_id = :id');
$juryStatement->execute(['id' => $id]);
$currentJury = ['Président' => 0, 'Examinateur' => 0, 'Rapporteur' => 0];
foreach ($juryStatement->fetchAll() as $row) {
    $currentJury[$row['role']] = (int) $row['jury_member_id'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'defense_date' => trim((string) ($_POST['defense_date'] ?? '')),
        'defense_time' => trim((string) ($_POST['defense_time'] ?? '')),
        'room_id' => (int) ($_POST['room_id'] ?? 0),
        'status' => (string) ($_POST['status'] ?? 'Programmée'),
    ];
    $president = (int) ($_POST['president_id'] ?? 0);
    $examiner = (int) ($_POST['examiner_id'] ?? 0);
    $rapporteur = (int) ($_POST['rapporteur_id'] ?? 0);
    $errors = [];

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Votre session a expiré. Veuillez réessayer.';
    }
    if ($data['room_id'] <= 0 || $data['defense_date'] === '' || $data['defense_time'] === '') {
        $errors[] = 'La date, l\'heure et la salle sont obligatoires.';
    }
    if (!in_array($data['status'], $statuses, true)) {
        $errors[] = 'Statut invalide.';
    }
    if ($president <= 0 || $examiner <= 0 || $rapporteur <= 0) {
        $errors[] = 'Veuillez désigner un président, un examinateur et un rapporteur.';
    } elseif (count(array_unique([$president, $examiner, $rapporteur])) !== 3) {
        $errors[] = 'Le président, l\'examinateur et le rapporteur doivent être trois personnes différentes.';
    }

    if (empty($errors) && $data['status'] !== 'Annulée') {
        $conflict = $pdo->prepare("SELECT id FROM defenses WHERE room_id = :room_id AND defense_date = :defense_date AND defense_time = :defense_time AND status != 'Annulée' AND id != :id");
        $conflict->execute(['room_id' => $data['room_id'], 'defense_date' => $data['defense_date'], 'defense_time' => $data['defense_time'], 'id' => $id]);
        if ($conflict->fetch()) {
            $errors[] = 'Cette salle est déjà réservée pour une autre soutenance à cette date et cette heure.';
        }
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $statement = $pdo->prepare('UPDATE defenses SET defense_date = :defense_date, defense_time = :defense_time, room_id = :room_id, status = :status WHERE id = :id');
            $statement->execute([...$data, 'id' => $id]);

            $pdo->prepare('DELETE FROM defense_jury WHERE defense_id = :id')->execute(['id' => $id]);
            $juryInsert = $pdo->prepare('INSERT INTO defense_jury (defense_id, jury_member_id, role) VALUES (:defense_id, :jury_member_id, :role)');
            $juryInsert->execute(['defense_id' => $id, 'jury_member_id' => $president, 'role' => 'Président']);
            $juryInsert->execute(['defense_id' => $id, 'jury_member_id' => $examiner, 'role' => 'Examinateur']);
            $juryInsert->execute(['defense_id' => $id, 'jury_member_id' => $rapporteur, 'role' => 'Rapporteur']);

            $pdo->commit();
        } catch (PDOException $exception) {
            $pdo->rollBack();
            throw $exception;
        }

        clearOld();
        flash('success', 'Soutenance mise à jour.');
        redirect('index.php');
    }

    keepOld($data);
    flash('error', implode(' ', $errors));
    redirect('edit.php?id=' . $id);
}

$rooms = $pdo->query('SELECT id, name FROM rooms ORDER BY name')->fetchAll();
$juryMembers = $pdo->query('SELECT id, first_name, last_name FROM jury_members ORDER BY last_name, first_name')->fetchAll();

$pageTitle = 'Modifier une soutenance';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Planification</p><h1>Modifier une soutenance</h1><p class="muted"><?= e($defense['title']) ?> — <?= e($defense['stu_first'] . ' ' . $defense['stu_last']) ?></p></div>
    <a class="button secondary" href="index.php">Retour à la liste</a>
</section>
<section class="form-page">
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div><label for="defense_date">Date</label><input id="defense_date" name="defense_date" type="date" value="<?= old('defense_date', $defense['defense_date']) ?>" required></div>
        <div><label for="defense_time">Heure</label><input id="defense_time" name="defense_time" type="time" value="<?= old('defense_time', substr($defense['defense_time'], 0, 5)) ?>" required></div>
        <div>
            <label for="room_id">Salle</label>
            <select id="room_id" name="room_id" required>
                <?php foreach ($rooms as $r): ?><option value="<?= (int) $r['id'] ?>" <?= (int) $defense['room_id'] === (int) $r['id'] ? 'selected' : '' ?>><?= e($r['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="status">Statut</label>
            <select id="status" name="status">
                <?php foreach ($statuses as $s): ?><option value="<?= e($s) ?>" <?= $defense['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="president_id">Président du jury</label>
            <select id="president_id" name="president_id" required>
                <?php foreach ($juryMembers as $j): ?><option value="<?= (int) $j['id'] ?>" <?= $currentJury['Président'] === (int) $j['id'] ? 'selected' : '' ?>><?= e($j['first_name'] . ' ' . $j['last_name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="examiner_id">Examinateur</label>
            <select id="examiner_id" name="examiner_id" required>
                <?php foreach ($juryMembers as $j): ?><option value="<?= (int) $j['id'] ?>" <?= $currentJury['Examinateur'] === (int) $j['id'] ? 'selected' : '' ?>><?= e($j['first_name'] . ' ' . $j['last_name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="rapporteur_id">Rapporteur</label>
            <select id="rapporteur_id" name="rapporteur_id" required>
                <?php foreach ($juryMembers as $j): ?><option value="<?= (int) $j['id'] ?>" <?= $currentJury['Rapporteur'] === (int) $j['id'] ? 'selected' : '' ?>><?= e($j['first_name'] . ' ' . $j['last_name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="full form-actions"><button class="button primary" type="submit">Enregistrer</button></div>
    </form>
</section>
<?php clearOld(); require __DIR__ . '/../includes/footer.php'; ?>
