<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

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
        $check = $pdo->prepare('SELECT id FROM jury_members WHERE email = :email');
        $check->execute(['email' => $data['email']]);
        if ($check->fetch()) {
            $errors[] = 'Cette adresse e-mail est déjà utilisée.';
        }
    }

    if (empty($errors)) {
        $statement = $pdo->prepare('INSERT INTO jury_members (first_name, last_name, email, phone, specialty, institution) VALUES (:first_name, :last_name, :email, :phone, :specialty, :institution)');
        $statement->execute($data);
        clearOld();
        flash('success', 'Membre de jury ajouté avec succès.');
        redirect('index.php');
    }

    keepOld($data);
    flash('error', implode(' ', $errors));
    redirect('create.php');
}

$pageTitle = 'Ajouter un membre de jury';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Répertoire</p><h1>Ajouter un membre de jury</h1></div>
    <a class="button secondary" href="index.php">Retour à la liste</a>
</section>
<section class="form-page">
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div><label for="first_name">Prénom</label><input id="first_name" name="first_name" value="<?= old('first_name') ?>" required></div>
        <div><label for="last_name">Nom</label><input id="last_name" name="last_name" value="<?= old('last_name') ?>" required></div>
        <div><label for="email">Adresse e-mail</label><input id="email" name="email" type="email" value="<?= old('email') ?>" required></div>
        <div><label for="phone">Téléphone</label><input id="phone" name="phone" value="<?= old('phone') ?>"></div>
        <div><label for="specialty">Spécialité</label><input id="specialty" name="specialty" value="<?= old('specialty') ?>"></div>
        <div><label for="institution">Institution</label><input id="institution" name="institution" value="<?= old('institution') ?>"></div>
        <div class="full form-actions"><button class="button primary" type="submit">Enregistrer</button></div>
    </form>
</section>
<?php clearOld(); require __DIR__ . '/../includes/footer.php'; ?>
