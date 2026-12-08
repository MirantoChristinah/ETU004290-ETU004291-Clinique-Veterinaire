<section class="page-heading"><div><p class="eyebrow">Registre vétérinaire</p><h1>Animaux</h1></div><a class="button" href="/animaux/new">Ajouter un animal</a></section>
<form class="filters" method="get" action="/animaux"><label for="animal-search">Rechercher un animal ou son propriétaire</label>
	<div class="filter-row"><input id="animal-search" name="q" type="search" value="<?= $e($filters['q']) ?>" placeholder="Nom, espèce, propriétaire">
	<button class="button" type="submit">Rechercher</button><a class="button button-secondary" href="/animaux">Effacer</a></div></form>
<?php if (!$result['items']): ?><p class="empty-state panel">Aucun animal trouvé.</p><?php else: ?>
<div class="table-wrap panel"><table><thead><tr><th>Animal</th><th>Espèce</th><th>Race</th><th>Propriétaire</th><th>Action</th></tr></thead><tbody>
<?php foreach ($result['items'] as $animal): ?><tr>
	<td><?= $e($animal['nom']) ?></td><td><?= $e($animal['espece']) ?></td><td><?= $e($animal['race'] ?: '—') ?></td>
	<td><a href="/clients/<?= $e($animal['client_id']) ?>"><?= $e($animal['client_prenom'] . ' ' . $animal['client_nom']) ?></a></td>
	<td><a href="/animaux/<?= $e($animal['id']) ?>">Fiche</a></td>
</tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
<?php require __DIR__ . '/../pagination/pagination.php'; ?>
