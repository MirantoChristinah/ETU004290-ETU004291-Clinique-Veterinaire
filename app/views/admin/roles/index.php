<?php
$titre = 'Gestion des rôles';
require __DIR__ . '/../../layouts/header.php';

$rolesSysteme = ['utilisateur', 'gestionnaire', 'administrateur'];
?>

<div class="page-heading">
	<div>
		<p class="eyebrow">Administration</p>
		<h1>Gestion des rôles</h1>
		<p class="muted">
			Les rôles système définissent les droits de l’application.
			Ils ne peuvent être ni renommés ni supprimés.
		</p>
	</div>
	<a class="btn btn-primary" href="/admin/roles/nouveau">Nouveau rôle</a>
</div>

<?php if ($roles === []): ?>
	<div class="empty-state">
		<p>Aucun rôle n’est enregistré.</p>
	</div>
<?php else: ?>
	<div class="table-wrapper">
		<table>
			<thead>
				<tr>
					<th scope="col">Nom</th>
					<th scope="col">Description</th>
					<th scope="col">Comptes</th>
					<th scope="col">Créé le</th>
					<th scope="col">Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($roles as $role): ?>
					<?php
					$systeme = in_array((string) $role['nom'], $rolesSysteme, true);
					$nbUtilisateurs = (int) $role['nb_utilisateurs'];
					?>
					<tr>
						<td>
							<strong><?= e($role['nom']) ?></strong>
							<?php if ($systeme): ?>
								<span class="badge">système</span>
							<?php endif; ?>
						</td>
						<td>
							<?php if (($role['descri'] ?? '') !== ''): ?>
								<?= e($role['descri']) ?>
							<?php else: ?>
								<span class="muted">—</span>
							<?php endif; ?>
						</td>
						<td><?= $nbUtilisateurs ?></td>
						<td><?= e(formater_date((string) $role['date_creation'])) ?></td>
						<td class="table-actions">
							<a class="btn btn-secondary btn-small" href="/admin/roles/<?= (int) $role['id'] ?>/modifier">
								Modifier
							</a>

							<?php if ($systeme): ?>
								<span class="muted small">Protégé</span>
							<?php elseif ($nbUtilisateurs > 0): ?>
								<span class="muted small">Attribué</span>
							<?php else: ?>
								<form
									method="post"
									action="/admin/roles/<?= (int) $role['id'] ?>/supprimer"
									class="inline-form"
									data-confirm="Supprimer définitivement ce rôle ?"
								>
									<?= csrf_field() ?>
									<button type="submit" class="btn btn-danger btn-small">Supprimer</button>
								</form>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
<?php endif; ?>

<p class="notice">
	Un rôle personnalisé peut être attribué à un compte, mais seuls les rôles
	système <strong>utilisateur</strong>, <strong>gestionnaire</strong> et
	<strong>administrateur</strong> sont reconnus par les règles de droits.
</p>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>
