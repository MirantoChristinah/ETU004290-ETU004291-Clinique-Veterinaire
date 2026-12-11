<?php
$titre = 'Tableau de bord';
$pageWorkspace = true;
require __DIR__ . '/../layouts/header.php';

$workspaceUser = utilisateur_connecte() ?? [];
$sectionActive = 'dashboard';
$maxActivite = max(array_column($activite, 'total') ?: [0]);
$totalParCategorie = array_sum(array_column($produitsParCategorie, 'total'));
$parametresListe = [];
if (($statistiques['date_debut'] ?? '') !== '') {
	$parametresListe['date_debut'] = $statistiques['date_debut'];
}
if (($statistiques['date_fin'] ?? '') !== '') {
	$parametresListe['date_fin'] = $statistiques['date_fin'];
}
$lienListe = '/commandes' . ($parametresListe !== [] ? '?' . http_build_query($parametresListe) : '');
$libelleCommandes = $periode === 'jour' ? 'Commandes du jour' : 'Commandes sur la période';
$libelleRevenu = $periode === 'jour' ? 'Chiffre d’affaires du jour' : 'Chiffre d’affaires de la période';
$libelleActivite = [
	'jour' => 'Activité du jour',
	'semaine' => 'Activité des 7 derniers jours',
	'mois' => 'Activité du mois',
	'annee' => 'Activité de l’année',
	'tout' => 'Activité sur toute la période',
][$periode] ?? 'Activité';
?>

