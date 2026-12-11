<?php
$titre = 'Journal des actions';
require __DIR__ . '/../../layouts/header.php';

$filtres = $filtres ?? [];
$actions = $actions ?? [];
$entites = $entites ?? [];
$utilisateurs = $utilisateurs ?? [];
$lienPage = static fn(int $numero): string => '/admin/journal?page=' . $numero
	. ($filtres !== [] ? '&' . http_build_query($filtres) : '');
?>

<div class="page-heading">
	<div>
		<p class="eyebrow">Administration</p>
		<h1>Journal des actions</h1>
		<p class="muted">Total enregistré : <?= (int) $total ?> actions.</p>
	</div>
</div>

<form method="get" action="/admin/journal" class="filters" role="search">
	<div class="field">
		<label for="action">Action</label>
		<select id="action" name="action">
			<option value="">Toutes les actions</option>
			<?php foreach ($actions as $action): ?>
				<option value="<?= e($action) ?>" <?= (($filtres['action'] ?? '') === $action) ? 'selected' : '' ?>><?= e($action) ?></option>
			<?php endforeach; ?>
		</select>
	</div>

	<div class="field">
		<label for="utilisateur_id">Utilisateur</label>
		<select id="utilisateur_id" name="utilisateur_id">
			<option value="">Tous les utilisateurs</option>
			<?php foreach ($utilisateurs as $utilisateur): ?>
				<option value="<?= (int) $utilisateur['id'] ?>" <?= ((string) ($filtres['utilisateur_id'] ?? '') === (string) $utilisateur['id']) ? 'selected' : '' ?>><?= e($utilisateur['nom_complet']) ?></option>
			<?php endforeach; ?>
		</select>
	</div>

	<div class="field">
		<label for="entite">Entité</label>
		<select id="entite" name="entite">
			<option value="">Toutes les entités</option>
			<?php foreach ($entites as $entite): ?>
				<option value="<?= e($entite) ?>" <?= (($filtres['entite'] ?? '') === $entite) ? 'selected' : '' ?>><?= e($entite) ?></option>
			<?php endforeach; ?>
		</select>
	</div>

	<div class="field">
		<label for="debut">Du</label>
		<input type="date" id="debut" name="debut" value="<?= e((string) ($filtres['debut'] ?? '')) ?>">
	</div>

	<div class="field">
		<label for="fin">Au</label>
		<input type="date" id="fin" name="fin" value="<?= e((string) ($filtres['fin'] ?? '')) ?>">
	</div>

	<div class="field">
		<button type="submit" class="btn btn-primary">Appliquer les filtres</button>
		<a class="btn btn-secondary" href="/admin/journal">Réinitialiser</a>
	</div>
</form>

<?php if ($journaux === []): ?>
	<div class="empty-state">
		<p>Aucune action ne correspond à vos critères de filtrage.</p>
	</div>
<?php else: ?>
	<section class="panel">
		<div class="table-wrapper">
			<table>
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
						<tr>
							<td class="nowrap"><?= e(formater_date((string) $journal['date_creation'])) ?></td>
							<td><?= e($journal['utilisateur_nom'] ?? 'Système') ?></td>
							<td><code><?= e($journal['action']) ?></code></td>
							<td><?= e($journal['entite']) ?></td>
							<td><?= $journal['entite_id'] !== null ? (int) $journal['entite_id'] : '—' ?></td>
							<td><?= e($journal['details'] ?? '') ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</section>
<?php endif; ?>

<?php if ($pages > 1): ?>
	<nav class="pagination" aria-label="Pagination du journal">
		<?php if ($page > 1): ?>
			<a href="<?= e($lienPage(1)) ?>" rel="prev">Début</a>
		<?php else: ?>
			<span>Début</span>
		<?php endif; ?>

		<?php
		$debutPages = max(1, $page - 2);
		$finPages = min($pages, $page + 2);
		?>

		<?php if ($debutPages > 1): ?>
			<a href="<?= e($lienPage(1)) ?>">1</a>
			<?php if ($debutPages > 2): ?><span class="pagination-ellipsis">…</span><?php endif; ?>
		<?php endif; ?>

		<?php for ($numero = $debutPages; $numero <= $finPages; $numero++): ?>
			<?php if ($numero === $page): ?>
				<span class="pagination-current" aria-current="page"><?= $numero ?></span>
			<?php else: ?>
				<a href="<?= e($lienPage($numero)) ?>"><?= $numero ?></a>
			<?php endif; ?>
		<?php endfor; ?>

		<?php if ($finPages < $pages): ?>
			<?php if ($finPages < $pages - 1): ?><span class="pagination-ellipsis">…</span><?php endif; ?>
			<a href="<?= e($lienPage($pages)) ?>"><?= $pages ?></a>
		<?php endif; ?>

		<?php if ($page < $pages): ?>
			<a href="<?= e($lienPage($page + 1)) ?>" rel="next">Fin</a>
		<?php else: ?>
			<span>Fin</span>
		<?php endif; ?>
	</nav>
<?php endif; ?>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>
