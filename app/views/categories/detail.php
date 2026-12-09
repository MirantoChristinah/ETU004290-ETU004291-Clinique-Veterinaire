<?php
$titre = 'Catégorie : ' . $categorie['nom'];
require __DIR__ . '/../layouts/header.php';
?>

<p class="breadcrumb"><a href="/categories">Catégories</a> / Fiche</p>
<div class="page-heading">
	<div>
		<p class="eyebrow">Catalogue · Catégorie</p>
		<h1><?= e($categorie['nom']) ?></h1>
		<p class="muted">Détail de la catégorie et produits associés.</p>
	</div>
	<a class="btn btn-secondary" href="/categories">Retour aux catégories</a>
</div>

<section class="panel">
	<div class="detail-grid">
		<div>
			<p class="muted small">Description</p>
			<p>
				<?= ($categorie['description'] ?? '') !== ''
					? e((string) $categorie['description'])
					: '<span class="muted">Aucune description.</span>' ?>
			</p>
		</div>
		<div>
			<p class="muted small">Créée le</p>
			<p><?= e(formater_date((string) $categorie['date_creation'])) ?></p>
		</div>
		<div>
			<p class="muted small">Produits associés</p>
			<p><span class="badge badge-success"><?= (int) $totalProduits ?></span></p>
		</div>
	</div>

	<?php if ($role === 'gestionnaire'): ?>
		<div class="actions">
			<a class="btn btn-primary" href="/categories/<?= (int) $categorie['id'] ?>/modifier">Modifier</a>
			<form
				method="post"
				action="/categories/<?= (int) $categorie['id'] ?>/supprimer"
				class="inline-form"
				data-confirm="Supprimer définitivement la catégorie « <?= e($categorie['nom']) ?> » ?<?= (int) $totalProduits > 0 ? ' Les ' . (int) $totalProduits . ' produit(s) associé(s) deviendront sans catégorie.' : '' ?>"
			>
				<?= csrf_field() ?>
				<button type="submit" class="btn btn-danger">Supprimer définitivement</button>
			</form>
		</div>
	<?php endif; ?>
</section>

<section class="panel" aria-labelledby="titre-produits-categorie">
	<div class="page-heading">
		<div>
			<h2 id="titre-produits-categorie">Produits de cette catégorie</h2>
			<p class="muted">Les suppressions logiques ne sont pas affichées.</p>
		</div>
		<a class="btn btn-secondary" href="/produits?categorie=<?= (int) $categorie['id'] ?>">
			Voir dans la liste filtrée
		</a>
	</div>

	<?php if ($produits === []): ?>
		<div class="empty-state">
			<p>Aucun produit ou service n’est associé à cette catégorie.</p>
			<?php if ($role === 'gestionnaire'): ?>
				<a class="btn btn-primary" href="/produits/nouveau">Ajouter un produit ou service</a>
			<?php endif; ?>
		</div>
	<?php else: ?>
		<div class="table-wrapper">
			<table>
				<thead>
					<tr>
						<th scope="col">Nom</th>
						<th scope="col">Type</th>
						<th scope="col">Prix</th>
						<th scope="col">Stock</th>
						<th scope="col">Statut</th>
						<th scope="col">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($produits as $produit): ?>
						<tr>
							<td>
								<a href="/produits/<?= (int) $produit['id'] ?>">
									<strong><?= e($produit['nom']) ?></strong>
								</a>
							</td>
							<td>
								<span class="badge <?= $produit['type'] === 'produit' ? 'badge-success' : '' ?>">
									<?= e(libelle_type_produit((string) $produit['type'])) ?>
								</span>
							</td>
							<td><?= e(formater_ariary($produit['prix_unitaire'])) ?></td>
							<td>
								<?= $produit['type'] === 'service'
									? '—'
									: e((string) $produit['quantite_stock']) ?>
							</td>
							<td>
								<?php if ((int) $produit['est_actif'] === 1): ?>
									<span class="badge badge-success">Actif</span>
								<?php else: ?>
									<span class="badge badge-muted">Inactif</span>
								<?php endif; ?>
							</td>
							<td class="table-actions">
								<a class="btn btn-secondary btn-small" href="/produits/<?= (int) $produit['id'] ?>">Détail</a>
								<?php if ($role === 'gestionnaire'): ?>
									<a class="btn btn-secondary btn-small" href="/produits/<?= (int) $produit['id'] ?>/modifier">Modifier</a>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<?php if ((int) $totalProduits > count($produits)): ?>
			<p class="meta">
				<?= count($produits) ?> produit(s) affiché(s) sur <?= (int) $totalProduits ?>.
				<a href="/produits?categorie=<?= (int) $categorie['id'] ?>">Voir tous les produits de cette catégorie</a>.
			</p>
		<?php endif; ?>
	<?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
