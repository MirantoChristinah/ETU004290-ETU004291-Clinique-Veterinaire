<?php
$workspaceUser = $workspaceUser ?? (utilisateur_connecte() ?? []);
$workspaceName = trim((string) ($workspaceUser['nom_complet'] ?? ''));
$workspaceRole = (string) ($role ?? ($workspaceUser['role'] ?? 'utilisateur'));
$sectionActive = $sectionActive ?? 'dashboard';
$workspaceManagedRole = in_array($workspaceRole, ['gestionnaire', 'administrateur'], true);
$workspaceAdminRole = $workspaceRole === 'administrateur';
preg_match_all('/(?:^|\s)(\p{L})/u', $workspaceName, $workspaceInitials);
$workspaceInitials = strtoupper(implode('', array_slice($workspaceInitials[1] ?? [], 0, 2)));
?>
<aside class="profile-sidebar">
	<a class="profile-brand" href="/accueil" aria-label="VetCare, accueil">
		<span aria-hidden="true">🐾</span>
		<span>VetCare<small>Clinique vétérinaire</small></span>
	</a>

	<nav class="profile-nav" aria-label="Navigation principale">
		<div class="profile-nav-section">
			<p class="profile-nav-heading">Gestion</p>
			<a class="profile-nav-link<?= $sectionActive === 'dashboard' ? ' is-active' : '' ?>" href="/accueil"<?= $sectionActive === 'dashboard' ? ' aria-current="page"' : '' ?>><span aria-hidden="true">▦</span> Tableau de bord</a>
			<span class="profile-nav-link is-disabled" aria-disabled="true"><span aria-hidden="true">♙</span> Clients <small>À venir</small></span>
			<?php if ($workspaceManagedRole): ?>
				<a class="profile-nav-link<?= $sectionActive === 'products' ? ' is-active' : '' ?>" href="/produits"<?= $sectionActive === 'products' ? ' aria-current="page"' : '' ?>><span aria-hidden="true">◇</span> Produits &amp; services</a>
				<a class="profile-nav-link" href="/categories"><span aria-hidden="true">▤</span> Catégories</a>
			<?php endif; ?>
			<span class="profile-nav-link is-disabled" aria-disabled="true"><span aria-hidden="true">▣</span> Commandes <small>À venir</small></span>
		</div>

		<?php if ($workspaceAdminRole): ?>
			<div class="profile-nav-section">
				<p class="profile-nav-heading">Administration</p>
				<a class="profile-nav-link<?= $sectionActive === 'admin-users' ? ' is-active' : '' ?>" href="/admin/comptes"<?= $sectionActive === 'admin-users' ? ' aria-current="page"' : '' ?>><span aria-hidden="true">♙</span> Utilisateurs</a>
				<a class="profile-nav-link<?= $sectionActive === 'admin-roles' ? ' is-active' : '' ?>" href="/admin/roles"<?= $sectionActive === 'admin-roles' ? ' aria-current="page"' : '' ?>><span aria-hidden="true">⚙</span> Gestion des rôles</a>
				<a class="profile-nav-link<?= $sectionActive === 'admin-journal' ? ' is-active' : '' ?>" href="/admin/journal"<?= $sectionActive === 'admin-journal' ? ' aria-current="page"' : '' ?>><span aria-hidden="true">▧</span> Journal d’activité</a>
			</div>
		<?php endif; ?>

		<div class="profile-nav-section">
			<p class="profile-nav-heading">Compte</p>
			<a class="profile-nav-link<?= $sectionActive === 'profile' ? ' is-active' : '' ?>" href="/profil"<?= $sectionActive === 'profile' ? ' aria-current="page"' : '' ?>><span aria-hidden="true">⚙</span> Profil &amp; paramètres</a>
		</div>
	</nav>

	<div class="profile-sidebar-account">
		<div class="profile-user-mini">
			<span class="profile-avatar profile-avatar-small" aria-hidden="true"><?= e($workspaceInitials !== '' ? $workspaceInitials : 'VC') ?></span>
			<span class="profile-user-label"><strong><?= e($workspaceName) ?></strong><small><?= e(libelle_role($workspaceRole)) ?></small></span>
		</div>
		<form method="post" action="/deconnexion">
			<?= csrf_field() ?>
			<button type="submit" class="profile-logout"><span aria-hidden="true">⇥</span> Déconnexion</button>
		</form>
	</div>
</aside>