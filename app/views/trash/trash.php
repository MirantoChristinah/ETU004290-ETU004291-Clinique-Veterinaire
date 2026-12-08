<section class="page-heading"><div><p class="eyebrow">Récupération des éléments</p><h1>Corbeille</h1></div></section>
<p class="notice">Les éléments y restent jusqu’à restauration ou suppression définitive. Les suppressions définitives peuvent être bloquées si des données liées les référencent.</p>
<?php if (!$result['items']): ?><p class="empty-state panel">La corbeille est vide.</p><?php else: ?>
<div class="table-wrap panel"><table><thead><tr><th>Type</th><th>Élément</th><th>Supprimé le</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($result['items'] as $entry): ?><tr>
	<td><?= $e(ucfirst($entry['type'])) ?></td><td><?= $e($entry['libelle']) ?></td><td><?= $e($entry['date_suppression']) ?></td>
	<td class="actions">
		<form method="post" action="/corbeille/<?= $e($entry['type']) ?>/<?= $e($entry['id']) ?>/restaurer"><input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>"><button class="button button-secondary" type="submit">Restaurer</button></form>
		<form method="post" action="/corbeille/<?= $e($entry['type']) ?>/<?= $e($entry['id']) ?>/supprimer" data-confirm="Supprimer définitivement cet élément ? Cette action est irréversible."><input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>"><button class="button button-danger" type="submit">Supprimer définitivement</button></form>
	</td>
</tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
<?php require __DIR__ . '/../pagination/pagination.php'; ?>
