<?php
$titre = 'Catégories';
require __DIR__ . '/../layouts/header.php';
?>

<div class="page-heading">
	<div>
		<p class="eyebrow">Catalogue</p>
		<h1>Catégories</h1>
		<p class="muted">
			Organisez les produits et services du catalogue. Une catégorie est
			supprimée définitivement ; les produits associés deviennent alors sans
			catégorie.
		</p>
	</div>
	<?php if ($role === 'gestionnaire'): ?>
		<a class="btn btn-primary" href="/categories/nouvelle">Nouvelle catégorie</a>
	<?php endif; ?>
</div>

<?php if ($categories === []): ?>
	<div class="empty-state">
		<p>Aucune catégorie n’est enregistrée pour le moment.</p>
		<?php if ($role === 'gestionnaire'): ?>
			<a class="btn btn-primary" href="/categories/nouvelle">Créer la première catégorie</a>
		<?php endif; ?>
	</div>
<?php else: ?>
	<div class="table-wrapper">
		<table>
			<thead>
				<tr>
					<th scope="col">Nom</th>
					<th scope="col">Description</th>
					<th scope="col">Produits</th>
					<th scope="col">Créée le</th>
					<th scope="col">Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($categories as $categorie): ?>
					<tr>
						<td>
							<a href="/categories/<?= (int) $categorie['id'] ?>">
								<strong><?= e($categorie['nom']) ?></strong>
							</a>
						</td>
						<td>
							<?php if (($categorie['description'] ?? '') !== null && $categorie['description'] !== ''): ?>
								<?= e((string) $categorie['description']) ?>
							<?php else: ?>
								<span class="muted">Aucune description</span>
							<?php endif; ?>
						</td>
						<td>
							<span class="badge <?= (int) $categorie['nb_produits'] > 0 ? 'badge-success' : 'badge-muted' ?>">
								<?= (int) $categorie['nb_produits'] ?>
							</span>
						</td>
						<td><?= e(formater_date((string) $categorie['date_creation'])) ?></td>
						<td class="table-actions">
							<a class="btn btn-secondary btn-small" href="/categories/<?= (int) $categorie['id'] ?>">
								Détail
							</a>
							<?php if ($role === 'gestionnaire'): ?>
								<a class="btn btn-secondary btn-small" href="/categories/<?= (int) $categorie['id'] ?>/modifier">
									Modifier
								</a>
								<form
									method="post"
									action="/categories/<?= (int) $categorie['id'] ?>/supprimer"
									class="inline-form"
									data-confirm="Supprimer définitivement la catégorie « <?= e($categorie['nom']) ?> » ?<?= (int) $categorie['nb_produits'] > 0 ? ' Les ' . (int) $categorie['nb_produits'] . ' produit(s) associé(s) deviendront sans catégorie.' : '' ?>"
								>
									<?= csrf_field() ?>
									<button type="submit" class="btn btn-danger btn-small">Supprimer</button>
								</form>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
