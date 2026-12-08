<?php
$estEdition = $compte !== null;
$titre = $estEdition ? 'Modifier un compte' : 'Nouveau compte';
require __DIR__ . '/../../layouts/header.php';

$action = $estEdition ? '/admin/comptes/' . (int) $compte['id'] : '/admin/comptes';
?>

<div class="page-heading">
	<div>
		<p class="eyebrow">Administration</p>
		<h1><?= e($titre) ?></h1>
		<p class="muted">
			<?= $estEdition
				? 'Modifiez les informations du compte. Laissez le mot de passe vide pour le conserver.'
				: 'Le mot de passe est obligatoire à la création du compte.' ?>
		</p>
	</div>
	<a class="btn btn-secondary" href="/admin/comptes">Retour à la liste</a>
</div>

<?php if ($erreurs !== []): ?>
	<div class="alert alert-error" role="alert">
		<strong>Veuillez corriger les champs suivants :</strong>
		<ul>
			<?php foreach ($erreurs as $message): ?>
				<li><?= e($message) ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
<?php endif; ?>

<section class="panel">
	<form method="post" action="<?= e($action) ?>" novalidate>
		<?= csrf_field() ?>

		<div class="form-grid">
			<div class="field">
				<label for="nom_complet">Nom complet</label>
				<input
					type="text"
					id="nom_complet"
					name="nom_complet"
					value="<?= e($valeurs['nom_complet']) ?>"
					maxlength="120"
					required
				>
				<?php if (isset($erreurs['nom_complet'])): ?>
					<p class="field-error"><?= e($erreurs['nom_complet']) ?></p>
				<?php endif; ?>
			</div>

			<div class="field">
				<label for="email">Adresse e-mail</label>
				<input
					type="email"
					id="email"
					name="email"
					value="<?= e($valeurs['email']) ?>"
					maxlength="190"
					required
				>
				<?php if (isset($erreurs['email'])): ?>
					<p class="field-error"><?= e($erreurs['email']) ?></p>
				<?php endif; ?>
			</div>

			<div class="field">
				<label for="role_id">Rôle</label>
				<select id="role_id" name="role_id" required>
					<option value="">— Choisir un rôle —</option>
					<?php foreach ($roles as $role): ?>
						<option
							value="<?= (int) $role['id'] ?>"
							<?= (int) $valeurs['role_id'] === (int) $role['id'] ? 'selected' : '' ?>
						>
							<?= e(libelle_role((string) $role['nom'])) ?>
						</option>
					<?php endforeach; ?>
				</select>
				<?php if (isset($erreurs['role_id'])): ?>
					<p class="field-error"><?= e($erreurs['role_id']) ?></p>
				<?php endif; ?>
			</div>

			<div class="field">
				<label class="checkbox-label" for="est_actif">
					<input
						type="checkbox"
						id="est_actif"
						name="est_actif"
						value="1"
						<?= (string) $valeurs['est_actif'] === '1' ? 'checked' : '' ?>
					>
					Compte actif
				</label>
				<?php if (isset($erreurs['est_actif'])): ?>
					<p class="field-error"><?= e($erreurs['est_actif']) ?></p>
				<?php endif; ?>
			</div>

			<div class="field">
				<label for="mot_de_passe">
					Mot de passe <?= $estEdition ? '(facultatif)' : '' ?>
				</label>
				<input
					type="password"
					id="mot_de_passe"
					name="mot_de_passe"
					autocomplete="new-password"
					minlength="8"
					<?= $estEdition ? '' : 'required' ?>
				>
				<p class="field-help">
					<?= $estEdition
						? 'Laisser vide pour ne pas changer le mot de passe.'
						: '8 caractères minimum.' ?>
				</p>
				<?php if (isset($erreurs['mot_de_passe'])): ?>
					<p class="field-error"><?= e($erreurs['mot_de_passe']) ?></p>
				<?php endif; ?>
			</div>

			<div class="field">
				<label for="confirmation">Confirmer le mot de passe</label>
				<input
					type="password"
					id="confirmation"
					name="confirmation"
					autocomplete="new-password"
					minlength="8"
					<?= $estEdition ? '' : 'required' ?>
				>
				<?php if (isset($erreurs['confirmation'])): ?>
					<p class="field-error"><?= e($erreurs['confirmation']) ?></p>
				<?php endif; ?>
			</div>
		</div>

		<?php if ($estEdition && (int) $compte['id'] === (int) (utilisateur_connecte()['id'] ?? 0)): ?>
			<p class="notice">
				Vous modifiez votre propre compte : il est impossible de le désactiver
				ou de retirer votre rôle administrateur.
			</p>
		<?php endif; ?>

		<div class="actions">
			<button type="submit" class="btn btn-primary">
				<?= $estEdition ? 'Enregistrer les modifications' : 'Créer le compte' ?>
			</button>
			<a class="btn btn-secondary" href="/admin/comptes">Annuler</a>
		</div>
	</form>

	<?php if ($estEdition): ?>
		<p class="muted meta">
			Créé le <?= e(formater_date((string) $compte['date_creation'])) ?>
			· Dernière modification le <?= e(formater_date((string) $compte['date_modification'])) ?>
		</p>
	<?php endif; ?>
</section>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>