<div class="dashboard-shell">
	<?php require __DIR__ . '/../layouts/workspace-sidebar.php'; ?>

	<div class="dashboard-workspace">
		<header class="dashboard-topbar">
			<div>
				<h1>Tableau de bord</h1>
				<p><?= e(formater_date(date('Y-m-d'))) ?> · Synthèse des clients, soins et commandes</p>
			</div>
			<div class="dashboard-actions">
				<form class="dashboard-period-form" method="get" action="/dashboard">
					<label for="periode">Période</label>
					<select id="periode" name="periode">
						<?php foreach ($periodes as $valeur => $libelle): ?>
							<option value="<?= e($valeur) ?>" <?= $periode === $valeur ? 'selected' : '' ?>><?= e($libelle) ?></option>
						<?php endforeach; ?>
					</select>
					<button class="btn btn-secondary btn-small" type="submit">Appliquer</button>
				</form>
				<a class="btn btn-secondary btn-small" href="/clients/new"><span aria-hidden="true"><?= icone_svg('ajouter') ?></span> Ajouter un client</a>
				<a class="btn btn-primary btn-small" href="/commandes/new"><span aria-hidden="true"><?= icone_svg('ajouter') ?></span> Nouvelle commande</a>
			</div>
		</header>

		<div class="dashboard-content">
			<section class="dashboard-kpis" aria-label="Indicateurs de la clinique">
				<article class="dashboard-kpi">
					<div class="dashboard-kpi-label"><span><?= e($libelleCommandes) ?></span><span class="dashboard-kpi-icon icon-blue" aria-hidden="true"><?= icone_svg('commande') ?></span></div>
					<strong><?= e((string) $statistiques['commandes_periode']) ?></strong>
					<p><?= e($statistiques['libelle_periode']) ?> · <a href="<?= e($lienListe) ?>">voir la liste</a></p>
				</article>
				<article class="dashboard-kpi">
					<div class="dashboard-kpi-label"><span><?= e($libelleRevenu) ?></span><span class="dashboard-kpi-icon icon-green" aria-hidden="true"><?= icone_svg('fleche-droite') ?></span></div>
					<strong class="dashboard-kpi-money"><?= e(formater_ariary($statistiques['revenue_periode'])) ?></strong>
					<p>Commandes validées et livrées</p>
				</article>
				<article class="dashboard-kpi">
					<div class="dashboard-kpi-label"><span>Commandes en attente</span><span class="dashboard-kpi-icon icon-amber" aria-hidden="true"><?= icone_svg('historique') ?></span></div>
					<strong><?= e((string) $statistiques['commandes_en_attente']) ?></strong>
					<p>Brouillons et commandes validées à traiter</p>
				</article>
				<article class="dashboard-kpi">
					<div class="dashboard-kpi-label"><span>Clients actifs</span><span class="dashboard-kpi-icon icon-cyan" aria-hidden="true"><?= icone_svg('client') ?></span></div>
					<strong><?= e((string) $statistiques['clients_actifs']) ?></strong>
					<p>Fiches clients disponibles</p>
				</article>
				<article class="dashboard-kpi">
					<div class="dashboard-kpi-label"><span>Alertes stock</span><span class="dashboard-kpi-icon icon-amber" aria-hidden="true"><?= icone_svg('alerte') ?></span></div>
					<strong><?= e((string) $statistiques['alertes_stock']) ?></strong>
					<p>Produits à 5 unités ou moins · <a href="/produits?stock=bas">voir les produits concernés</a></p>
				</article>
			</section>

			<?php
			$alertes = [];
			if ((int) $statistiques['alertes_stock'] > 0) {
				$alertes[] = [

					'titre' => 'Stock bas',
					'message' => (int) $statistiques['alertes_stock'] . ' produit(s) ont un stock à 5 unités ou moins (seuil fixe : 5).',
					'lien' => '/produits?stock=bas',
					'action' => 'Voir les produits en stock bas',
				];
			}
			if ((int) ($statistiques['commandes_en_retard'] ?? 0) > 0) {
				$alertes[] = [

					'titre' => 'Commandes en retard',
					'message' => (int) $statistiques['commandes_en_retard'] . ' commande(s) brouillon ou validée(s) datent de 7 jours ou plus.',
					'lien' => '/commandes?retard=1',
					'action' => 'Voir les commandes en retard',
				];
			}
			?>
			<section class="dashboard-panel dashboard-alerts" aria-label="Alertes">
				<div class="dashboard-panel-heading">
					<div>
						<h2>Alertes</h2>
						<p>Points à vérifier, calculés depuis la base de données.</p>
					</div>
				</div>
				<?php if (!notifications_activees()): ?>
					<p class="dashboard-empty-inline" role="status"><span aria-hidden="true"><?= icone_svg('alerte') ?></span> Les notifications sont désactivées dans vos préférences. <a href="/profil">Modifier</a></p>
				<?php elseif ($alertes === []): ?>
					<p class="dashboard-empty-inline" role="status"><span aria-hidden="true"><?= icone_svg('succes') ?></span> Aucune alerte pour le moment.</p>
				<?php else: ?>
					<ul class="dashboard-alert-list">
						<?php foreach ($alertes as $alerte): ?>
							<li class="dashboard-alert-item">
								<span class="dashboard-alert-icon" aria-hidden="true"><?= icone_svg('alerte') ?></span>
								<div class="dashboard-alert-body">
									<strong><?= e($alerte['titre']) ?></strong>
									<p><?= e($alerte['message']) ?></p>
								</div>
								<a class="btn btn-secondary btn-small" href="<?= e($alerte['lien']) ?>"><?= e($alerte['action']) ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</section>

			<section class="dashboard-insights" aria-label="Activité et catalogue">
				<div class="dashboard-panel dashboard-activity">
					<div class="dashboard-panel-heading">
						<div>
							<h2><?= e($libelleActivite) ?></h2>
							<p>Nombre de commandes enregistrées sur la période</p>
						</div>
						<span class="dashboard-legend"><i aria-hidden="true"></i> Commandes</span>
					</div>
					<div class="dashboard-chart" role="img" aria-label="<?= e($libelleActivite) ?>">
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
						<a class="dashboard-catalog-link" href="/produits">Gérer le catalogue <span aria-hidden="true"><?= icone_svg('fleche-droite') ?></span></a>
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
						<p>Aucune commande pour cette période.</p><p><a href="/commandes">Voir toutes les commandes</a> ou en créer une nouvelle.</p>
					</div>
				<?php else: ?>
					<div class="dashboard-table-wrap">
						<table class="dashboard-table">
							<thead>
								<tr><th>Référence</th><th>Client &amp; animal</th><th>Date</th><th>Statut</th><th>Montant</th></tr>
							</thead>
							<tbody>
								<?php foreach ($commandesRecentes as $commande): ?>

									<tr>
										<td class="dashboard-reference">CMD-<?= e(str_pad((string) $commande['id'], 4, '0', STR_PAD_LEFT)) ?></td>
										<td><strong><?= e($commande['client']) ?></strong><?php if (!empty($commande['animal'])): ?><small><?= e($commande['animal']) ?></small><?php endif; ?></td>
										<td><?= e(formater_date((string) $commande['date_commande'])) ?></td>
										<td><span class="dashboard-status <?= e(classe_statut_commande((string) $commande['statut'])) ?>"><?= e(libelle_statut_commande((string) $commande['statut'])) ?></span></td>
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

<?php require __DIR__ . '/../layouts/footer.php'; ?>
