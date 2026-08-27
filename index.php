<?php

declare(strict_types=1);

require_once __DIR__ . '/config/auth.php';

header('Location: ' . (isAuthenticated() ? '/usfah-soutenance/dashboard/index.php' : '/usfah-soutenance/auth/login.php'));
exit;
