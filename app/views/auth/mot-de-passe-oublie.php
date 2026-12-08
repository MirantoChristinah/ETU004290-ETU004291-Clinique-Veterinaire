<?php
$titre = 'Mot de passe oublié';
require __DIR__ . '/../layouts/header.php';
?>

<div class="page-heading">
	<div>
		<p class="eyebrow">Compte</p>
		<h1>Mot de passe oublié</h1>
		<p class="muted">Entrez votre adresse e-mail pour recevoir un lien de réinitialisation.</p>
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

<section class="panel">
	<form method="post" action="/mot-de-passe-oublie" novalidate>
		<?= csrf_field() ?>

		<div class="field">
			<label for="email">Adresse e-mail</label>
			<input
				type="email"
				id="email"
				name="email"
				value="<?= e($valeurs['email'] ?? '') ?>"
				maxlength="190"
				required
				autocomplete="email"
			>
			<p class="field-help">Nous vous enverrons un lien pour réinitialiser votre mot de passe.</p>
			<?php if (isset($erreurs['email'])): ?>
				<p class="field-error"><?= e($erreurs['email']) ?></p>
			<?php endif; ?>
		</div>

		<div class="actions">
			<button type="submit" class="btn btn-primary">Envoyer le lien</button>
			<a class="btn btn-secondary" href="/connexion">Retour à la connexion</a>
		</div>
	</form>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>