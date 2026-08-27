<?php $currentUser = currentUser(); ?>
<aside class="sidebar">
	<p class="sidebar-label">Pilotage</p>
	<nav>
		<a href="<?= $basePath ?>/dashboard/index.php">Tableau de bord</a>
		<a href="<?= $basePath ?>/students/index.php">Étudiants</a>
		<a href="<?= $basePath ?>/faculties/index.php">Facultés</a>
		<a href="<?= $basePath ?>/programs/index.php">Programmes</a>
		<a href="<?= $basePath ?>/supervisors/index.php">Encadreurs</a>
		<a href="<?= $basePath ?>/theses/index.php">Mémoires</a>
		<a href="<?= $basePath ?>/jury-members/index.php">Jury</a>
		<a href="<?= $basePath ?>/defenses/index.php">Soutenances</a>
		<a href="<?= $basePath ?>/rooms/index.php">Salles</a>
		<a href="<?= $basePath ?>/results/index.php">Résultats</a>
		<a href="<?= $basePath ?>/corrections/index.php">Corrections</a>
		<?php if ($currentUser && $currentUser['role'] === 'admin'): ?>
			<a href="<?= $basePath ?>/users/index.php">Utilisateurs</a>
		<?php endif; ?>
	</nav>
</aside>
