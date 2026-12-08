<?php
$titre = 'Gestion des comptes';
require __DIR__ . '/../../layouts/header.php';

$moi = utilisateur_connecte();
?>

<div class="page-heading">
	<div>
		<p class="eyebrow">Administration</p>
		<h1>Gestion des comptes</h1>
		<p class="muted">Créez des comptes, attribuez un rôle et activez ou désactivez un accès.</p>
	</div>
	<a class="btn btn-primary" href="/admin/comptes/nouveau">Nouveau compte</a>
</div>

<?php if ($comptes === []): ?>
	<div class="empty-state">
		<p>Aucun compte n’est enregistré pour le moment.</p>
		<a class="btn btn-primary" href="/admin/comptes/nouveau">Créer le premier compte</a>
	</div>
<?php else: ?>
	<div class="table-wrapper">
		<table>
			<thead>
				<tr>
					<th scope="col">Nom complet</th>
					<th scope="col">E-mail</th>
					<th scope="col">Rôle</th>
					<th scope="col">Statut</th>
					<th scope="col">Créé le</th>
					<th scope="col">Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($comptes as $compte): ?>
					<?php $estMoi = $moi !== null && (int) $moi['id'] === (int) $compte['id']; ?>
					<tr>
						<td>
							<strong><?= e($compte['nom_complet']) ?></strong>
							<?php if ($estMoi): ?>
								<span class="badge">vous</span>
							<?php endif; ?>
						</td>
						<td><?= e($compte['email']) ?></td>
						<td><?= e(libelle_role((string) $compte['role_nom'])) ?></td>
						<td>
							<?php if ((int) $compte['est_actif'] === 1): ?>
								<span class="badge badge-success">Actif</span>
							<?php else: ?>
								<span class="badge badge-muted">Désactivé</span>
							<?php endif; ?>
						</td>
						<td><?= e(formater_date((string) $compte['date_creation'])) ?></td>
						<td class="table-actions">
							<a class="btn btn-secondary btn-small" href="/admin/comptes/<?= (int) $compte['id'] ?>/modifier">
								Modifier
							</a>

							<?php if (!$estMoi): ?>
								<form
									method="post"
									action="/admin/comptes/<?= (int) $compte['id'] ?>/basculer"
									class="inline-form"
									<?= (int) $compte['est_actif'] === 1 ? 'data-confirm="Désactiver ce compte ?"' : '' ?>
								>
									<?= csrf_field() ?>
									<button type="submit" class="btn btn-small <?= (int) $compte['est_actif'] === 1 ? 'btn-danger' : 'btn-secondary' ?>">
										<?= (int) $compte['est_actif'] === 1 ? 'Désactiver' : 'Activer' ?>
									</button>
								</form>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
<?php endif; ?>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>
