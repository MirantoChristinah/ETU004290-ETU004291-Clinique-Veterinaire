<?php
$titre = 'Catégories';
$pageWorkspace = true;
require __DIR__ . '/../layouts/header.php';

$workspaceUser = utilisateur_connecte() ?? [];
$sectionActive = 'categories';
?>

<div class="dashboard-shell">
	<?php require __DIR__ . '/../layouts/workspace-sidebar.php'; ?>

	<div class="dashboard-workspace">
		<header class="dashboard-topbar">
			<div>
				<h1>Catégories</h1>
				<p>Organisez les produits et services du catalogue vétérinaire.</p>
			</div>
			<div class="dashboard-actions">
				<?php if ($role === 'gestionnaire' || $role === 'administrateur'): ?>
					<a class="btn btn-primary btn-small" href="/categories/nouvelle"><span aria-hidden="true"><?= icone_svg('ajouter') ?></span> Nouvelle catégorie</a>
				<?php endif; ?>
			</div>
		</header>

		<div class="dashboard-content categories-content">
			<?php if ($categories === []): ?>
				<div class="empty-state categories-empty">
					<p>Aucune catégorie n’est enregistrée pour le moment.</p>
					<?php if ($role === 'gestionnaire' || $role === 'administrateur'): ?>
						<a class="btn btn-primary btn-small" href="/categories/nouvelle">Créer la première catégorie</a>
					<?php endif; ?>
				</div>
			<?php else: ?>
				<section class="category-table-card" aria-label="Liste des catégories">
					<div class="table-wrapper category-table-wrapper">
						<table class="category-table">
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
											<a class="category-name" href="/categories/<?= (int) $categorie['id'] ?>"><?= e($categorie['nom']) ?></a>
										</td>
										<td class="category-description">
											<?= ($categorie['description'] ?? '') !== '' ? e((string) $categorie['description']) : '<span class="muted">Aucune description</span>' ?>
										</td>
										<td>
											<span class="category-product-count <?= (int) $categorie['nb_produits'] > 0 ? 'is-active' : '' ?>"><?= (int) $categorie['nb_produits'] ?></span>
										</td>
										<td class="category-date"><?= e(formater_date((string) $categorie['date_creation'])) ?></td>
										<td class="category-actions">
											<a class="category-action" href="/categories/<?= (int) $categorie['id'] ?>" aria-label="Voir <?= e($categorie['nom']) ?>" title="Détail"><span aria-hidden="true"><?= icone_svg('afficher') ?></span></a>
											<?php if ($role === 'gestionnaire' || $role === 'administrateur'): ?>
												<a class="category-action" href="/categories/<?= (int) $categorie['id'] ?>/modifier" aria-label="Modifier <?= e($categorie['nom']) ?>" title="Modifier"><span aria-hidden="true"><?= icone_svg('modifier') ?></span></a>
												<form method="post" action="/categories/<?= (int) $categorie['id'] ?>/supprimer" class="category-action-form" data-confirm="Supprimer définitivement la catégorie « <?= e($categorie['nom']) ?> » ?<?= (int) $categorie['nb_produits'] > 0 ? ' Les ' . (int) $categorie['nb_produits'] . ' produit(s) associé(s) deviendront sans catégorie.' : '' ?>">
													<?= csrf_field() ?>
													<button type="submit" class="category-action is-danger" aria-label="Supprimer <?= e($categorie['nom']) ?>" title="Supprimer"><span aria-hidden="true"><?= icone_svg('supprimer') ?></span></button>
												</form>
											<?php endif; ?>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</section>
			<?php endif; ?>
		</div>
	</div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
