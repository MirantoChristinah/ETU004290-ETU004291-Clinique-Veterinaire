<?php
$titre = $produit['nom'];
require __DIR__ . '/../layouts/header.php';
?>

<p class="breadcrumb"><a href="/produits">Produits &amp; Services</a> / Fiche</p>
<div class="page-heading">
	<div>
		<p class="eyebrow">Catalogue · <?= e(libelle_type_produit((string) $produit['type'])) ?></p>
		<h1><?= e($produit['nom']) ?></h1>
		<p class="muted">Fiche de gestion du produit ou service.</p>
	</div>
	<a class="btn btn-secondary" href="/produits">Retour à la liste</a>
</div>

<section class="panel">
	<p>
		<span class="badge <?= $produit['type'] === 'produit' ? 'badge-success' : '' ?>">
			<?= e(libelle_type_produit((string) $produit['type'])) ?>
		</span>
		<?php if ((int) $produit['est_actif'] === 1): ?>
			<span class="badge badge-success">Actif</span>
		<?php else: ?>
			<span class="badge badge-muted">Inactif</span>
		<?php endif; ?>
	</p>

	<p class="lead">
		<?= ($produit['description'] ?? '') !== ''
			? nl2br(e((string) $produit['description']))
			: '<span class="muted">Aucune description.</span>' ?>
	</p>

	<div class="detail-grid">
		<div>
			<p class="muted small">Catégorie</p>
			<p>
				<?php if ($produit['categorie_id'] !== null): ?>
					<a href="/categories/<?= (int) $produit['categorie_id'] ?>">
						<?= e((string) $produit['categorie_nom']) ?>
					</a>
				<?php else: ?>
					<span class="muted">Sans catégorie</span>
				<?php endif; ?>
			</p>
		</div>
		<div>
			<p class="muted small">Prix unitaire</p>
			<p><strong><?= e(formater_ariary($produit['prix_unitaire'])) ?></strong></p>
		</div>
		<div>
			<p class="muted small">Stock</p>
			<p>
				<?= $produit['type'] === 'service'
					? '— <span class="muted">(service)</span>'
					: e((string) $produit['quantite_stock']) ?>
			</p>
		</div>
		<div>
			<p class="muted small">Créé le</p>
			<p><?= e(formater_date((string) $produit['date_creation'])) ?></p>
		</div>
		<div>
			<p class="muted small">Modifié le</p>
			<p><?= e(formater_date((string) $produit['date_modification'])) ?></p>
		</div>
	</div>

	<div class="actions">
		<?php if ($role === 'gestionnaire'): ?>
			<a class="btn btn-primary" href="/produits/<?= (int) $produit['id'] ?>/modifier">Modifier</a>
		<?php endif; ?>
		<?php if ((int) $produit['est_actif'] === 1): ?>
			<a class="btn btn-secondary" href="/produit/<?= (int) $produit['id'] ?>">Voir la fiche publique</a>
		<?php endif; ?>
		<?php if ($role === 'gestionnaire'): ?>
			<form
				method="post"
				action="/produits/<?= (int) $produit['id'] ?>/supprimer"
				class="inline-form"
				data-confirm="Placer « <?= e($produit['nom']) ?> » dans la corbeille ?"
			>
				<?= csrf_field() ?>
				<button type="submit" class="btn btn-danger">Supprimer</button>
			</form>
		<?php endif; ?>
	</div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
