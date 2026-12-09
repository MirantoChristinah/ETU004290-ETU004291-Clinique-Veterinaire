<form class="filters" method="get" action="/clients">
	<label for="client-search">Rechercher un nom, e-mail ou téléphone</label>
	<div class="filter-row">
		<input id="client-search" name="q" type="search" value="<?= $e($filters['q']) ?>" placeholder="Ex. Rakoto">
		<button class="button" type="submit">Rechercher</button>
		<a class="button button-secondary" href="/clients">Effacer</a>
	</div>
</form>
<?php if (!$result['items']): ?>
	<div class="empty-state panel"><p>Aucun client ne correspond à la recherche.</p><p><a href="/clients">Effacer la recherche</a><?php if ($canEditBusiness): ?> ou <a href="/clients/new">créer un client</a><?php endif; ?>.</p></div>
<?php else: ?>
	<div class="table-wrap panel"><table>
		<thead><tr>
			<?php foreach (['nom' => 'Nom', 'prenom' => 'Prénom', 'email' => 'E-mail', 'date_creation' => 'Créé le'] as $key => $label): ?>
				<th><a href="/clients?<?= http_build_query(['q' => $filters['q'], 'sort' => $key, 'direction' => $filters['sort'] === $key && $filters['direction'] === 'asc' ? 'desc' : 'asc']) ?>"><?= $e($label) ?></a></th>
			<?php endforeach; ?>
			<th>Actions</th>
		</tr></thead>
		<tbody><?php foreach ($result['items'] as $client): ?>
			<tr>
				<td><?= $e($client['nom']) ?></td><td><?= $e($client['prenom']) ?></td>
				<td><?= $e($client['email'] ?: '—') ?></td><td><?= $e($client['date_creation']) ?></td>
				<td class="actions"><a href="/clients/<?= $e($client['id']) ?>">Détail</a><?php if ($canEditBusiness): ?><a href="/clients/<?= $e($client['id']) ?>/modifier">Modifier</a><?php endif; ?></td>
			</tr>
		<?php endforeach; ?></tbody>
	</table></div>
<?php endif; ?>
<?php require __DIR__ . '/../pagination/pagination.php'; ?>
