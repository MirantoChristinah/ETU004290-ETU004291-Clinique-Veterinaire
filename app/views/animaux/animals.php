<?php
$lienTri = function (string $colonne) use ($filters): string {
	$direction = $filters['sort'] === $colonne && $filters['direction'] === 'asc' ? 'desc' : 'asc';
	return '/animaux?' . http_build_query(['q' => $filters['q'], 'sort' => $colonne, 'direction' => $direction]);
};
$indicateurTri = function (string $colonne) use ($filters): string {
	if ($filters['sort'] !== $colonne) {
		return '↕';
	}
	return $filters['direction'] === 'asc' ? '▲' : '▼';
};
?>
<form class="filters" method="get" action="/animaux"><label for="animal-search">Rechercher un animal ou son propriétaire</label>
	<div class="filter-row"><input id="animal-search" name="q" type="search" value="<?= $e($filters['q']) ?>" placeholder="Nom, espèce, propriétaire">
	<button class="button" type="submit">Rechercher</button><a class="button button-secondary" href="/animaux">Effacer</a></div></form>
<?php if (!$result['items']): ?><div class="empty-state panel"><p>Aucun animal ne correspond à la recherche.</p><p><a href="/animaux">Effacer la recherche</a><?php if ($canEditBusiness): ?> ou <a href="/animaux/new">créer une fiche animal</a><?php endif; ?>.</p></div><?php else: ?>
<div class="table-wrap panel"><table><thead><tr>
	<th><a href="<?= $e($lienTri('nom')) ?>">Animal <?= $indicateurTri('nom') ?></a></th>
	<th><a href="<?= $e($lienTri('espece')) ?>">Espèce <?= $indicateurTri('espece') ?></a></th>
	<th><a href="<?= $e($lienTri('race')) ?>">Race <?= $indicateurTri('race') ?></a></th>
	<th><a href="<?= $e($lienTri('client')) ?>">Propriétaire <?= $indicateurTri('client') ?></a></th>
	<th><a href="<?= $e($lienTri('naissance')) ?>">Naissance <?= $indicateurTri('naissance') ?></a></th>
	<th>Action</th>
</tr></thead><tbody>
<?php foreach ($result['items'] as $animal): ?><tr>
	<td><?= $e($animal['nom']) ?></td><td><?= $e($animal['espece']) ?></td><td><?= $e($animal['race'] ?: '—') ?></td>
	<td><a href="/clients/<?= $e($animal['client_id']) ?>"><?= $e($animal['client_prenom'] . ' ' . $animal['client_nom']) ?></a></td>
	<td><?= $e($animal['date_naissance'] ?: '—') ?></td><td><a href="/animaux/<?= $e($animal['id']) ?>">Fiche</a></td>
</tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
<?php require __DIR__ . '/../pagination/pagination.php'; ?>
