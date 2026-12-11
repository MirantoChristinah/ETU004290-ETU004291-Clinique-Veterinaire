<?php
$titre = 'Produits & Services';
$pageWorkspace = true;
require __DIR__ . '/../layouts/header.php';
$workspaceUser = $utilisateur ?? [];
$sectionActive = 'products';

$parametresBase = [
	'q' => $filtres['recherche'],
	'categorie' => $filtres['categorie_id'] === null ? '' : (string) $filtres['categorie_id'],
	'type' => $filtres['type'],
	'stock' => $filtres['stock'] ?? '',
	'tri' => $tri,
	'ordre' => $ordre,
];

$lienTri = function (string $colonne) use ($parametresBase, $tri, $ordre): string {
	$parametres = $parametresBase;
	$parametres['tri'] = $colonne;
	$parametres['ordre'] = ($tri === $colonne && $ordre === 'asc') ? 'desc' : 'asc';

	return '/produits?' . http_build_query($parametres);
};

$lienPage = function (int $numero) use ($parametresBase): string {
	$parametres = $parametresBase;
	$parametres['page'] = $numero;

	return '/produits?' . http_build_query($parametres);
};

$lienCategorie = function (?int $categorieId) use ($filtres, $tri, $ordre): string {
	$parametres = [
		'q' => $filtres['recherche'],
		'type' => $filtres['type'],
		'stock' => $filtres['stock'] ?? '',
		'tri' => $tri,
		'ordre' => $ordre,
	];

	if ($categorieId !== null) {
		$parametres['categorie'] = $categorieId;
	}

	return '/produits?' . http_build_query($parametres);
};

$aDesFiltres = $filtres['recherche'] !== ''
	|| $filtres['categorie_id'] !== null
	|| $filtres['type'] !== ''
	|| ($filtres['stock'] ?? '') !== '';

$debut = $total > 0 ? (($page - 1) * $parPage) + 1 : 0;
$fin = min($total, $page * $parPage);

$indicateurTri = function (string $colonne) use ($tri, $ordre): string {
	if ($tri !== $colonne) {
		return '';
	}

	return $ordre === 'asc' ? '↑' : '↓';
};
?>

