<?php

declare(strict_types=1);

function e(?string $value): string
{
	return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
	header('Location: ' . $path);
	exit;
}

function flash(string $type, string $message): void
{
	$_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function consumeFlashes(): array
{
	$flashes = $_SESSION['flash'] ?? [];
	unset($_SESSION['flash']);

	return $flashes;
}

function old(string $key, string $default = ''): string
{
	return e($_SESSION['old'][$key] ?? $default);
}

function keepOld(array $data): void
{
	$_SESSION['old'] = $data;
}

function clearOld(): void
{
	unset($_SESSION['old']);
}

function formatDate(?string $date): string
{
	if (!$date) {
		return '—';
	}

	$timestamp = strtotime($date);

	return $timestamp ? date('d/m/Y', $timestamp) : '—';
}

function formatTime(?string $time): string
{
	if (!$time) {
		return '—';
	}

	$timestamp = strtotime($time);

	return $timestamp ? date('H:i', $timestamp) : '—';
}

function handleDelete(PDO $pdo, string $table, int $id, string $label): never
{
	if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
		flash('error', 'Votre session a expiré. Veuillez réessayer.');
		redirect('index.php');
	}

	try {
		$statement = $pdo->prepare("DELETE FROM {$table} WHERE id = :id");
		$statement->execute(['id' => $id]);

		if ($statement->rowCount() > 0) {
			flash('success', $label . ' supprimé(e) avec succès.');
		} else {
			flash('error', $label . ' introuvable.');
		}
	} catch (PDOException $exception) {
		if ($exception->getCode() === '23000') {
			flash('error', $label . ' ne peut pas être supprimé(e) car il/elle est utilisé(e) ailleurs dans le système.');
		} else {
			throw $exception;
		}
	}

	redirect('index.php');
}
