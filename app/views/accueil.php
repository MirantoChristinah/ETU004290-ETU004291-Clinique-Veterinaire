<?php
$titre = 'Accueil';
require __DIR__ . '/layouts/header.php';
$produits = $produits ?? [];
?>

<div class="public-home">
	<section class="public-home-hero">
		<div class="public-home-copy">
			<p class="eyebrow">VetCare · Clinique vétérinaire</p>
			<h1>Les bons soins commencent par un suivi clair.</h1>
			<p>Retrouvez le catalogue de produits et services de la clinique, et accédez à votre espace sécurisé.</p>
			<div class="public-home-actions">
				<a class="btn btn-primary" href="/connexion">Se connecter</a>
				<a class="btn btn-secondary" href="/inscription">Créer un compte</a>
			</div>
		</div>
		<div class="public-home-mark" aria-hidden="true"><?= icone_svg('logo') ?></div>
	</section>

	<section class="public-home-catalogue" aria-labelledby="titre-produits">
		<div class="public-home-section-heading">
			<div>
				<p class="eyebrow">À découvrir</p>
				<h2 id="titre-produits">Produits &amp; services</h2>
			</div>
			<span><?= e((string) count($produits)) ?> références</span>
		</div>

		<?php if ($produits === []): ?>
			<div class="empty-state"><p>Aucun produit ou service n’est disponible pour le moment.</p></div>
		<?php else: ?>
			<div class="public-product-grid">
				<?php foreach (array_slice($produits, 0, 6) as $produit): ?>
					<article class="public-product">
						<span class="public-product-type <?= ($produit['type'] ?? '') === 'service' ? 'is-service' : '' ?>">
							<?= e(($produit['type'] ?? '') === 'service' ? 'Service' : 'Produit') ?>
						</span>
						<h3><a href="/produit/<?= (int) $produit['id'] ?>"><?= e($produit['nom'] ?? '') ?></a></h3>
						<p><?= e($produit['description'] ?? 'Une référence proposée par la clinique.') ?></p>
						<strong><?= e(formater_ariary($produit['prix'] ?? null)) ?></strong>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</section>
</div>

<?php require __DIR__ . '/layouts/footer.php'; ?>
