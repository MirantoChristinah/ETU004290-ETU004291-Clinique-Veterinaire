<?php
$titre = 'Vérification de l’adresse e-mail';
require __DIR__ . '/../layouts/header.php';

$erreurs = $erreurs ?? [];
$valeurs = $valeurs ?? [];
$dernierJeton = $dernier_jeton ?? null;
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

<?php if (is_array($dernierJeton) && !empty($dernierJeton['jeton'])): ?>
	<section class="panel" aria-label="Jeton de vérification">
		<h2>Jeton de vérification (JWT)</h2>
		<p>Votre compte a été créé. Utilisez ce lien pour vérifier votre adresse e-mail :</p>
		<p><a class="btn btn-primary" href="<?= e((string) $dernierJeton['lien']) ?>">Vérifier mon adresse e-mail</a></p>
		<div class="field">
			<label for="jeton_verification">Jeton</label>
			<textarea id="jeton_verification" rows="4" readonly><?= e((string) $dernierJeton['jeton']) ?></textarea>
		</div>
		<?php if (!empty($dernierJeton['email'])): ?>
			<p class="muted">Adresse : <?= e((string) $dernierJeton['email']) ?></p>
		<?php endif; ?>
	</section>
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
