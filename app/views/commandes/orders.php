<section class="page-heading"><div><p class="eyebrow">Ventes et actes</p><h1>Commandes</h1></div><a class="button" href="/commandes/new">Nouvelle commande</a></section>
<form class="filters" method="get" action="/commandes"><div class="form-grid filter-grid">
	<div><label for="order-search">Rechercher client ou numéro</label><input id="order-search" name="q" type="search" value="<?= $e($filters['q']) ?>"></div>
	<div><label for="status">Statut</label><select id="status" name="status"><option value="">Tous</option><?php foreach (['en_attente' => 'En attente', 'payee' => 'Payée', 'annulee' => 'Annulée'] as $value => $label): ?><option value="<?= $e($value) ?>" <?= $filters['status'] === $value ? 'selected' : '' ?>><?= $e($label) ?></option><?php endforeach; ?></select></div>
	<div><button class="button" type="submit">Filtrer</button> <a class="button button-secondary" href="/commandes">Effacer</a></div>
</div></form>
<?php if (!$result['items']): ?><p class="empty-state panel">Aucune commande ne correspond aux filtres.</p><?php else: ?>
<div class="table-wrap panel"><table><thead><tr>
	<th><a href="/commandes?<?= http_build_query(['q' => $filters['q'], 'status' => $filters['status'], 'sort' => 'date_commande', 'direction' => $filters['direction'] === 'asc' ? 'desc' : 'asc']) ?>">Date</a></th>
	<th>Client</th><th>Animal</th><th>Statut</th><th><a href="/commandes?<?= http_build_query(['q' => $filters['q'], 'status' => $filters['status'], 'sort' => 'montant_total', 'direction' => $filters['direction'] === 'asc' ? 'desc' : 'asc']) ?>">Total</a></th><th>Détail</th>
</tr></thead><tbody><?php foreach ($result['items'] as $order): ?><tr>
	<td><?= $e($order['date_commande']) ?></td><td><?= $e($order['client_prenom'] . ' ' . $order['client_nom']) ?></td>
	<td><?= $e($order['animal_nom'] ?: '—') ?></td><td><?= $e(str_replace('_', ' ', $order['statut'])) ?></td>
	<td><?= $e(number_format((int) $order['montant_total'], 0, ',', ' ')) ?></td><td><a href="/commandes/<?= $e($order['id']) ?>">#<?= $e($order['id']) ?></a></td>
</tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
<?php require __DIR__ . '/../pagination/pagination.php'; ?>
