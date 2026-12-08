<?php
// Attention : layouts/header.php définit aussi une variable $role (rôle de
// l'utilisateur connecté). On conserve donc le rôle édité dans $roleEdite.
$roleEdite = $role;
$estEdition = $roleEdite !== null;
$estSysteme = $estEdition && in_array((string) $roleEdite['nom'], ['utilisateur', 'gestionnaire', 'administrateur'], true);
$titre = $estEdition ? 'Modifier un rôle' : 'Nouveau rôle';
require __DIR__ . '/../../layouts/header.php';

$action = $estEdition ? '/admin/roles/' . (int) $roleEdite['id'] : '/admin/roles';
?>

<div class="page-heading">
	<div>
		<p class="eyebrow">Administration</p>
		<h1><?= e($titre) ?></h1>
		<p class="muted">
			<?= $estSysteme
				? 'Ce rôle système est protégé : seul son libellé de description peut être modifié.'
				: 'Le nom doit être unique et composé de minuscules, chiffres, tirets ou underscores.' ?>
		</p>
	</div>
	<a class="btn btn-secondary" href="/admin/roles">Retour à la liste</a>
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

		<div class="field">
			<label for="nom">Nom du rôle</label>
			<input
				type="text"
				id="nom"
				name="nom"
				value="<?= e($valeurs['nom']) ?>"
				maxlength="50"
				pattern="[a-z0-9][a-z0-9_-]{2,49}"
				required
				<?= $estSysteme ? 'readonly' : '' ?>
			>
			<p class="field-help">3 à 50 caractères : minuscules, chiffres, tirets, underscores.</p>
			<?php if (isset($erreurs['nom'])): ?>
				<p class="field-error"><?= e($erreurs['nom']) ?></p>
			<?php endif; ?>
		</div>

		<div class="field">
			<label for="descri">Description (facultative)</label>
			<textarea id="descri" name="descri" rows="4" maxlength="255"><?= e($valeurs['descri']) ?></textarea>
			<p class="field-help">255 caractères maximum.</p>
			<?php if (isset($erreurs['descri'])): ?>
				<p class="field-error"><?= e($erreurs['descri']) ?></p>
			<?php endif; ?>
		</div>

		<div class="actions">
			<button type="submit" class="btn btn-primary">
				<?= $estEdition ? 'Enregistrer les modifications' : 'Créer le rôle' ?>
			</button>
			<a class="btn btn-secondary" href="/admin/roles">Annuler</a>
		</div>
	</form>

	<?php if ($estEdition): ?>
		<p class="muted meta">Créé le <?= e(formater_date((string) $roleEdite['date_creation'])) ?></p>
	<?php endif; ?>
</section>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>
