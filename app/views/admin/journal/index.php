<?php
$titre = 'Journal des actions';
$pageWorkspace = true;
require __DIR__ . '/../../layouts/header.php';

$filtres = $filtres ?? [];
$actions = $actions ?? [];
$entites = $entites ?? [];
$utilisateurs = $utilisateurs ?? [];
$lienPage = static fn(int $numero): string => '/admin/journal?page=' . $numero
	. ($filtres !== [] ? '&' . http_build_query($filtres) : '');
?>

<div class="dashboard-shell">
	<?php
	$workspaceUser = utilisateur_connecte() ?? [];
	$sectionActive = 'admin-journal';
	require __DIR__ . '/../../layouts/workspace-sidebar.php';
	?>

	<div class="dashboard-workspace">
		<header class="dashboard-topbar">
			<div>
				<h1>Journal des actions</h1>
				<p>Administration · Traçabilité des opérations utilisées sur le système.</p>
			</div>
			<div class="dashboard-actions">
				<a class="btn btn-secondary btn-small" href="/clients/new"><span aria-hidden="true"><?= icone_svg('ajouter') ?></span> Ajouter un client</a>
				<a class="btn btn-primary btn-small" href="/commandes/new"><span aria-hidden="true"><?= icone_svg('ajouter') ?></span> Nouvelle commande</a>
			</div>
		</header>

		<div class="dashboard-content journal-content">
			<form method="get" action="/admin/journal" class="journal-filter-card" role="search">
				<div class="journal-filter-field">
					<label for="action">Action</label>
					<select id="action" name="action">
						<option value="">Toutes les actions</option>
						<?php foreach ($actions as $action): ?>
							<option value="<?= e($action) ?>" <?= (($filtres['action'] ?? '') === $action) ? 'selected' : '' ?>><?= e($action) ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="journal-filter-field">
					<label for="entite">Entité</label>
					<select id="entite" name="entite">
						<option value="">Toutes les entités</option>
						<?php foreach ($entites as $entite): ?>
							<option value="<?= e($entite) ?>" <?= (($filtres['entite'] ?? '') === $entite) ? 'selected' : '' ?>><?= e($entite) ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="journal-filter-field">
					<label for="debut">Du</label>
					<input type="date" id="debut" name="debut" value="<?= e((string) ($filtres['debut'] ?? '')) ?>">
				</div>

				<div class="journal-filter-field">
					<label for="fin">Au</label>
					<input type="date" id="fin" name="fin" value="<?= e((string) ($filtres['fin'] ?? '')) ?>">
				</div>

				<div class="journal-filter-actions">
					<button type="submit" class="btn btn-primary btn-small"><span aria-hidden="true">≡</span> Appliquer les filtres</button>
					<a class="btn btn-secondary btn-small" href="/admin/journal">Réinitialiser</a>
				</div>
			</form>

			<section class="journal-table-card" aria-label="Journal des actions">
				<?php if ($journaux === []): ?>
					<div class="empty-state">
						<p>Aucune action ne correspond à vos critères de filtrage.</p>
					</div>
				<?php else: ?>
					<div class="table-wrapper journal-table-wrapper">
						<table class="journal-table">
							<thead>
								<tr>
									<th scope="col">Date</th>
									<th scope="col">Utilisateur</th>
									<th scope="col">Action</th>
									<th scope="col">Entité</th>
									<th scope="col">Référence</th>
									<th scope="col">Détails</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($journaux as $journal): ?>
									<?php
									$actionJournal = (string) $journal['action'];
									$classeAction = in_array($actionJournal, ['creation', 'inscription'], true)
										? 'is-success'
										: (in_array($actionJournal, ['suppression', 'desactivation', 'mise_en_corbeille'], true) ? 'is-danger' : 'is-neutral');
									?>
									<tr>
										<td class="journal-date"><?= e(formater_date((string) $journal['date_creation'])) ?></td>
										<td><?= e($journal['utilisateur_nom'] ?? 'Système') ?></td>
										<td><code class="journal-action <?= $classeAction ?>"><?= e($actionJournal) ?></code></td>
										<td><?= e($journal['entite']) ?></td>
										<td><?= $journal['entite_id'] !== null ? '#' . (int) $journal['entite_id'] : '—' ?></td>
										<td class="journal-details"><?= e($journal['details'] ?? '') ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>

				<?php if ($pages > 1): ?>
					<?php
					$pagesAffichees = [];
					for ($numero = max(1, $page - 2); $numero <= min($pages, $page + 2); $numero++) {
						$pagesAffichees[] = $numero;
					}
					?>
					<footer class="journal-pagination-footer">
						<p>Page <?= (int) $page ?> sur <?= (int) $pages ?> · <?= (int) $total ?> actions</p>
						<nav class="pagination journal-pagination" aria-label="Pagination du journal">
							<?php if ($page > 1): ?>
								<a class="journal-page-edge" href="<?= e($lienPage(1)) ?>" rel="start">Début</a>
							<?php else: ?>
								<span class="journal-page-edge pagination-disabled">Début</span>
							<?php endif; ?>

							<?php if (!in_array(1, $pagesAffichees, true)): ?>

								<?php if ($page === 1): ?>
									<span class="pagination-current" aria-current="page">1</span>
								<?php else: ?>
									<a href="<?= e($lienPage(1)) ?>">1</a>
								<?php endif; ?>
								<?php if ($page > 4): ?><span class="pagination-ellipsis">…</span><?php endif; ?>
							<?php endif; ?>

							<?php foreach ($pagesAffichees as $numero): ?>
								<?php if ($numero === $page): ?>
									<span class="pagination-current" aria-current="page"><?= $numero ?></span>
								<?php else: ?>
									<a href="<?= e($lienPage($numero)) ?>"><?= $numero ?></a>
								<?php endif; ?>
							<?php endforeach; ?>

							<?php if (!in_array($pages, $pagesAffichees, true)): ?>
								<?php if ($page < $pages - 3): ?><span class="pagination-ellipsis">…</span><?php endif; ?>
								<?php if ($page === $pages): ?>
									<span class="pagination-current" aria-current="page"><?= $pages ?></span>
								<?php else: ?>
									<a href="<?= e($lienPage($pages)) ?>"><?= $pages ?></a>
								<?php endif; ?>
							<?php endif; ?>

							<?php if ($page < $pages): ?>
								<a class="journal-page-edge" href="<?= e($lienPage($pages)) ?>" rel="end">Fin</a>
							<?php else: ?>
								<span class="journal-page-edge pagination-disabled">Fin</span>
							<?php endif; ?>
						</nav>
					</footer>
				<?php endif; ?>
			</section>
		</div>
	</div>
</div>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>
