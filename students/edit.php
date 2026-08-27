<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$statuses = ['actif', 'inactif', 'diplômé'];

$id = (int) ($_GET['id'] ?? 0);
$statement = $pdo->prepare('SELECT * FROM students WHERE id = :id');
$statement->execute(['id' => $id]);
$student = $statement->fetch();

if (!$student) {
    flash('error', 'Étudiant introuvable.');
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'matricule' => trim((string) ($_POST['matricule'] ?? '')),
        'first_name' => trim((string) ($_POST['first_name'] ?? '')),
        'last_name' => trim((string) ($_POST['last_name'] ?? '')),
        'sex' => (string) ($_POST['sex'] ?? 'M'),
        'birth_date' => trim((string) ($_POST['birth_date'] ?? '')) ?: null,
        'email' => trim((string) ($_POST['email'] ?? '')),
        'phone' => trim((string) ($_POST['phone'] ?? '')),
        'faculty_id' => (int) ($_POST['faculty_id'] ?? 0),
        'program_id' => (int) ($_POST['program_id'] ?? 0),
        'level' => trim((string) ($_POST['level'] ?? '')),
        'academic_year' => trim((string) ($_POST['academic_year'] ?? '')),
        'status' => (string) ($_POST['status'] ?? 'actif'),
    ];
    $errors = [];

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Votre session a expiré. Veuillez réessayer.';
    }
    if ($data['matricule'] === '' || $data['first_name'] === '' || $data['last_name'] === '') {
        $errors[] = 'Le matricule, le nom et le prénom sont obligatoires.';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Adresse e-mail invalide.';
    }
    if ($data['faculty_id'] <= 0 || $data['program_id'] <= 0) {
        $errors[] = 'Veuillez sélectionner une faculté et un programme.';
    }
    if (!in_array($data['status'], $statuses, true)) {
        $errors[] = 'Statut invalide.';
    }

    if (empty($errors)) {
        $check = $pdo->prepare('SELECT id FROM students WHERE (matricule = :matricule OR email = :email) AND id != :id');
        $check->execute(['matricule' => $data['matricule'], 'email' => $data['email'], 'id' => $id]);
        if ($check->fetch()) {
            $errors[] = 'Ce matricule ou cette adresse e-mail est déjà utilisé(e).';
        }
    }

    if (empty($errors)) {
        $statement = $pdo->prepare('UPDATE students SET matricule = :matricule, first_name = :first_name, last_name = :last_name, sex = :sex,
            birth_date = :birth_date, email = :email, phone = :phone, faculty_id = :faculty_id, program_id = :program_id,
            level = :level, academic_year = :academic_year, status = :status WHERE id = :id');
        $statement->execute([...$data, 'id' => $id]);
        clearOld();
        flash('success', 'Étudiant mis à jour.');
        redirect('index.php');
    }

    keepOld($data);
    flash('error', implode(' ', $errors));
    redirect('edit.php?id=' . $id);
}

$faculties = $pdo->query('SELECT id, name FROM faculties ORDER BY name')->fetchAll();
$programs = $pdo->query('SELECT p.id, p.name, f.name AS faculty_name FROM programs p JOIN faculties f ON f.id = p.faculty_id ORDER BY f.name, p.name')->fetchAll();

$pageTitle = 'Modifier un étudiant';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Répertoire</p><h1>Modifier un étudiant</h1></div>
    <a class="button secondary" href="index.php">Retour à la liste</a>
</section>
<section class="form-page">
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div><label for="matricule">Matricule</label><input id="matricule" name="matricule" value="<?= old('matricule', $student['matricule']) ?>" required></div>
        <div><label for="email">Adresse e-mail</label><input id="email" name="email" type="email" value="<?= old('email', $student['email']) ?>" required></div>
        <div><label for="first_name">Prénom</label><input id="first_name" name="first_name" value="<?= old('first_name', $student['first_name']) ?>" required></div>
        <div><label for="last_name">Nom</label><input id="last_name" name="last_name" value="<?= old('last_name', $student['last_name']) ?>" required></div>
        <div>
            <label for="sex">Sexe</label>
            <select id="sex" name="sex">
                <option value="M" <?= $student['sex'] === 'M' ? 'selected' : '' ?>>Masculin</option>
                <option value="F" <?= $student['sex'] === 'F' ? 'selected' : '' ?>>Féminin</option>
            </select>
        </div>
        <div><label for="birth_date">Date de naissance</label><input id="birth_date" name="birth_date" type="date" value="<?= old('birth_date', (string) $student['birth_date']) ?>"></div>
        <div><label for="phone">Téléphone</label><input id="phone" name="phone" value="<?= old('phone', (string) $student['phone']) ?>"></div>
        <div><label for="academic_year">Année académique</label><input id="academic_year" name="academic_year" value="<?= old('academic_year', $student['academic_year']) ?>" required></div>
        <div>
            <label for="faculty_id">Faculté</label>
            <select id="faculty_id" name="faculty_id" required>
                <?php foreach ($faculties as $f): ?><option value="<?= (int) $f['id'] ?>" <?= (int) $student['faculty_id'] === (int) $f['id'] ? 'selected' : '' ?>><?= e($f['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="program_id">Programme</label>
            <select id="program_id" name="program_id" required>
                <?php foreach ($programs as $p): ?><option value="<?= (int) $p['id'] ?>" <?= (int) $student['program_id'] === (int) $p['id'] ? 'selected' : '' ?>><?= e($p['name'] . ' (' . $p['faculty_name'] . ')') ?></option><?php endforeach; ?>
            </select>
        </div>
        <div><label for="level">Niveau</label><input id="level" name="level" value="<?= old('level', (string) $student['level']) ?>"></div>
        <div>
            <label for="status">Statut</label>
            <select id="status" name="status">
                <?php foreach ($statuses as $s): ?><option value="<?= e($s) ?>" <?= $student['status'] === $s ? 'selected' : '' ?>><?= e(ucfirst($s)) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="full form-actions"><button class="button primary" type="submit">Enregistrer</button></div>
    </form>
</section>
<?php clearOld(); require __DIR__ . '/../includes/footer.php'; ?>
