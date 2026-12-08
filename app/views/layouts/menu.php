<?php
/**
 * Menu principal, adapté au rôle de l'utilisateur connecté.
 *
 * Variables fournies par layouts/header.php : $utilisateur, $role.
 */
?>
<nav aria-label="Navigation principale">
	<ul class="menu">
		<li><a href="/accueil">Accueil</a></li>

		<?php if ($utilisateur === null): ?>
			<li><a href="/connexion">Connexion</a></li>
			<li><a class="btn btn-primary btn-small" href="/inscription">Inscription</a></li>
		<?php else: ?>
			<li><a href="/clients">Clients</a></li>
			<li><a href="/produits">Produits</a></li>
			<li><a href="/commandes">Commandes</a></li>

			<?php if ($role === 'gestionnaire'): ?>
				<li><a href="/categories">Catégories</a></li>
			<?php endif; ?>

			<?php if ($role === 'administrateur'): ?>
				<li><a href="/admin/comptes">Comptes</a></li>
				<li><a href="/admin/roles">Rôles</a></li>
				<li><a href="/admin/journal">Journal</a></li>
			<?php endif; ?>

			<li><a href="/profil">Profil</a></li>

			<li class="menu-user">
				<span class="badge badge-role" title="Rôle">
					<?= e(libelle_role((string) $role)) ?>
				</span>
				<span class="menu-nom"><?= e($utilisateur['nom_complet']) ?></span>
			</li>

			<li>
				<form method="post" action="/deconnexion" class="inline-form">
					<?= csrf_field() ?>
					<button type="submit" class="link-button">Déconnexion</button>
				</form>
			</li>
		<?php endif; ?>
	</ul>
</nav>
