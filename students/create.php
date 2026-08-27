<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$statuses = ['actif', 'inactif', 'diplômé'];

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
    if (!in_array($data['sex'], ['M', 'F'], true)) {
        $errors[] = 'Sexe invalide.';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Adresse e-mail invalide.';
    }
    if ($data['faculty_id'] <= 0 || $data['program_id'] <= 0) {
        $errors[] = 'Veuillez sélectionner une faculté et un programme.';
    }
    if ($data['academic_year'] === '') {
        $errors[] = 'L\'année académique est obligatoire.';
    }
    if (!in_array($data['status'], $statuses, true)) {
        $errors[] = 'Statut invalide.';
    }

    if (empty($errors)) {
        $check = $pdo->prepare('SELECT id FROM students WHERE matricule = :matricule OR email = :email');
        $check->execute(['matricule' => $data['matricule'], 'email' => $data['email']]);
        if ($check->fetch()) {
            $errors[] = 'Ce matricule ou cette adresse e-mail est déjà utilisé(e).';
        }
    }

    if (empty($errors)) {
        $statement = $pdo->prepare('INSERT INTO students (matricule, first_name, last_name, sex, birth_date, email, phone, faculty_id, program_id, level, academic_year, status)
            VALUES (:matricule, :first_name, :last_name, :sex, :birth_date, :email, :phone, :faculty_id, :program_id, :level, :academic_year, :status)');
        $statement->execute($data);
        clearOld();
        flash('success', 'Étudiant ajouté avec succès.');
        redirect('index.php');
    }

    keepOld($data);
    flash('error', implode(' ', $errors));
    redirect('create.php');
}

$faculties = $pdo->query('SELECT id, name FROM faculties ORDER BY name')->fetchAll();
$programs = $pdo->query('SELECT p.id, p.name, f.name AS faculty_name FROM programs p JOIN faculties f ON f.id = p.faculty_id ORDER BY f.name, p.name')->fetchAll();

$pageTitle = 'Ajouter un étudiant';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Répertoire</p><h1>Ajouter un étudiant</h1></div>
    <a class="button secondary" href="index.php">Retour à la liste</a>
</section>
<section class="form-page">
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div><label for="matricule">Matricule</label><input id="matricule" name="matricule" value="<?= old('matricule') ?>" required></div>
        <div><label for="email">Adresse e-mail</label><input id="email" name="email" type="email" value="<?= old('email') ?>" required></div>
        <div><label for="first_name">Prénom</label><input id="first_name" name="first_name" value="<?= old('first_name') ?>" required></div>
        <div><label for="last_name">Nom</label><input id="last_name" name="last_name" value="<?= old('last_name') ?>" required></div>
        <div>
            <label for="sex">Sexe</label>
            <select id="sex" name="sex"><option value="M">Masculin</option><option value="F">Féminin</option></select>
        </div>
        <div><label for="birth_date">Date de naissance</label><input id="birth_date" name="birth_date" type="date" value="<?= old('birth_date') ?>"></div>
        <div><label for="phone">Téléphone</label><input id="phone" name="phone" value="<?= old('phone') ?>"></div>
        <div><label for="academic_year">Année académique</label><input id="academic_year" name="academic_year" value="<?= old('academic_year', '2025-2026') ?>" placeholder="2025-2026" required></div>
        <div>
            <label for="faculty_id">Faculté</label>
            <select id="faculty_id" name="faculty_id" required>
                <option value="">— Sélectionner —</option>
                <?php foreach ($faculties as $f): ?><option value="<?= (int) $f['id'] ?>"><?= e($f['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="program_id">Programme</label>
            <select id="program_id" name="program_id" required>
                <option value="">— Sélectionner —</option>
                <?php foreach ($programs as $p): ?><option value="<?= (int) $p['id'] ?>"><?= e($p['name'] . ' (' . $p['faculty_name'] . ')') ?></option><?php endforeach; ?>
            </select>
        </div>
        <div><label for="level">Niveau</label><input id="level" name="level" value="<?= old('level') ?>" placeholder="Ex. L4, M2"></div>
        <div>
            <label for="status">Statut</label>
            <select id="status" name="status">
                <?php foreach ($statuses as $s): ?><option value="<?= e($s) ?>"><?= e(ucfirst($s)) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="full form-actions"><button class="button primary" type="submit">Enregistrer</button></div>
    </form>
</section>
<?php clearOld(); require __DIR__ . '/../includes/footer.php'; ?>
