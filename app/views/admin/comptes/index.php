<?php
$titre = 'Utilisateurs & Rôles';
$pageWorkspace = true;
require __DIR__ . '/../../layouts/header.php';

$moi = utilisateur_connecte();
$descriptionsRoles = [
	'utilisateur' => 'Saisie des commandes, consultation des clients et accès aux suppressions définitives.',
	'gestionnaire' => 'Gestion complète des produits, services, stocks et statistiques du tableau de bord.',
	'administration' => 'Administration des comptes, attribution des rôles et consultation du journal d’audit.',
	'administrateur' => 'Administration des comptes, attribution des rôles et consultation du journal d’audit.',
];
?>

<div class="dashboard-shell">
	<?php
	$workspaceUser = $moi ?? [];
	$sectionActive = 'admin-users';
	require __DIR__ . '/../../layouts/workspace-sidebar.php';
	?>

	<div class="dashboard-workspace">
		<header class="dashboard-topbar">
			<div>
				<h1>Utilisateurs &amp; Rôles</h1>
				<p>Contrôle d’accès par rôle, gestion des comptes et journal des actions.</p>
			</div>
			<div class="dashboard-actions">
				<a class="btn btn-secondary btn-small" href="/admin/roles">Gérer les rôles</a>
				<a class="btn btn-primary btn-small" href="/admin/comptes/nouveau"><span aria-hidden="true"><?= icone_svg('ajouter') ?></span> Ajouter un compte</a>
			</div>
		</header>

		<div class="dashboard-content admin-users-content">
			<section class="admin-role-cards" aria-label="Résumé des rôles">
				<?php foreach ($roles as $roleItem): ?>
					<?php
					$nomRole = (string) $roleItem['nom'];
					$descriptionRole = trim((string) ($roleItem['descri'] ?? ''));
					if ($descriptionRole === '') {
						$descriptionRole = $descriptionsRoles[$nomRole] ?? 'Rôle personnalisé et droits associés aux comptes.';
					}
					$classeRole = in_array($nomRole, ['utilisateur', 'gestionnaire', 'administrateur'], true)
						? $nomRole
						: 'personnalise';
					?>
					<article class="admin-role-card role-<?= e($classeRole) ?>">
						<div class="admin-role-card-heading">
							<h2><?= e(libelle_role($nomRole)) ?></h2>
							<span><?= (int) $roleItem['nb_utilisateurs'] ?> <?= (int) $roleItem['nb_utilisateurs'] === 1 ? 'compte' : 'comptes' ?></span>
						</div>
						<p><?= e($descriptionRole) ?></p>
					</article>
				<?php endforeach; ?>
			</section>

			<div class="admin-users-grid">
				<section class="admin-users-panel" aria-labelledby="titre-comptes">
					<div class="admin-panel-heading">
						<div>
							<h2 id="titre-comptes">Comptes utilisateurs</h2>
							<p><?= count($comptes) ?> comptes enregistrés</p>
						</div>
						<a href="/admin/comptes/nouveau">Ajouter <span aria-hidden="true"><?= icone_svg('ajouter') ?></span></a>
					</div>

					<?php if ($comptes === []): ?>
						<div class="admin-empty-state">
							<p>Aucun compte n’est enregistré pour le moment.</p>
							<a class="btn btn-primary btn-small" href="/admin/comptes/nouveau">Créer le premier compte</a>
						</div>
					<?php else: ?>
						<div class="table-wrapper admin-users-table-wrap">
							<table class="admin-users-table">
								<thead>
									<tr>
										<th scope="col">Nom &amp; e-mail</th>
										<th scope="col">Rôle</th>
										<th scope="col">Statut</th>
										<th scope="col"><span class="visually-hidden">Actions</span></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($comptes as $compte): ?>
										<?php
										$estMoi = $moi !== null && (int) $moi['id'] === (int) $compte['id'];
										preg_match_all('/(?:^|\s)(\p{L})/u', (string) $compte['nom_complet'], $initialesCompteTrouvees);
										$initialesCompte = strtoupper(implode('', array_slice($initialesCompteTrouvees[1] ?? [], 0, 2)));
										?>
										<tr>
											<td>
												<div class="admin-account-cell">
													<span class="admin-account-avatar" aria-hidden="true"><?= e($initialesCompte !== '' ? $initialesCompte : 'VC') ?></span>
													<span><strong><?= e($compte['nom_complet']) ?><?= $estMoi ? ' (vous)' : '' ?></strong><small><?= e($compte['email']) ?></small></span>
												</div>
											</td>
											<td><span class="admin-role-badge role-<?= e(in_array((string) $compte['role'], ['utilisateur', 'gestionnaire', 'administrateur'], true) ? $compte['role'] : 'personnalise') ?>"><?= e(libelle_role((string) $compte['role'])) ?></span></td>
											<td>
												<span class="admin-status <?= (int) $compte['est_actif'] === 1 ? 'is-active' : 'is-inactive' ?>">
													<?= (int) $compte['est_actif'] === 1 ? 'Actif' : 'Inactif' ?>
												</span>
											</td>
											<td class="admin-account-actions">
												<a class="admin-icon-action" href="/admin/comptes/<?= (int) $compte['id'] ?>/modifier" aria-label="Modifier <?= e($compte['nom_complet']) ?>" title="Modifier"><span aria-hidden="true"><?= icone_svg('modifier') ?></span></a>
												<?php if (!$estMoi): ?>
													<form method="post" action="/admin/comptes/<?= (int) $compte['id'] ?>/basculer" <?= (int) $compte['est_actif'] === 1 ? 'data-confirm="Désactiver ce compte ?"' : '' ?>>
														<?= csrf_field() ?>
														<button type="submit" class="admin-icon-action" aria-label="<?= (int) $compte['est_actif'] === 1 ? 'Désactiver' : 'Activer' ?> <?= e($compte['nom_complet']) ?>" title="<?= (int) $compte['est_actif'] === 1 ? 'Désactiver' : 'Activer' ?>"><span aria-hidden="true"><?= icone_svg((int) $compte['est_actif'] === 1 ? 'desactiver' : 'activer') ?></span></button>
													</form>
													<form method="post" action="/admin/comptes/<?= (int) $compte['id'] ?>/supprimer" data-confirm="Supprimer définitivement ce compte ? Cette action est irréversible.">
														<?= csrf_field() ?>
														<button type="submit" class="admin-icon-action" aria-label="Supprimer <?= e($compte['nom_complet']) ?>" title="Supprimer"><span aria-hidden="true"><?= icone_svg('supprimer') ?></span></button>
													</form>
												<?php endif; ?>
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					<?php endif; ?>
				</section>

				<aside class="admin-activity-panel" aria-labelledby="titre-activite">
					<div class="admin-panel-heading">
						<div>
							<h2 id="titre-activite">Journal des actions</h2>
							<p>Dernières opérations enregistrées</p>
						</div>
					</div>
					<?php if ($journaux === []): ?>
						<p class="admin-activity-empty">Aucune activité à afficher.</p>
					<?php else: ?>
						<ul class="admin-activity-list">
							<?php foreach ($journaux as $journal): ?>
								<?php
								$actionJournal = (string) $journal['action'];
								$classeAction = in_array($actionJournal, ['creation', 'inscription'], true)
									? 'is-success'
									: (in_array($actionJournal, ['suppression', 'desactivation'], true) ? 'is-warning' : 'is-info');
								?>
								<li>
									<span class="admin-activity-dot <?= $classeAction ?>" aria-hidden="true"></span>
									<div>
										<p><?= e($journal['details'] ?: ucfirst($actionJournal) . ' : ' . $journal['entite']) ?></p>
										<small><?= e($journal['utilisateur_nom'] ?? 'Système') ?> · <?= e(formater_date((string) $journal['date_creation'])) ?></small>
									</div>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<a class="admin-activity-link" href="/admin/journal">Voir le journal complet <span aria-hidden="true"><?= icone_svg('fleche-droite') ?></span></a>
				</aside>
			</div>
		</div>
	</div>
</div>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>
