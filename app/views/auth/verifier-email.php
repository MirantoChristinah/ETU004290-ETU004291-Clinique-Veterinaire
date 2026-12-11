<?php
$titre = 'Vérification de l’adresse e-mail';
require __DIR__ . '/../layouts/header.php';

$erreurs = $erreurs ?? [];
$valeurs = $valeurs ?? [];
?>

<div class="page-heading">
	<div>
		<p class="eyebrow">Compte</p>
		<h1>Vérification de l’adresse e-mail</h1>
		<p class="muted">Confirmez votre adresse pour activer toutes les fonctions de votre compte.</p>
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
	<p>Un lien de vérification est envoyé à l’inscription et lors d’un changement d’adresse. Si vous n’avez pas reçu ce lien (ou s’il a expiré), saisissez votre adresse pour en recevoir un nouveau.</p>
	<form method="post" action="/verifier-email" novalidate>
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
			<p class="field-help">Le message affiché est identique que le compte existe ou non.</p>
		</div>

		<div class="actions">
			<button type="submit" class="btn btn-primary">Renvoyer le lien</button>
			<a class="btn btn-secondary" href="/connexion">Retour à la connexion</a>
		</div>
	</form>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
