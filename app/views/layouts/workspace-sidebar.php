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
			<?php if ($workspaceManagedRole): ?>
				<a class="profile-nav-link<?= $sectionActive === 'dashboard' ? ' is-active' : '' ?>" href="/dashboard"<?= $sectionActive === 'dashboard' ? ' aria-current="page"' : '' ?>><span aria-hidden="true">▦</span> Tableau de bord</a>
			<?php endif; ?>
			<a class="profile-nav-link<?= $sectionActive === 'clients' ? ' is-active' : '' ?>" href="/clients"<?= $sectionActive === 'clients' ? ' aria-current="page"' : '' ?>><span aria-hidden="true">♙</span> Clients</a>
			<a class="profile-nav-link<?= $sectionActive === 'animals' ? ' is-active' : '' ?>" href="/animaux"<?= $sectionActive === 'animals' ? ' aria-current="page"' : '' ?>><span aria-hidden="true">♡</span> Animaux</a>
			<a class="profile-nav-link<?= $sectionActive === 'products' ? ' is-active' : '' ?>" href="/produits"<?= $sectionActive === 'products' ? ' aria-current="page"' : '' ?>><span aria-hidden="true">◇</span> Produits &amp; services</a>
			<?php if ($workspaceManagedRole): ?>
				<a class="profile-nav-link<?= $sectionActive === 'categories' ? ' is-active' : '' ?>" href="/categories"<?= $sectionActive === 'categories' ? ' aria-current="page"' : '' ?>><span aria-hidden="true">▤</span> Catégories</a>
			<?php endif; ?>
			<a class="profile-nav-link<?= $sectionActive === 'orders' ? ' is-active' : '' ?>" href="/commandes"<?= $sectionActive === 'orders' ? ' aria-current="page"' : '' ?>><span aria-hidden="true">▣</span> Commandes</a>
		</div>

		<?php if ($workspaceRole === 'gestionnaire' || $workspaceAdminRole): ?>
			<div class="profile-nav-section">
				<p class="profile-nav-heading">Administration</p>
				<?php if ($workspaceRole === 'gestionnaire'): ?>
					<a class="profile-nav-link<?= $sectionActive === 'history' ? ' is-active' : '' ?>" href="/historique"<?= $sectionActive === 'history' ? ' aria-current="page"' : '' ?>><span aria-hidden="true">▧</span> Historique</a>
					<a class="profile-nav-link<?= $sectionActive === 'trash' ? ' is-active' : '' ?>" href="/corbeille"<?= $sectionActive === 'trash' ? ' aria-current="page"' : '' ?>><span aria-hidden="true">▣</span> Corbeille</a>
				<?php endif; ?>
				<?php if ($workspaceAdminRole): ?>
					<a class="profile-nav-link<?= $sectionActive === 'admin-users' ? ' is-active' : '' ?>" href="/admin/comptes"<?= $sectionActive === 'admin-users' ? ' aria-current="page"' : '' ?>><span aria-hidden="true">♙</span> Utilisateurs</a>
					<a class="profile-nav-link<?= $sectionActive === 'admin-roles' ? ' is-active' : '' ?>" href="/admin/roles"<?= $sectionActive === 'admin-roles' ? ' aria-current="page"' : '' ?>><span aria-hidden="true">⚙</span> Gestion des rôles</a>
					<a class="profile-nav-link<?= $sectionActive === 'admin-journal' ? ' is-active' : '' ?>" href="/admin/journal"<?= $sectionActive === 'admin-journal' ? ' aria-current="page"' : '' ?>><span aria-hidden="true">▤</span> Journal d’activité</a>
				<?php endif; ?>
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