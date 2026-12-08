<?php
$titre = 'Produits et services';
require __DIR__ . '/../layouts/header.php';

$parametresBase = [
	'q' => $filtres['recherche'],
	'categorie' => $filtres['categorie_id'] === null ? '' : (string) $filtres['categorie_id'],
	'type' => $filtres['type'],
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

$aDesFiltres = $filtres['recherche'] !== ''
	|| $filtres['categorie_id'] !== null
	|| $filtres['type'] !== '';

$debut = $total > 0 ? (($page - 1) * $parPage) + 1 : 0;
$fin = min($total, $page * $parPage);

$indicateurTri = function (string $colonne) use ($tri, $ordre): string {
	if ($tri !== $colonne) {
		return '↕';
	}

	return $ordre === 'asc' ? '▲' : '▼';
};
?>

<div class="page-heading">
	<div>
		<p class="eyebrow">Catalogue</p>
		<h1>Produits et services</h1>
		<p class="muted">
			Recherchez, filtrez et gérez le catalogue. Les produits sont supprimés
			logiquement ; les services n’ont pas de stock.
		</p>
	</div>
	<a class="btn btn-primary" href="/produits/nouveau">Nouveau produit ou service</a>
</div>

<section class="panel">
	<form method="get" action="/produits" class="filters" role="search">
		<div class="field">
			<label for="q">Recherche</label>
			<input
				type="search"
				id="q"
				name="q"
				value="<?= e($filtres['recherche']) ?>"
				placeholder="Nom ou description"
			>
		</div>

		<div class="field">
			<label for="categorie">Catégorie</label>
			<select id="categorie" name="categorie">
				<option value="">Toutes les catégories</option>
				<option value="0" <?= $filtres['categorie_id'] === 0 ? 'selected' : '' ?>>
					Sans catégorie
				</option>
				<?php foreach ($categories as $categorie): ?>
					<option
						value="<?= (int) $categorie['id'] ?>"
						<?= $filtres['categorie_id'] === (int) $categorie['id'] ? 'selected' : '' ?>
					>
						<?= e($categorie['nom']) ?> (<?= (int) $categorie['nb_produits'] ?>)
					</option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="field">
			<label for="type">Type</label>
			<select id="type" name="type">
				<option value="">Tous les types</option>
				<option value="produit" <?= $filtres['type'] === 'produit' ? 'selected' : '' ?>>Produits</option>
				<option value="service" <?= $filtres['type'] === 'service' ? 'selected' : '' ?>>Services</option>
			</select>
		</div>

		<input type="hidden" name="tri" value="<?= e($tri) ?>">
		<input type="hidden" name="ordre" value="<?= e($ordre) ?>">

		<div class="filter-actions">
			<button type="submit" class="btn btn-primary">Filtrer</button>
			<a class="btn btn-secondary" href="/produits">Réinitialiser</a>
		</div>
	</form>

	<p class="table-summary">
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
				<a class="btn btn-primary" href="/produits/nouveau">Créer le premier produit ou service</a>
			<?php endif; ?>
		</div>
	<?php else: ?>
		<div class="table-wrapper">
			<table>
				<thead>
					<tr>
						<th scope="col" aria-sort="<?= $tri === 'nom' ? ($ordre === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
							<a class="sort-link" href="<?= e($lienTri('nom')) ?>">
								Nom <span aria-hidden="true"><?= $indicateurTri('nom') ?></span>
							</a>
						</th>
						<th scope="col" aria-sort="<?= $tri === 'type' ? ($ordre === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
							<a class="sort-link" href="<?= e($lienTri('type')) ?>">
								Type <span aria-hidden="true"><?= $indicateurTri('type') ?></span>
							</a>
						</th>
						<th scope="col" aria-sort="<?= $tri === 'categorie' ? ($ordre === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
							<a class="sort-link" href="<?= e($lienTri('categorie')) ?>">
								Catégorie <span aria-hidden="true"><?= $indicateurTri('categorie') ?></span>
							</a>
						</th>
						<th scope="col" aria-sort="<?= $tri === 'prix' ? ($ordre === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
							<a class="sort-link" href="<?= e($lienTri('prix')) ?>">
								Prix <span aria-hidden="true"><?= $indicateurTri('prix') ?></span>
							</a>
						</th>
						<th scope="col" aria-sort="<?= $tri === 'stock' ? ($ordre === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
							<a class="sort-link" href="<?= e($lienTri('stock')) ?>">
								Stock <span aria-hidden="true"><?= $indicateurTri('stock') ?></span>
							</a>
						</th>
						<th scope="col" aria-sort="<?= $tri === 'statut' ? ($ordre === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
							<a class="sort-link" href="<?= e($lienTri('statut')) ?>">
								Statut <span aria-hidden="true"><?= $indicateurTri('statut') ?></span>
							</a>
						</th>
						<th scope="col" aria-sort="<?= $tri === 'date_creation' ? ($ordre === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
							<a class="sort-link" href="<?= e($lienTri('date_creation')) ?>">
								Créé le <span aria-hidden="true"><?= $indicateurTri('date_creation') ?></span>
							</a>
						</th>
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
							<td>
								<?php if ($produit['categorie_id'] !== null): ?>
									<a href="/categories/<?= (int) $produit['categorie_id'] ?>">
										<?= e((string) $produit['categorie_nom']) ?>
									</a>
								<?php else: ?>
									<span class="muted">Sans catégorie</span>
								<?php endif; ?>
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
							<td><?= e(formater_date((string) $produit['date_creation'])) ?></td>
							<td class="table-actions">
								<a class="btn btn-secondary btn-small" href="/produits/<?= (int) $produit['id'] ?>">
									Détail
								</a>
								<a class="btn btn-secondary btn-small" href="/produits/<?= (int) $produit['id'] ?>/modifier">
									Modifier
								</a>
								<form
									method="post"
									action="/produits/<?= (int) $produit['id'] ?>/supprimer"
									class="inline-form"
									data-confirm="Placer « <?= e($produit['nom']) ?> » dans la corbeille ?"
								>
									<?= csrf_field() ?>
									<button type="submit" class="btn btn-danger btn-small">Supprimer</button>
								</form>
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

<?php require __DIR__ . '/../layouts/footer.php'; ?>
