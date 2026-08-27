<?php

declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
	session_start();
}

function isAuthenticated(): bool
{
	return isset($_SESSION['user']);
}

function requireAuth(): void
{
	if (!isAuthenticated()) {
		header('Location: /usfah-soutenance/auth/login.php');
		exit;
	}
}

function requireRole(array $roles): void
{
	requireAuth();

	$user = currentUser();

	if (!$user || !in_array($user['role'], $roles, true)) {
		http_response_code(403);
		exit('Accès refusé : vous n’avez pas les droits nécessaires pour cette page.');
	}
}

function currentUser(): ?array
{
	return $_SESSION['user'] ?? null;
}
