<?php
$titre = 'Journal des actions';
require __DIR__ . '/../../layouts/header.php';
?>

<div class="page-heading">
	<div>
		<p class="eyebrow">Administration</p>
		<h1>Journal des actions</h1>
		<p class="muted">
			Les 200 actions les plus récentes. Total enregistré : <?= (int) $total ?>.
		</p>
	</div>
</div>

<?php if ($journaux === []): ?>
	<div class="empty-state">
		<p>Aucune action n’a encore été journalisée.</p>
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

<?php require __DIR__ . '/../../layouts/footer.php'; ?>
