<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
requireAuth();
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => trim((string) ($_POST['name'] ?? '')),
        'campus' => trim((string) ($_POST['campus'] ?? '')),
        'capacity' => $_POST['capacity'] !== '' ? (int) $_POST['capacity'] : null,
        'availability' => (string) ($_POST['availability'] ?? 'disponible'),
        'description' => trim((string) ($_POST['description'] ?? '')),
    ];
    $errors = [];

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Votre session a expiré. Veuillez réessayer.';
    }
    if ($data['name'] === '') {
        $errors[] = 'Le nom de la salle est obligatoire.';
    }
    if (!in_array($data['availability'], ['disponible', 'indisponible'], true)) {
        $errors[] = 'Disponibilité invalide.';
    }

    if (empty($errors)) {
        $statement = $pdo->prepare('INSERT INTO rooms (name, campus, capacity, availability, description) VALUES (:name, :campus, :capacity, :availability, :description)');
        $statement->execute($data);
        clearOld();
        flash('success', 'Salle ajoutée avec succès.');
        redirect('index.php');
    }

    keepOld($data);
    flash('error', implode(' ', $errors));
    redirect('create.php');
}

$pageTitle = 'Ajouter une salle';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">Logistique</p><h1>Ajouter une salle</h1></div>
    <a class="button secondary" href="index.php">Retour à la liste</a>
</section>
<section class="form-page">
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div><label for="name">Nom ou numéro</label><input id="name" name="name" value="<?= old('name') ?>" required></div>
        <div><label for="campus">Campus</label><input id="campus" name="campus" value="<?= old('campus') ?>"></div>
        <div><label for="capacity">Capacité</label><input id="capacity" name="capacity" type="number" min="1" value="<?= old('capacity') ?>"></div>
        <div>
            <label for="availability">Disponibilité</label>
            <select id="availability" name="availability">
                <option value="disponible">Disponible</option>
                <option value="indisponible">Indisponible</option>
            </select>
        </div>
        <div class="full"><label for="description">Description</label><textarea id="description" name="description"><?= old('description') ?></textarea></div>
        <div class="full form-actions"><button class="button primary" type="submit">Enregistrer</button></div>
    </form>
</section>
<?php clearOld(); require __DIR__ . '/../includes/footer.php'; ?>
