<?php
$titre = $produit['nom'] ?? 'Produit';
require __DIR__ . '/layouts/header.php';
?>

<div class="page-heading">
	<div>
		<p class="eyebrow">Produit / service</p>
		<h1><?= e($produit['nom'] ?? '') ?></h1>
	</div>
	<a class="btn btn-secondary" href="/api/produits">Voir l’API produits</a>
</div>

<section class="panel">
	<?php if (($produit['type'] ?? '') === 'service'): ?>
		<p><span class="badge">Service</span></p>
	<?php else: ?>
		<p><span class="badge badge-success">Produit</span></p>
	<?php endif; ?>

	<p class="lead"><?= e($produit['description'] ?? 'Aucune description.') ?></p>

	<p>
		<strong>Prix :</strong> <?= e((string) ($produit['prix'] ?? 0)) ?>
		<?php if (($produit['type'] ?? '') === 'produit'): ?>
			· <strong>Stock :</strong> <?= e((string) ($produit['quantite_stock'] ?? 0)) ?>
		<?php endif; ?>
	</p>

	<div class="actions">
		<a class="btn btn-primary" href="/accueil">Retour à l’accueil</a>
	</div>
</section>

<?php require __DIR__ . '/layouts/footer.php'; ?>
