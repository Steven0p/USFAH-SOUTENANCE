<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireRole(['admin']);
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

$id = (int) ($_GET['id'] ?? 0);
$statement = $pdo->prepare('SELECT * FROM users WHERE id = :id');
$statement->execute(['id' => $id]);
$user = $statement->fetch();

if (!$user) {
    flash('error', 'Utilisateur introuvable.');
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'first_name' => trim((string) ($_POST['first_name'] ?? '')),
        'last_name' => trim((string) ($_POST['last_name'] ?? '')),
        'email' => trim((string) ($_POST['email'] ?? '')),
        'role' => (string) ($_POST['role'] ?? 'responsable'),
    ];
    $password = (string) ($_POST['password'] ?? '');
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
    if (!in_array($data['role'], ['admin', 'responsable'], true)) {
        $errors[] = 'Rôle invalide.';
    }
    if ($password !== '' && strlen($password) < 8) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }

    if (empty($errors)) {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = :email AND id != :id');
        $check->execute(['email' => $data['email'], 'id' => $id]);
        if ($check->fetch()) {
            $errors[] = 'Cette adresse e-mail est déjà utilisée.';
        }
    }

    if (empty($errors)) {
        if ($password !== '') {
            $statement = $pdo->prepare('UPDATE users SET first_name = :first_name, last_name = :last_name, email = :email, role = :role, password_hash = :password_hash WHERE id = :id');
            $statement->execute([...$data, 'password_hash' => password_hash($password, PASSWORD_DEFAULT), 'id' => $id]);
        } else {
            $statement = $pdo->prepare('UPDATE users SET first_name = :first_name, last_name = :last_name, email = :email, role = :role WHERE id = :id');
            $statement->execute([...$data, 'id' => $id]);
        }
        clearOld();
        flash('success', 'Utilisateur mis à jour.');
        redirect('index.php');
    }

    keepOld($data);
    flash('error', implode(' ', $errors));
    redirect('edit.php?id=' . $id);
}

$pageTitle = 'Modifier un utilisateur';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Administration</p><h1>Modifier un utilisateur</h1></div>
    <a class="button secondary" href="index.php">Retour à la liste</a>
</section>
<section class="form-page">
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div><label for="first_name">Prénom</label><input id="first_name" name="first_name" value="<?= old('first_name', $user['first_name']) ?>" required></div>
        <div><label for="last_name">Nom</label><input id="last_name" name="last_name" value="<?= old('last_name', $user['last_name']) ?>" required></div>
        <div class="full"><label for="email">Adresse e-mail</label><input id="email" name="email" type="email" value="<?= old('email', $user['email']) ?>" required></div>
        <div><label for="password">Nouveau mot de passe</label><input id="password" name="password" type="password" minlength="8" placeholder="Laisser vide pour ne pas changer"></div>
        <div>
            <label for="role">Rôle</label>
            <select id="role" name="role">
                <option value="responsable" <?= $user['role'] === 'responsable' ? 'selected' : '' ?>>Responsable académique</option>
                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Administrateur</option>
            </select>
        </div>
        <div class="full form-actions">
            <button class="button primary" type="submit">Enregistrer</button>
        </div>
    </form>
</section>
<?php clearOld(); require __DIR__ . '/../includes/footer.php'; ?>
