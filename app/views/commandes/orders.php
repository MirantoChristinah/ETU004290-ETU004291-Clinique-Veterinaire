<?php
$statuts = \app\models\CommandeModel::STATUTS;
$lienTri = function (string $colonne) use ($filters): string {
	$direction = $filters['sort'] === $colonne && $filters['direction'] === 'asc' ? 'desc' : 'asc';
	return '/commandes?' . http_build_query([
		'q' => $filters['q'],
		'status' => $filters['status'],
		'date_debut' => $filters['date_debut'],
		'date_fin' => $filters['date_fin'],
		'retard' => !empty($filters['retard']) ? '1' : '',
		'sort' => $colonne,
		'direction' => $direction,
	]);
};
$indicateurTri = function (string $colonne) use ($filters): string {
	if ($filters['sort'] !== $colonne) {
		return '';
	}
	return $filters['direction'] === 'asc' ? '↑' : '↓';
};
?>
<form class="filters" method="get" action="/commandes">
	<div class="form-grid filter-grid">
		<div>
			<label for="order-search">Rechercher client ou numéro</label>
			<input id="order-search" name="q" type="search" value="<?= $e($filters['q']) ?>">
		</div>
		<div>
			<label for="status">Statut</label>
			<select id="status" name="status">
				<option value="">Tous</option>
				<?php foreach ($statuts as $value => $label): ?>
					<option value="<?= $e($value) ?>" <?= $filters['status'] === $value ? 'selected' : '' ?>><?= $e($label) ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div>
			<label for="date_debut">Du</label>
			<input id="date_debut" name="date_debut" type="date" value="<?= $e($filters['date_debut']) ?>">
		</div>
		<div>
			<label for="date_fin">Au</label>
			<input id="date_fin" name="date_fin" type="date" value="<?= $e($filters['date_fin']) ?>">
		</div>
		<div>
			<label for="retard">Alerte</label>
			<select id="retard" name="retard">
				<option value="">Toutes les commandes</option>
				<option value="1" <?= !empty($filters['retard']) ? 'selected' : '' ?>>En retard (7 jours ou plus)</option>
			</select>
		</div>
		<div>
			<button class="button" type="submit">Filtrer</button>
			<a class="button button-secondary" href="/commandes">Effacer</a>
		</div>
	</div>
</form>
<?php if (!empty($filters['retard'])): ?>
	<p class="notice notice-warning" role="status">
		<span aria-hidden="true"><?= icone_svg('alerte') ?></span>
		<strong>Commandes en retard :</strong> commandes brouillon ou validées depuis 7 jours ou plus.
		<a href="/commandes">Voir toutes les commandes</a>
	</p>
<?php endif; ?>
<?php if (!$result['items']): ?>
	<div class="empty-state panel">
		<p>Aucune commande ne correspond aux filtres.</p>
		<p><a href="/commandes">Effacer les filtres</a><?php if ($canEditBusiness): ?> ou <a href="/commandes/new">créer une commande</a><?php endif; ?>.</p>
	</div>
<?php else: ?>
<div class="table-wrap panel"><table><thead><tr>
	<th><a href="<?= $e($lienTri('date_commande')) ?>">Date <?= $indicateurTri('date_commande') ?></a></th>
	<th><a href="<?= $e($lienTri('client')) ?>">Client <?= $indicateurTri('client') ?></a></th>
	<th><a href="<?= $e($lienTri('animal')) ?>">Animal <?= $indicateurTri('animal') ?></a></th>
	<th><a href="<?= $e($lienTri('statut')) ?>">Statut <?= $indicateurTri('statut') ?></a></th>
	<th><a href="<?= $e($lienTri('montant_total')) ?>">Total <?= $indicateurTri('montant_total') ?></a></th>
	<th>Détail</th>
</tr></thead><tbody><?php foreach ($result['items'] as $order): ?><tr>
	<td><?= $e($order['date_commande']) ?></td><td><?= $e($order['client_prenom'] . ' ' . $order['client_nom']) ?></td>
	<td><?= $e($order['animal_nom'] ?: '—') ?></td><td><span class="dashboard-status <?= e(classe_statut_commande((string) $order['statut'])) ?>"><?= e(libelle_statut_commande((string) $order['statut'])) ?></span></td>
	<td><?= $e(number_format((int) $order['montant_total'], 0, ',', ' ')) ?></td><td><a href="/commandes/<?= $e($order['id']) ?>">CMD-<?= $e($order['id']) ?></a></td>
</tr><?php endforeach; ?></tbody></table></div>
<?php endif; ?>
<?php require __DIR__ . '/../pagination/pagination.php'; ?>
