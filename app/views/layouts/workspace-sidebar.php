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
		<span class="profile-brand-icon" aria-hidden="true"><?= icone_svg('logo') ?></span>
		<span>VetCare<small>Clinique vétérinaire</small></span>
	</a>

	<nav class="profile-nav" aria-label="Navigation principale">
		<div class="profile-nav-section">
			<p class="profile-nav-heading">Gestion</p>
			<?php if ($workspaceManagedRole): ?>
				<a class="profile-nav-link<?= $sectionActive === 'dashboard' ? ' is-active' : '' ?>" href="/dashboard"<?= $sectionActive === 'dashboard' ? ' aria-current="page"' : '' ?>><span class="profile-nav-icon" aria-hidden="true"><?= icone_svg('dashboard') ?></span> <?= e(t('nav.dashboard')) ?></a>
			<?php endif; ?>
			<a class="profile-nav-link<?= $sectionActive === 'clients' ? ' is-active' : '' ?>" href="/clients"<?= $sectionActive === 'clients' ? ' aria-current="page"' : '' ?>><span class="profile-nav-icon" aria-hidden="true"><?= icone_svg('client') ?></span> <?= e(t('nav.clients')) ?></a>
			<a class="profile-nav-link<?= $sectionActive === 'animals' ? ' is-active' : '' ?>" href="/animaux"<?= $sectionActive === 'animals' ? ' aria-current="page"' : '' ?>><span class="profile-nav-icon" aria-hidden="true"><?= icone_svg('animal') ?></span> <?= e(t('nav.animals')) ?></a>
			<a class="profile-nav-link<?= $sectionActive === 'products' ? ' is-active' : '' ?>" href="/produits"<?= $sectionActive === 'products' ? ' aria-current="page"' : '' ?>><span class="profile-nav-icon" aria-hidden="true"><?= icone_svg('produit') ?></span> <?= e(t('nav.products')) ?></a>
			<?php if ($workspaceManagedRole): ?>
				<a class="profile-nav-link<?= $sectionActive === 'categories' ? ' is-active' : '' ?>" href="/categories"<?= $sectionActive === 'categories' ? ' aria-current="page"' : '' ?>><span class="profile-nav-icon" aria-hidden="true"><?= icone_svg('categorie') ?></span> Catégories</a>
			<?php endif; ?>
			<a class="profile-nav-link<?= $sectionActive === 'orders' ? ' is-active' : '' ?>" href="/commandes"<?= $sectionActive === 'orders' ? ' aria-current="page"' : '' ?>><span class="profile-nav-icon" aria-hidden="true"><?= icone_svg('commande') ?></span> <?= e(t('nav.orders')) ?></a>
		</div>

		<?php if ($workspaceRole === 'gestionnaire' || $workspaceAdminRole): ?>
			<div class="profile-nav-section">
				<p class="profile-nav-heading">Administration</p>
				<?php if ($workspaceRole === 'gestionnaire'): ?>
					<a class="profile-nav-link<?= $sectionActive === 'history' ? ' is-active' : '' ?>" href="/historique"<?= $sectionActive === 'history' ? ' aria-current="page"' : '' ?>><span class="profile-nav-icon" aria-hidden="true"><?= icone_svg('historique') ?></span> <?= e(t('nav.history')) ?></a>
				<?php endif; ?>
				<a class="profile-nav-link<?= $sectionActive === 'trash' ? ' is-active' : '' ?>" href="/corbeille"<?= $sectionActive === 'trash' ? ' aria-current="page"' : '' ?>><span class="profile-nav-icon" aria-hidden="true"><?= icone_svg('corbeille') ?></span> <?= e(t('nav.trash')) ?></a>
				<?php if ($workspaceAdminRole): ?>
					<a class="profile-nav-link<?= $sectionActive === 'admin-users' ? ' is-active' : '' ?>" href="/admin/comptes"<?= $sectionActive === 'admin-users' ? ' aria-current="page"' : '' ?>><span class="profile-nav-icon" aria-hidden="true"><?= icone_svg('client') ?></span> <?= e(t('nav.accounts')) ?></a>
					<a class="profile-nav-link<?= $sectionActive === 'admin-roles' ? ' is-active' : '' ?>" href="/admin/roles"<?= $sectionActive === 'admin-roles' ? ' aria-current="page"' : '' ?>><span class="profile-nav-icon" aria-hidden="true"><?= icone_svg('role') ?></span> <?= e(t('nav.roles')) ?></a>
					<a class="profile-nav-link<?= $sectionActive === 'admin-journal' ? ' is-active' : '' ?>" href="/admin/journal"<?= $sectionActive === 'admin-journal' ? ' aria-current="page"' : '' ?>><span class="profile-nav-icon" aria-hidden="true"><?= icone_svg('journal') ?></span> <?= e(t('nav.journal')) ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="profile-nav-section">
			<p class="profile-nav-heading">Compte</p>
			<a class="profile-nav-link<?= $sectionActive === 'profile' ? ' is-active' : '' ?>" href="/profil"<?= $sectionActive === 'profile' ? ' aria-current="page"' : '' ?>><span class="profile-nav-icon" aria-hidden="true"><?= icone_svg('profil') ?></span> <?= e(t('nav.profile')) ?></a>
		</div>
	</nav>

	<div class="profile-sidebar-account">
		<div class="profile-user-mini">
			<span class="profile-avatar profile-avatar-small" aria-hidden="true"><?= e($workspaceInitials !== '' ? $workspaceInitials : 'VC') ?></span>
			<span class="profile-user-label"><strong><?= e($workspaceName) ?></strong><small><?= e(libelle_role($workspaceRole)) ?></small></span>
		</div>
		<form method="post" action="/deconnexion">
			<?= csrf_field() ?>
			<button type="submit" class="profile-logout"><span class="profile-nav-icon" aria-hidden="true"><?= icone_svg('deconnexion') ?></span> <?= e(t('nav.logout')) ?></button>
		</form>
	</div>
</aside>