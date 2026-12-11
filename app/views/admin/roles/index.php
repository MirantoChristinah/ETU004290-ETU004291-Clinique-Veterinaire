<?php
$titre = 'Gestion des rôles';
require __DIR__ . '/../../layouts/header.php';

$rolesSysteme = ['utilisateur', 'gestionnaire', 'administrateur'];
?>

<?php if ($roles === []): ?>
	<div class="empty-state">
		<p>Aucun rôle n’est enregistré.</p>
		<a class="btn btn-primary btn-small" href="/admin/roles/nouveau">Créer le premier rôle</a>
	</div>
<?php else: ?>
	<div class="admin-role-management-grid">
		<?php foreach ($roles as $role): ?>
			<?php
			$systeme = in_array((string) $role['nom'], $rolesSysteme, true);
			$nbUtilisateurs = (int) $role['nb_utilisateurs'];
			?>
			<article class="admin-managed-role">
				<header class="admin-managed-role-heading">
					<div>
						<p><?= $systeme ? 'Rôle système' : 'Rôle personnalisé' ?></p>
						<h2><?= e(libelle_role((string) $role['nom'])) ?></h2>
					</div>
					<span class="admin-role-card-count"><?= $nbUtilisateurs ?> <?= $nbUtilisateurs === 1 ? 'compte' : 'comptes' ?></span>
				</header>
				<p class="admin-managed-role-description">
					<?= ($role['descri'] ?? '') !== '' ? e($role['descri']) : 'Aucune description renseignée.' ?>
				</p>
				<footer class="admin-managed-role-footer">
					<span>Créé le <?= e(formater_date((string) $role['date_creation'])) ?></span>
					<div>
						<a class="admin-icon-action" href="/admin/roles/<?= (int) $role['id'] ?>/modifier" aria-label="Modifier le rôle <?= e($role['nom']) ?>" title="Modifier"><span aria-hidden="true"><?= icone_svg('modifier') ?></span></a>
						<?php if ($systeme): ?>
							<span class="admin-managed-role-protected">Protégé</span>
						<?php elseif ($nbUtilisateurs > 0): ?>
							<span class="admin-managed-role-protected">Attribué</span>
						<?php else: ?>
							<form method="post" action="/admin/roles/<?= (int) $role['id'] ?>/supprimer" data-confirm="Supprimer définitivement ce rôle ?">
								<?= csrf_field() ?>
								<button type="submit" class="admin-icon-action is-danger" aria-label="Supprimer le rôle <?= e($role['nom']) ?>" title="Supprimer"><span aria-hidden="true"><?= icone_svg('supprimer') ?></span></button>
							</form>
						<?php endif; ?>
					</div>
				</footer>
			</article>
		<?php endforeach; ?>
	</div>
<?php endif; ?>

<p class="notice admin-role-notice">
	Un rôle personnalisé peut être attribué à un compte, mais seuls les rôles
	système <strong>utilisateur</strong>, <strong>gestionnaire</strong> et
	<strong>administrateur</strong> sont reconnus par les règles de droits.
</p>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>
