<?php
$titre = 'Tableau de bord';
$pageWorkspace = true;
require __DIR__ . '/layouts/header.php';

$role = role_actuel();
$workspaceUser = utilisateur_connecte() ?? [];
$sectionActive = 'dashboard';
$maxActivite = max(array_column($activite, 'total') ?: [0]);
$totalParCategorie = array_sum(array_column($produitsParCategorie, 'total'));
$libellesStatut = [
	'payee' => ['Payée', 'is-paid'],
	'en_attente' => ['En attente', 'is-pending'],
	'annulee' => ['Annulée', 'is-cancelled'],
];
?>

<div class="dashboard-shell">
	<?php require __DIR__ . '/layouts/workspace-sidebar.php'; ?>

	<div class="dashboard-workspace">
		<header class="dashboard-topbar">
			<div>
				<h1>Tableau de bord</h1>
				<p><?= e(formater_date(date('Y-m-d'))) ?> · Synthèse des clients, soins et commandes</p>
			</div>
			<div class="dashboard-actions">
				<?php if (in_array($role, ['gestionnaire', 'administrateur'], true)): ?>
					<a class="btn btn-primary btn-small" href="/produits/nouveau"><span aria-hidden="true">＋</span> Nouveau produit</a>
				<?php endif; ?>
				<?php if ($role === 'administrateur'): ?>
					<a class="btn btn-secondary btn-small" href="/admin/comptes/nouveau"><span aria-hidden="true">♙</span> Ajouter un compte</a>
				<?php endif; ?>
			</div>
		</header>

		<div class="dashboard-content">
			<section class="dashboard-kpis" aria-label="Indicateurs de la clinique">
				<article class="dashboard-kpi">
					<div class="dashboard-kpi-label"><span>Commandes du jour</span><span class="dashboard-kpi-icon icon-blue" aria-hidden="true">▣</span></div>
					<strong><?= e((string) $statistiques['commandes_jour']) ?></strong>
					<p>Commandes enregistrées aujourd’hui</p>
				</article>
				<article class="dashboard-kpi">
					<div class="dashboard-kpi-label"><span>Revenu du mois</span><span class="dashboard-kpi-icon icon-green" aria-hidden="true">↗</span></div>
					<strong class="dashboard-kpi-money"><?= e(formater_ariary($statistiques['revenue_mois'])) ?></strong>
					<p>Montant des commandes payées</p>
				</article>
				<article class="dashboard-kpi">
					<div class="dashboard-kpi-label"><span>Clients actifs</span><span class="dashboard-kpi-icon icon-cyan" aria-hidden="true">♙</span></div>
					<strong><?= e((string) $statistiques['clients_actifs']) ?></strong>
					<p>Fiches clients disponibles</p>
				</article>
				<article class="dashboard-kpi">
					<div class="dashboard-kpi-label"><span>Alertes stock</span><span class="dashboard-kpi-icon icon-amber" aria-hidden="true">!</span></div>
					<strong><?= e((string) $statistiques['alertes_stock']) ?></strong>
					<p>Produits à 5 unités ou moins</p>
				</article>
			</section>

			<section class="dashboard-insights" aria-label="Activité et catalogue">
				<div class="dashboard-panel dashboard-activity">
					<div class="dashboard-panel-heading">
						<div>
							<h2>Activité des 7 derniers jours</h2>
							<p>Nombre de commandes enregistrées par jour</p>
						</div>
						<span class="dashboard-legend"><i aria-hidden="true"></i> Commandes</span>
					</div>
					<div class="dashboard-chart" role="img" aria-label="Commandes par jour sur les sept derniers jours">
						<?php foreach ($activite as $jour): ?>
							<?php $niveau = $maxActivite > 0 ? (int) round(((int) $jour['total'] / $maxActivite) * 5) : 0; ?>
							<div class="dashboard-day" aria-label="<?= e($jour['label']) ?> : <?= e((string) $jour['total']) ?> commandes">
								<span class="dashboard-day-total"><?= e((string) $jour['total']) ?></span>
								<div class="dashboard-bar-track"><span class="dashboard-bar-fill is-level-<?= $niveau ?>"></span></div>
								<span class="dashboard-day-label"><?= e($jour['label']) ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="dashboard-panel dashboard-categories">
					<div class="dashboard-panel-heading">
						<div>
							<h2>Produits par catégorie</h2>
							<p>Répartition du catalogue actif</p>
						</div>
					</div>
					<?php if ($produitsParCategorie === []): ?>
						<p class="dashboard-empty-inline">Aucun produit au catalogue.</p>
					<?php else: ?>
						<?php foreach ($produitsParCategorie as $categorie): ?>
							<div class="dashboard-category-row">
								<div><span><?= e($categorie['categorie']) ?></span><strong><?= e((string) $categorie['total']) ?></strong></div>
								<progress value="<?= e((string) $categorie['total']) ?>" max="<?= e((string) max($totalParCategorie, 1)) ?>" aria-label="<?= e($categorie['categorie']) ?>"></progress>
							</div>
						<?php endforeach; ?>
					<?php endif; ?>
					<?php if (in_array($role, ['gestionnaire', 'administrateur'], true)): ?>
						<a class="dashboard-catalog-link" href="/produits">Gérer le catalogue <span aria-hidden="true">→</span></a>
					<?php endif; ?>
				</div>
			</section>

			<section class="dashboard-recent">
				<div class="dashboard-recent-heading">
					<div>
						<h2>Commandes récentes</h2>
						<p>Dernières commandes enregistrées dans la clinique</p>
					</div>
				</div>
				<?php if ($commandesRecentes === []): ?>
					<div class="dashboard-empty">
						<p>Aucune commande n’a encore été enregistrée.</p>
					</div>
				<?php else: ?>
					<div class="dashboard-table-wrap">
						<table class="dashboard-table">
							<thead>
								<tr><th>Référence</th><th>Client &amp; animal</th><th>Date</th><th>Statut</th><th>Montant</th></tr>
							</thead>
							<tbody>
								<?php foreach ($commandesRecentes as $commande): ?>
									<?php [$libelle, $classeStatut] = $libellesStatut[$commande['statut']] ?? ['Inconnu', 'is-cancelled']; ?>
									<tr>
										<td class="dashboard-reference">CMD-<?= e(str_pad((string) $commande['id'], 4, '0', STR_PAD_LEFT)) ?></td>
										<td><strong><?= e($commande['client']) ?></strong><?php if (!empty($commande['animal'])): ?><small><?= e($commande['animal']) ?></small><?php endif; ?></td>
										<td><?= e(formater_date((string) $commande['date_commande'])) ?></td>
										<td><span class="dashboard-status <?= e($classeStatut) ?>"><?= e($libelle) ?></span></td>
										<td><?= e(formater_ariary($commande['montant_total'])) ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>
			</section>
		</div>
	</div>
</div>

<?php require __DIR__ . '/layouts/footer.php'; ?>