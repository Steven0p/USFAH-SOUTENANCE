<?php $user = currentUser(); ?>
<header class="topbar">
	<a class="brand" href="<?= $basePath ?>/dashboard/index.php">USFAH <span>SOUTENANCE</span></a>
	<?php if ($user): ?>
		<div class="topbar-user">
			<span><?= htmlspecialchars($user['name']) ?></span>
			<a href="<?= $basePath ?>/auth/logout.php">Déconnexion</a>
		</div>
	<?php endif; ?>
</header>
