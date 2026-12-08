<section class="page-heading">
	<div><p class="eyebrow">Vue d’ensemble</p><h1>Tableau de bord</h1></div>
	<a class="button" href="/commandes/new">Créer une commande</a>
</section>
<section class="metric-grid" aria-label="Indicateurs de la clinique">
	<article class="metric"><h2>Clients actifs</h2><p><?= $e($summary['counts']['clients']) ?></p><a href="/clients">Voir les clients</a></article>
	<article class="metric"><h2>Animaux suivis</h2><p><?= $e($summary['counts']['animaux']) ?></p><a href="/animaux">Voir les animaux</a></article>
	<article class="metric"><h2>Commandes actives</h2><p><?= $e($summary['counts']['commandes']) ?></p><a href="/commandes">Voir les commandes</a></article>
	<article class="metric"><h2>En attente</h2><p><?= $e($summary['counts']['en_attente']) ?></p><a href="/commandes?status=en_attente">À traiter</a></article>
</section>
<section class="panel">
	<h2>Revenus encaissés — 6 derniers mois</h2>
	<p class="muted">Source : commandes au statut « payée », date de commande. Montants en unités monétaires du catalogue.</p>
	<?php if (!$summary['monthly']): ?>
		<p class="empty-state">Aucune commande payée sur cette période.</p>
	<?php else: ?>
		<div class="chart" role="img" aria-label="Graphique des revenus mensuels des commandes payées">
			<?php $max = max(array_column($summary['monthly'], 'total')) ?: 1; ?>
			<?php foreach ($summary['monthly'] as $month): ?>
				<div class="chart-column">
					<span><?= $e(number_format((float) $month['total'], 0, ',', ' ')) ?></span>
					<div class="bar" data-percent="<?= max(4, (int) round(((float) $month['total'] / $max) * 100)) ?>"></div>
					<strong><?= $e($month['mois']) ?></strong>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
<section class="panel">
	<div class="section-title"><h2>Commandes récentes</h2><a href="/commandes">Tout voir</a></div>
	<?php if (!$summary['recent']): ?>
		<p class="empty-state">Aucune commande pour le moment.</p>
	<?php else: ?>
		<div class="table-wrap"><table>
			<thead><tr><th>Commande</th><th>Client</th><th>Date</th><th>Statut</th><th>Total</th></tr></thead>
			<tbody><?php foreach ($summary['recent'] as $order): ?>
				<tr>
					<td><a href="/commandes/<?= $e($order['id']) ?>">#<?= $e($order['id']) ?></a></td>
					<td><?= $e($order['client_prenom'] . ' ' . $order['client_nom']) ?></td>
					<td><?= $e($order['date_commande']) ?></td>
					<td><?= $e(str_replace('_', ' ', $order['statut'])) ?></td>
					<td><?= $e(number_format((int) $order['montant_total'], 0, ',', ' ')) ?></td>
				</tr>
			<?php endforeach; ?></tbody>
		</table></div>
	<?php endif; ?>
</section>
