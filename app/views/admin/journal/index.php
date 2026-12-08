<?php
$titre = 'Journal des actions';
require __DIR__ . '/../../layouts/header.php';
?>

<div class="page-heading">
	<div>
		<p class="eyebrow">Administration</p>
		<h1>Journal des actions</h1>
		<p class="muted">
			Total enregistré : <?= (int) $total ?> actions.
		</p>
	</div>
</div>

<!-- Formulaire de filtres -->
<form method="get" action="/admin/journal" class="filters" role="filter">
	<div class="field">
		<label for="action">Action</label>
		<select id="action" name="action">
			<option value="">Toutes les actions</option>
			<option value="connexion" <?= (($filtres['action'] ?? '') === 'connexion' ? 'selected' : '' ) ?>>Connexion</option>
			<option value="déconnexion" <?= (($filtres['action'] ?? '') === 'déconnexion' ? 'selected' : '' ) ?>>Déconnexion</option>
			<option value="inscription" <?= (($filtres['action'] ?? '') === 'inscription' ? 'selected' : '' ) ?>>Inscription</option>
			<option value="oubli mot de passe" <?= (($filtres['action'] ?? '') === 'oubli mot de passe' ? 'selected' : '' ) ?>>Mot de passe oublié</option>
			<option value="modification profil" <?= (($filtres['action'] ?? '') === 'modification profil' ? 'selected' : '' ) ?>>Modification profil</option>
			<option value="changement mot de passe" <?= (($filtres['action'] ?? '') === 'changement mot de passe' ? 'selected' : '' ) ?>>Changement mot de passe</option>
			<option value="création catégorie" <?= (($filtres['action'] ?? '') === 'création catégorie' ? 'selected' : '' ) ?>>Création catégorie</option>
			<option value="modification catégorie" <?= (($filtres['action'] ?? '') === 'modification catégorie' ? 'selected' : '' ) ?>>Modification catégorie</option>
			<option value="suppression catégorie" <?= (($filtres['action'] ?? '') === 'suppression catégorie' ? 'selected' : '' ) ?>>Suppression catégorie</option>
			<option value="création produit" <?= (($filtres['action'] ?? '') === 'création produit' ? 'selected' : '' ) ?>>Création produit</option>
			<option value="modification produit" <?= (($filtres['action'] ?? '') === 'modification produit' ? 'selected' : '' ) ?>>Modification produit</option>
			<option value="suppression produit" <?= (($filtres['action'] ?? '') === 'suppression produit' ? 'selected' : '' ) ?>>Suppression produit</option>
		</select>
	</div>

	<div class="field">
		<label for="entité">Entité</label>
		<select id="entité" name="entite">
			<option value="">Toutes les entités</option>
			<option value="utilisateurs" (($filtres['entite'] ?? '') === 'utilisateurs' ? 'selected' : '' ) ?>>Utilisateurs</option>
			<option value="catégories" (($filtres['entite'] ?? '') === 'catégories' ? 'selected' : '' ) ?>>Catégories</option>
			<option value="produits" (($filtres['entite'] ?? '') === 'produits' ? 'selected' : '' ) ?>>Produits</option>
		</select>
	</div>

	<div class="field">
		<label for="début">Du</label>
		<input type="date" id="début" name="début" value="<?= e($_GET['debut'] ?? '') ?>">
	</div>

	<div class="field">
		<label for="fin">Au</label>
		<input type="date" id="fin" name="fin" value="<?= e($_GET['fin'] ?? '') ?>">
	</div>

	<div class="field">
		<button type="submit" class="btn btn-primary">Appliquer les filtres</button>
		<a class="btn btn-secondary" href="/admin/journal">Réinitialiser</a>
	</button>
	</form>
</div>

<!-- Tableau des journals -->
<?php if ($journaux === []): ?>
	<div class="empty-state">
		<p>Aucune action ne correspond à vos critères de filtrage.</p>
	</div>
<?php else: ?>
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
<?php endif; ?>

<!-- Pagination -->
<?php if ($pages > 1): ?>
	<nav class="pagination" aria-label="Pagination du journal">
		<?php if ($page > 1): ?>
			<a href="/admin/journal?page=1<?= http_build_query($filtres) ?>" rel="prev">Début</a>
		<?php else: ?>
			<span>Début</span>
		<?php endif; ?>

		<?php
		$debutPages = max(1, $page - 2);
		$finPages = min($pages, $page + 2);
		?>

		<?php if ($debutPages > 1): ?>
			<a href="/admin/journal?page=1<?= http_build_query($filtres) ?>">1</a>
			<?php if ($debutPages > 2): ?>
				<span class="pagination-ellipsis">…</span>
			<?php endif; ?>
		<?php endif; ?>

		<?php for ($numero = $debutPages; $numero <= $finPages; $numero++): ?>
			<?php if ($numero === $page): ?>
				<span class="pagination-current" aria-current="page"><?= $numero ?></span>
			<?php else: ?>
				<a href="/admin/journal?page=<?= $numero ?><?= http_build_query($filtres) ?>"><?= $numero ?></a>
			<?php endif; ?>
		<?php endfor; ?>

		<?php if ($finPages < $pages): ?>
			<?php if ($finPages < $pages - 1): ?>
				<span class="pagination-ellipsis">…</span>
			<?php endif; ?>
			<a href="/admin/journal?page=<?= $pages ?><?= http_build_query($filtres) ?>"><?= $pages ?></a>
		<?php endif; ?>

		<?php if ($page < $pages): ?>
			<a href="/admin/journal?page=<?= $page + 1 ?><?= http_build_query($filtres) ?>" rel="next">Fin</a>
		<?php else: ?>
			<span>Fin</span>
		<?php endif; ?>
	</nav>
	<?php endif; ?>
</section>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>