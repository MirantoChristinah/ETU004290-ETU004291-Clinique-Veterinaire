<?php $estGestionnaire = ($role ?? '') === 'gestionnaire'; $estAdministrateur = ($role ?? '') === 'administrateur'; ?>
<p class="notice notice-info">Les éléments restent ici jusqu’à leur restauration ou leur suppression définitive. Le gestionnaire restaure les fiches. L’administrateur effectue la suppression définitive.</p>
<?php if (!$result['items']): ?><div class="empty-state panel"><p>La corbeille est vide.</p><p>Aucune fiche n’est actuellement archivée.</p></div><?php else: ?>
<div class="table-wrap panel"><table><thead><tr><th>Type</th><th>Élément</th><th>Supprimé le</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($result['items'] as $entry): ?><tr>
	<td><?= $e(ucfirst($entry['type'])) ?></td><td><?= $e($entry['libelle']) ?></td><td><?= $e($entry['date_suppression']) ?></td>
	<td class="actions">
		<?php if ($estGestionnaire): ?>
			<form method="post" action="/corbeille/<?= $e($entry['type']) ?>/<?= $e($entry['id']) ?>/restaurer"><input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>"><button class="button button-secondary" type="submit">Restaurer</button></form>
		<?php endif; ?>
		<?php if ($estAdministrateur): ?>
			<form method="post" action="/corbeille/<?= $e($entry['type']) ?>/<?= $e($entry['id']) ?>/supprimer" data-confirm="Supprimer définitivement cet élément ? Cette action est irréversible."><input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>"><button class="button button-danger" type="submit">Supprimer définitivement</button></form>
		<?php endif; ?>
	</td>
</tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
<?php require __DIR__ . '/../pagination/pagination.php'; ?>
