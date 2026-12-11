<p class="breadcrumb"><a href="/commandes">Commandes</a> / Détail</p>
<div class="actions clinic-record-actions">
	<?php if ($canEditBusiness): ?>
		<a class="button" href="/commandes/<?= $e($order['id']) ?>/modifier">Modifier</a>
	<?php endif; ?>
	<?php if ($canDeleteBusiness): ?>
		<form method="post" action="/commandes/<?= $e($order['id']) ?>/supprimer" data-confirm="Déplacer cette commande dans la corbeille ?">
			<input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>"><button class="button button-danger" type="submit">Supprimer</button>
		</form>
	<?php endif; ?>
</div>
<section class="panel definition-list"><dl><dt>Client</dt><dd><a href="/clients/<?= $e($order['client_id']) ?>"><?= $e($order['client_prenom'] . ' ' . $order['client_nom']) ?></a></dd>
	<dt>Animal</dt><dd><?= $e($order['animal_nom'] ?: 'Non précisé') ?></dd><dt>Date</dt><dd><?= $e($order['date_commande']) ?></dd><dt>Notes</dt><dd><?= nl2br($e($order['notes'] ?: 'Aucune')) ?></dd></dl></section>
<section class="panel"><h2>Articles</h2><div class="table-wrap"><table><thead><tr><th>Article</th><th>Quantité</th><th>Prix unitaire</th><th>Total</th></tr></thead><tbody>
<?php foreach ($order['lignes'] as $line): ?><tr><td><?= $e($line['produit_nom']) ?></td><td><?= $e($line['quantite']) ?></td><td><?= $e(number_format((int) $line['prix_unitaire'], 0, ',', ' ')) ?></td><td><?= $e(number_format((int) $line['total_ligne'], 0, ',', ' ')) ?></td></tr><?php endforeach; ?>
</tbody><tfoot><tr><th colspan="3">Total</th><th><?= $e(number_format((int) $order['montant_total'], 0, ',', ' ')) ?></th></tr></tfoot></table></div></section>