<div class="dashboard-shell">
	<?php require __DIR__ . '/../layouts/workspace-sidebar.php'; ?>

	<div class="dashboard-workspace">
		<header class="dashboard-topbar">
			<div>
				<h1>Produits &amp; Services</h1>
				<p>Catalogue des produits vétérinaires, vaccins, médicaments et soins.</p>
			</div>
			<?php if ($role === 'gestionnaire'): ?>
				<div class="dashboard-actions">
					<a class="btn btn-secondary btn-small" href="/categories">Gérer les catégories</a>
					<a class="btn btn-primary btn-small" href="/produits/nouveau"><span aria-hidden="true"><?= icone_svg('ajouter') ?></span> Nouveau produit / service</a>
				</div>
			<?php endif; ?>
		</header>

		<div class="dashboard-content catalogue-content">
			<nav class="product-category-tabs" aria-label="Filtrer par catégorie">
				<a class="product-category-tab<?= $filtres['categorie_id'] === null ? ' is-active' : '' ?>" href="<?= e($lienCategorie(null)) ?>"<?= $filtres['categorie_id'] === null ? ' aria-current="page"' : '' ?>>Toutes les catégories</a>
				<a class="product-category-tab<?= $filtres['categorie_id'] === 0 ? ' is-active' : '' ?>" href="<?= e($lienCategorie(0)) ?>"<?= $filtres['categorie_id'] === 0 ? ' aria-current="page"' : '' ?>>Sans catégorie</a>
				<?php foreach ($categories as $categorie): ?>
					<a class="product-category-tab<?= $filtres['categorie_id'] === (int) $categorie['id'] ? ' is-active' : '' ?>" href="<?= e($lienCategorie((int) $categorie['id'])) ?>"<?= $filtres['categorie_id'] === (int) $categorie['id'] ? ' aria-current="page"' : '' ?>>
						<?= e($categorie['nom']) ?> <span><?= (int) $categorie['nb_produits'] ?></span>
					</a>
				<?php endforeach; ?>
			</nav>

			<section class="product-catalogue" aria-label="Catalogue des produits et services">
				<form method="get" action="/produits" class="product-filter-bar" role="search">
					<label class="product-search">
						<span class="visually-hidden">Rechercher un produit ou service</span>
						<span aria-hidden="true"><?= icone_svg('recherche') ?></span>
						<input type="search" name="q" value="<?= e($filtres['recherche']) ?>" placeholder="Rechercher un produit ou soin…">
					</label>
					<input type="hidden" name="categorie" value="<?= $filtres['categorie_id'] === null ? '' : (int) $filtres['categorie_id'] ?>">
					<input type="hidden" name="stock" value="<?= e($filtres['stock'] ?? '') ?>">
					<div class="product-filter-controls">
						<label>
							<span class="visually-hidden">Type</span>
							<select name="type" aria-label="Filtrer par type">
								<option value="">Type : tous</option>
								<option value="produit" <?= $filtres['type'] === 'produit' ? 'selected' : '' ?>>Produits</option>
								<option value="service" <?= $filtres['type'] === 'service' ? 'selected' : '' ?>>Services</option>
							</select>
						</label>
						<label>
							<span class="visually-hidden">Trier par</span>
							<select name="tri" aria-label="Trier par">
								<option value="nom" <?= $tri === 'nom' ? 'selected' : '' ?>>Tri : Nom</option>
								<option value="categorie" <?= $tri === 'categorie' ? 'selected' : '' ?>>Catégorie</option>
								<option value="type" <?= $tri === 'type' ? 'selected' : '' ?>>Type</option>
								<option value="prix" <?= $tri === 'prix' ? 'selected' : '' ?>>Prix</option>
								<option value="stock" <?= $tri === 'stock' ? 'selected' : '' ?>>Stock</option>
								<option value="statut" <?= $tri === 'statut' ? 'selected' : '' ?>>Statut</option>
								<option value="date_creation" <?= $tri === 'date_creation' ? 'selected' : '' ?>>Date de création</option>
								<option value="date_modification" <?= $tri === 'date_modification' ? 'selected' : '' ?>>Dernière modification</option>
							</select>
						</label>
						<label>
							<span class="visually-hidden">Ordre de tri</span>
							<select name="ordre" aria-label="Ordre de tri">
								<option value="asc" <?= $ordre === 'asc' ? 'selected' : '' ?>>A à Z / croissant</option>
								<option value="desc" <?= $ordre === 'desc' ? 'selected' : '' ?>>Z à A / décroissant</option>
							</select>
						</label>
						<button type="submit" class="product-filter-submit">Appliquer</button>
						<a class="product-filter-reset" href="/produits">Réinitialiser</a>
					</div>
				</form>

	<?php if (($filtres['stock'] ?? '') === 'bas'): ?>
		<p class="notice notice-warning" role="status">
			<span aria-hidden="true"><?= icone_svg('alerte') ?></span>
			<strong>Alerte stock bas :</strong> affichage des produits dont le stock est à 5 unités ou moins.
			<a href="/produits">Voir tout le catalogue</a>
		</p>
	<?php endif; ?>

	<p class="product-results">
		<span>
			<?php if ($total === 0): ?>
				Aucun résultat
			<?php else: ?>
				Affichage de <?= (int) $debut ?> à <?= (int) $fin ?> sur <?= (int) $total ?>
				<?= $total > 1 ? 'éléments' : 'élément' ?>
			<?php endif; ?>
		</span>
		<span>Page <?= (int) $page ?> sur <?= (int) $pages ?></span>
	</p>

	<?php if ($produits === []): ?>
		<div class="empty-state">
			<?php if ($aDesFiltres): ?>
				<p>Aucun produit ou service ne correspond à votre recherche.</p>
				<a class="btn btn-secondary" href="/produits">Effacer les filtres</a>
			<?php else: ?>
				<p>Aucun produit ou service n’est enregistré pour le moment.</p>
				<?php if ($role === 'gestionnaire'): ?>
					<a class="btn btn-primary" href="/produits/nouveau">Créer le premier produit ou service</a>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	<?php else: ?>
		<div class="table-wrapper product-table-wrapper">
			<table class="product-table">
				<thead>
					<tr>
						<th scope="col" aria-sort="<?= $tri === 'nom' ? ($ordre === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
							<a class="sort-link" href="<?= e($lienTri('nom')) ?>">
								Nom <span aria-hidden="true"><?= $indicateurTri('nom') ?></span>
							</a>
						</th>
						<th scope="col" aria-sort="<?= $tri === 'categorie' ? ($ordre === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
							<a class="sort-link" href="<?= e($lienTri('categorie')) ?>">
								Catégorie <span aria-hidden="true"><?= $indicateurTri('categorie') ?></span>
							</a>
						</th>
						<th scope="col" aria-sort="<?= $tri === 'type' ? ($ordre === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
							<a class="sort-link" href="<?= e($lienTri('type')) ?>">
								Type <span aria-hidden="true"><?= $indicateurTri('type') ?></span>
							</a>
						</th>
						<th scope="col" aria-sort="<?= $tri === 'prix' ? ($ordre === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
							<a class="sort-link" href="<?= e($lienTri('prix')) ?>">
								Prix unitaire <span aria-hidden="true"><?= $indicateurTri('prix') ?></span>
							</a>
						</th>
						<th scope="col" aria-sort="<?= $tri === 'stock' ? ($ordre === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
							<a class="sort-link" href="<?= e($lienTri('stock')) ?>">
								Stock <span aria-hidden="true"><?= $indicateurTri('stock') ?></span>
							</a>
						</th>
						<th scope="col">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($produits as $produit): ?>
						<tr>
							<td>
								<a class="product-name" href="/produits/<?= (int) $produit['id'] ?>"><strong><?= e($produit['nom']) ?></strong></a>
								<p class="product-description">
									<?= e($produit['description'] ?: 'Aucune description') ?>
									<span class="product-state <?= (int) $produit['est_actif'] === 1 ? 'is-active' : 'is-inactive' ?>">
										<?= (int) $produit['est_actif'] === 1 ? 'Actif' : 'Inactif' ?>
									</span>
								</p>
							</td>
							<td>
								<?php if ($produit['categorie_id'] !== null): ?>
									<a href="/categories/<?= (int) $produit['categorie_id'] ?>">
										<?= e((string) $produit['categorie_nom']) ?>
									</a>
								<?php else: ?>
									<span class="muted">Sans catégorie</span>
								<?php endif; ?>
							</td>
							<td><span class="product-type <?= $produit['type'] === 'service' ? 'is-service' : '' ?>"><?= e(libelle_type_produit((string) $produit['type'])) ?></span></td>
							<td class="product-price"><?= e(formater_ariary($produit['prix_unitaire'])) ?></td>
							<td>
								<?php if ($produit['type'] === 'service'): ?>
									<span class="product-stock product-stock-service">Sans stock</span>
								<?php else: ?>
									<span class="product-stock <?= (int) $produit['quantite_stock'] === 0 ? 'is-empty' : '' ?>"><?= (int) $produit['quantite_stock'] === 0 ? 'Rupture' : (int) $produit['quantite_stock'] . ' en stock' ?></span>
								<?php endif; ?>
							</td>
							<td class="table-actions">
								<a class="product-action" href="/produits/<?= (int) $produit['id'] ?>" aria-label="Voir <?= e($produit['nom']) ?>" title="Voir le détail"><span aria-hidden="true"><?= icone_svg('afficher') ?></span></a>
								<?php if ($role === 'gestionnaire'): ?>
									<a class="product-action" href="/produits/<?= (int) $produit['id'] ?>/modifier" aria-label="Modifier <?= e($produit['nom']) ?>" title="Modifier"><span aria-hidden="true"><?= icone_svg('modifier') ?></span></a>
									<form
										method="post"
										action="/produits/<?= (int) $produit['id'] ?>/supprimer"
										class="inline-form"
										data-confirm="Placer « <?= e($produit['nom']) ?> » dans la corbeille ?"
									>
										<?= csrf_field() ?>
										<button type="submit" class="product-action is-danger" aria-label="Supprimer <?= e($produit['nom']) ?>" title="Supprimer"><span aria-hidden="true"><?= icone_svg('supprimer') ?></span></button>
									</form>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<?php if ($pages > 1): ?>
			<nav class="pagination" aria-label="Pagination des produits">
				<?php if ($page > 1): ?>
					<a href="<?= e($lienPage($page - 1)) ?>" rel="prev">Précédent</a>
				<?php else: ?>
					<span class="pagination-disabled">Précédent</span>
				<?php endif; ?>

				<?php
				$debutPages = max(1, $page - 2);
				$finPages = min($pages, $page + 2);
				?>

				<?php if ($debutPages > 1): ?>
					<a href="<?= e($lienPage(1)) ?>">1</a>
					<?php if ($debutPages > 2): ?>
						<span class="pagination-ellipsis">…</span>
					<?php endif; ?>
				<?php endif; ?>

				<?php for ($numero = $debutPages; $numero <= $finPages; $numero++): ?>
					<?php if ($numero === $page): ?>
						<span class="pagination-current" aria-current="page"><?= $numero ?></span>
					<?php else: ?>
						<a href="<?= e($lienPage($numero)) ?>"><?= $numero ?></a>
					<?php endif; ?>
				<?php endfor; ?>

				<?php if ($finPages < $pages): ?>
					<?php if ($finPages < $pages - 1): ?>
						<span class="pagination-ellipsis">…</span>
					<?php endif; ?>
					<a href="<?= e($lienPage($pages)) ?>"><?= $pages ?></a>
				<?php endif; ?>

				<?php if ($page < $pages): ?>
					<a href="<?= e($lienPage($page + 1)) ?>" rel="next">Suivant</a>
				<?php else: ?>
					<span class="pagination-disabled">Suivant</span>
				<?php endif; ?>
			</nav>
		<?php endif; ?>
	<?php endif; ?>
			</section>
		</div>
	</div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
