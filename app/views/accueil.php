<?php
$titre = 'Accueil';
require __DIR__ . '/layouts/header.php';
$utilisateur = utilisateur_connecte();
$role = role_actuel();
$produits = $produits ?? [];
?>

<section class="hero">
	<div>
		<p class="eyebrow">Clinique vétérinaire</p>
		<h1>Bienvenue sur VetCare</h1>
		<p class="lead">
			Une application simple pour suivre les clients, les animaux,
			les produits et les commandes de la clinique.
		</p>
	</div>
	<div class="hero-icon" aria-hidden="true">🐶</div>
</section>

<section class="panel" aria-labelledby="titre-produits">
	<div class="page-heading">
		<div>
			<p class="eyebrow">Catalogue</p>
			<h2 id="titre-produits">Produits et services</h2>
		</div>
	</div>

	<?php if ($produits === []): ?>
		<div class="empty-state">
			<p>Aucun produit ou service n’est disponible pour le moment.</p>
		</div>
	<?php else: ?>
		<div class="cards">
			<?php foreach ($produits as $produit): ?>
				<article class="card">
					<p>
						<span class="badge <?= ($produit['type'] ?? '') === 'service' ? '' : 'badge-success' ?>">
							<?= e(($produit['type'] ?? '') === 'service' ? 'Service' : 'Produit') ?>
						</span>
					</p>
					<h3>
						<a href="/produit/<?= (int) $produit['id'] ?>">
							<?= e($produit['nom'] ?? '') ?>
						</a>
					</h3>
					<p><?= e($produit['description'] ?? 'Aucune description.') ?></p>
					<p class="muted">Prix : <?= e(formater_ariary($produit['prix'] ?? null)) ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>

<?php if ($utilisateur === null): ?>
	<section class="cards" aria-label="Accès rapides">
		<article class="card">
			<h2>Vous avez déjà un compte ?</h2>
			<p>Connectez-vous pour accéder à votre espace.</p>
			<a class="btn btn-primary" href="/connexion">Se connecter</a>
		</article>
		<article class="card">
			<h2>Première visite ?</h2>
			<p>Créez un compte utilisateur en quelques secondes.</p>
			<a class="btn btn-secondary" href="/inscription">Créer un compte</a>
		</article>
	</section>
<?php else: ?>
	<section class="panel">
		<h2>Bonjour <?= e($utilisateur['nom_complet']) ?> 👋</h2>
		<p>
			Vous êtes connecté avec le rôle
			<strong><?= e(libelle_role((string) $role)) ?></strong>.
		</p>

		<?php if ($role === 'administrateur'): ?>
			<div class="actions">
				<a class="btn btn-primary" href="/produits">Gérer les produits</a>
				<a class="btn btn-primary" href="/categories">Gérer les catégories</a>
				<a class="btn btn-secondary" href="/admin/comptes">Gérer les comptes</a>
				<a class="btn btn-secondary" href="/admin/roles">Gérer les rôles</a>
				<a class="btn btn-secondary" href="/admin/journal">Consulter le journal</a>
			</div>
			<p class="muted">
				Les modules clients, animaux, commandes et tableau de bord seront
				ajoutés dans les prochaines étapes du projet.
			</p>
		<?php elseif ($role === 'gestionnaire'): ?>
			<div class="actions">
				<a class="btn btn-primary" href="/produits">Gérer les produits et services</a>
				<a class="btn btn-secondary" href="/categories">Gérer les catégories</a>
			</div>
			<p class="muted">
				Les modules clients, animaux, commandes et tableau de bord seront
				ajoutés dans les prochaines étapes.
			</p>
		<?php else: ?>
			<p class="muted">
				Les modules clients, animaux et commandes seront ajoutés dans les
				prochaines étapes. Votre compte est prêt.
			</p>
		<?php endif; ?>
	</section>
<?php endif; ?>

<?php require __DIR__ . '/layouts/footer.php'; ?>
