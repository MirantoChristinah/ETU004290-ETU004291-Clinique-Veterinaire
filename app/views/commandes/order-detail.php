<?php
$estFinal = statut_commande_final((string) $order['statut']);
$peutModifier = $canEditBusiness
	&& !$estFinal
	&& ($role === 'gestionnaire' || (int) $order['utilisateur_id'] === (int) ($user['id'] ?? 0));
?>
<p class="breadcrumb"><a href="/commandes">Commandes</a> / Détail #<?= (int) $order['id'] ?></p>
<?php if ($peutModifier || $canDeleteBusiness): ?>
	<div class="clinic-record-actions">
		<div class="actions">
			<?php if ($peutModifier): ?>
				<a class="button" href="/commandes/<?= (int) $order['id'] ?>/modifier">Modifier</a>
			<?php endif; ?>
			<?php if ($canDeleteBusiness): ?>
				<form method="post" action="/commandes/<?= $e($order['id']) ?>/supprimer" data-confirm="Déplacer cette commande dans la corbeille ?"><input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>"><button class="button button-danger" type="submit">Supprimer</button></form>
			<?php endif; ?>
			<?php if ($role === 'gestionnaire' && !$estFinal): ?>
				<form method="post" action="/commandes/<?= (int) $order['id'] ?>/statut" data-confirm="Annuler cette commande ?"><input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>"><input type="hidden" name="statut" value="cancelled"><button class="button button-danger" type="submit">Annuler la commande</button></form>
			<?php endif; ?>
		</div>
	</div>
<?php endif; ?>
<section class="panel definition-list"><dl><dt>Client</dt><dd><a href="/clients/<?= $e($order['client_id']) ?>"><?= $e($order['client_prenom'] . ' ' . $order['client_nom']) ?></a></dd>
	<dt>Animal</dt><dd><?= $e($order['animal_nom'] ?: 'Non précisé') ?></dd><dt>Date</dt><dd><?= $e($order['date_commande']) ?></dd>
	<dt>Statut</dt><dd><span class="dashboard-status <?= e(classe_statut_commande((string) $order['statut'])) ?>"><?= e(libelle_statut_commande((string) $order['statut'])) ?></span></dd>
	<dt>Notes</dt><dd><?= nl2br($e($order['notes'] ?: 'Aucune')) ?></dd></dl></section>
<section class="panel"><h2>Articles</h2><div class="table-wrap"><table><thead><tr><th>Article</th><th>Quantité</th><th>Prix unitaire</th><th>Total</th></tr></thead><tbody>
<?php foreach ($order['lignes'] as $line): ?><tr><td><?= $e($line['produit_nom']) ?></td><td><?= $e($line['quantite']) ?></td><td><?= $e(number_format((int) $line['prix_unitaire'], 0, ',', ' ')) ?></td><td><?= $e(number_format((int) $line['total_ligne'], 0, ',', ' ')) ?></td></tr><?php endforeach; ?>
</tbody><tfoot><tr><th colspan="3">Total</th><th><?= $e(number_format((int) $order['montant_total'], 0, ',', ' ')) ?></th></tr></tfoot></table></div></section>
<section class="panel"><h2>Historique des statuts</h2>
<?php if (empty($historique)): ?><p class="muted">Aucun changement de statut enregistré.</p>
<?php else: ?><div class="table-wrap"><table><thead><tr><th>Date</th><th>Ancien statut</th><th>Nouveau statut</th><th>Par</th></tr></thead><tbody>
<?php foreach ($historique as $entry): ?><tr>
	<td><?= $e($entry['date_creation']) ?></td>
	<td><?= $entry['ancien_statut'] === null ? 'Création' : $e(libelle_statut_commande((string) $entry['ancien_statut'])) ?></td>
	<td><?= $e(libelle_statut_commande((string) $entry['nouveau_statut'])) ?></td>
	<td><?= $e($entry['utilisateur_nom'] ?: 'Système') ?></td>
</tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
