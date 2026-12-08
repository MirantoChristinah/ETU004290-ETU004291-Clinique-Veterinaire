<?php
$titre = 'Réinitialiser le mot de passe';
require __DIR__ . '/../layouts/header.php';
?>

<div class="page-heading">
	<div>
		<p class="eyebrow">Compte</p>
		<h1>Réinitialisation du mot de passe</h1>
		<p class="muted">Un nouveau mot de passe doit contenir au moins 8 caractères.</p>
	</div>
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

<input type="hidden" name="jeton" value="<?= e($jeton) ?>">
<input type="hidden" name="email" value="<?= e($email) ?>">
<input type="hidden" name="utilisateur_id" value="<?= (int) ($utilisateur_id ?? 0) ?>">
<input type="hidden" name="jeton_id" value="<?= (int) ($jeton_id ?? 0) ?>">

<section class="panel">
	<form method="post" action="/reset-mot-de-passe-<?= e($email) ?>" novalidate>
		<?= csrf_field() ?>

		<div class="field">
			<label for="nouveau_mot_de_passe">Nouveau mot de passe</label>
			<input
				type="password"
				id="nouveau_mot_de_passe"
				name="nouveau_mot_de_passe"
				minlength="8"
				maxlength="255"
				required
			>
			<p class="field-help">8 à 255 caractères.</p>
			<?php if (isset($erreurs['nouveau_mot_de_passe'])): ?>
				<p class="field-error"><?= e($erreurs['nouveau_mot_de_passe']) ?></p>
			<?php endif; ?>
		</div>

		<div class="field">
			<label for="confirmation">Confirmation du nouveau mot de passe</label>
			<input
				type="password"
				id="confirmation"
				name="confirmation"
				minlength="8"
				maxlength="255"
				required
			>
			<p class="field-help">8 à 255 caractères.</p>
			<?php if (isset($erreurs['confirmation'])): ?>
				<p class="field-error"><?= e($erreurs['confirmation']) ?></p>
			<?php endif; ?>
		</div>

		<div class="actions">
			<button type="submit" class="btn btn-primary">Définir mon mot de passe</button>
			<a class="btn btn-secondary" href="/mot-de-passe-oublie">Retour</a>
		</div>
	</form>

	<p class="muted meta">
		Ce lien est valable 1 heure et ne peut être utilisé qu'une seule fois.
	</p>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>