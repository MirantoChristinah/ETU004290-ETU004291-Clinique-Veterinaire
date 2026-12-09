<?php if (!$result['items']): ?><div class="empty-state panel"><p>Aucune action enregistrée.</p><p>Les créations, modifications et suppressions apparaîtront ici.</p></div><?php else: ?>
<div class="table-wrap panel"><table><thead><tr><th>Date</th><th>Utilisateur</th><th>Action</th><th>Élément</th><th>Détails</th></tr></thead><tbody>
<?php foreach ($result['items'] as $entry): ?><tr>
	<td><?= $e($entry['date_creation']) ?></td><td><?= $e($entry['utilisateur'] ?: 'Compte supprimé') ?></td>
	<td><?= $e(str_replace('_', ' ', $entry['action'])) ?></td><td><?= $e($entry['entite']) ?> #<?= $e($entry['entite_id'] ?? '—') ?></td><td><?= $e($entry['details'] ?: '—') ?></td>
</tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
<?php require __DIR__ . '/../pagination/pagination.php'; ?>
