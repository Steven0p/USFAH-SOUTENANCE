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

function currentUser(): ?array
{
	return $_SESSION['user'] ?? null;
}
