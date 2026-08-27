<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$id = (int) ($_GET['id'] ?? 0);
$statement = $pdo->prepare('SELECT * FROM jury_members WHERE id = :id');
$statement->execute(['id' => $id]);
$member = $statement->fetch();

if (!$member) {
    flash('error', 'Membre de jury introuvable.');
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'first_name' => trim((string) ($_POST['first_name'] ?? '')),
        'last_name' => trim((string) ($_POST['last_name'] ?? '')),
        'email' => trim((string) ($_POST['email'] ?? '')),
        'phone' => trim((string) ($_POST['phone'] ?? '')),
        'specialty' => trim((string) ($_POST['specialty'] ?? '')),
        'institution' => trim((string) ($_POST['institution'] ?? '')),
    ];
    $errors = [];

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Votre session a expiré. Veuillez réessayer.';
    }
    if ($data['first_name'] === '' || $data['last_name'] === '') {
        $errors[] = 'Le nom et le prénom sont obligatoires.';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Adresse e-mail invalide.';
    }

    if (empty($errors)) {
        $check = $pdo->prepare('SELECT id FROM jury_members WHERE email = :email AND id != :id');
        $check->execute(['email' => $data['email'], 'id' => $id]);
        if ($check->fetch()) {
            $errors[] = 'Cette adresse e-mail est déjà utilisée.';
        }
    }

    if (empty($errors)) {
        $statement = $pdo->prepare('UPDATE jury_members SET first_name = :first_name, last_name = :last_name, email = :email, phone = :phone, specialty = :specialty, institution = :institution WHERE id = :id');
        $statement->execute([...$data, 'id' => $id]);
        clearOld();
        flash('success', 'Membre de jury mis à jour.');
        redirect('index.php');
    }

    keepOld($data);
    flash('error', implode(' ', $errors));
    redirect('edit.php?id=' . $id);
}

$pageTitle = 'Modifier un membre de jury';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Répertoire</p><h1>Modifier un membre de jury</h1></div>
    <a class="button secondary" href="index.php">Retour à la liste</a>
</section>
<section class="form-page">
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div><label for="first_name">Prénom</label><input id="first_name" name="first_name" value="<?= old('first_name', $member['first_name']) ?>" required></div>
        <div><label for="last_name">Nom</label><input id="last_name" name="last_name" value="<?= old('last_name', $member['last_name']) ?>" required></div>
        <div><label for="email">Adresse e-mail</label><input id="email" name="email" type="email" value="<?= old('email', $member['email']) ?>" required></div>
        <div><label for="phone">Téléphone</label><input id="phone" name="phone" value="<?= old('phone', (string) $member['phone']) ?>"></div>
        <div><label for="specialty">Spécialité</label><input id="specialty" name="specialty" value="<?= old('specialty', (string) $member['specialty']) ?>"></div>
        <div><label for="institution">Institution</label><input id="institution" name="institution" value="<?= old('institution', (string) $member['institution']) ?>"></div>
        <div class="full form-actions"><button class="button primary" type="submit">Enregistrer</button></div>
    </form>
</section>
<?php clearOld(); require __DIR__ . '/../includes/footer.php'; ?>
