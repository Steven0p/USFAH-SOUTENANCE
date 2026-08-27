<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/csrf.php';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Votre session a expiré. Veuillez réessayer.';
    } elseif (trim((string) ($_POST['email'] ?? '')) === '' || ($_POST['password'] ?? '') === '') {
        $error = 'Veuillez renseigner votre adresse e-mail et votre mot de passe.';
    } else {
        $_SESSION['user'] = [
            'name' => 'Administrateur',
            'email' => trim((string) $_POST['email']),
        ];
        header('Location: /usfah-soutenance/dashboard/index.php');
        exit;
    }
}

$pageTitle = 'Connexion';
require __DIR__ . '/../includes/header.php';
?>
<section class="auth-page">
    <div class="auth-panel">
        <p class="eyebrow">Espace administratif</p>
        <h1>Gérer les soutenances avec clarté.</h1>
        <p class="muted">Connectez-vous pour accéder au calendrier, aux jurys et aux résultats.</p>
        <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post" class="stack-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" autocomplete="username" required>
            <label for="password">Mot de passe</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <button class="button primary" type="submit">Se connecter</button>
        </form>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
