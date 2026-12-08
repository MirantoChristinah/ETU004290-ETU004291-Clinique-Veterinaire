<?php
$titre = 'Connexion';
require __DIR__ . '/../layouts/header.php';
?>

<div class="auth-layout">
	<section class="panel auth-card">
		<h1>Connexion</h1>
		<p class="muted">Accédez à votre espace VetCare.</p>

		<form method="post" action="/connexion" novalidate>
			<?= csrf_field() ?>

			<div class="field">
				<label for="email">Adresse e-mail</label>
				<input
					type="email"
					id="email"
					name="email"
					autocomplete="email"
					maxlength="190"
					required
				>
			</div>

			<div class="field">
				<label for="mot_de_passe">Mot de passe</label>
				<input
					type="password"
					id="mot_de_passe"
					name="mot_de_passe"
					autocomplete="current-password"
					required
				>
			</div>

			<button type="submit" class="btn btn-primary btn-block">Se connecter</button>
		</form>

		<p class="form-footer">
			Pas encore de compte ? <a href="/inscription">Créer un compte</a>
		</p>
	</section>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
