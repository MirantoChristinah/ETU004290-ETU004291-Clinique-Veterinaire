<?php
$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Connexion · Clinique vétérinaire</title>
	<link rel="stylesheet" href="/styles.css">
</head>
<body>
	<main class="container" style="max-width: 480px; padding-top: 3rem;">
		<section class="panel">
			<p class="eyebrow">Clinique vétérinaire</p>
			<h1>Connexion</h1>
			<p class="muted">Connectez-vous pour accéder à l'application.</p>

			<?php if (!empty($flash)): ?>
				<div class="notice notice-<?= $e($flash['type'] ?? 'info') ?>" role="status"><?= $e($flash['message'] ?? '') ?></div>
			<?php endif; ?>
			<?php if (!empty($error)): ?>
				<div class="notice notice-error" role="alert"><?= $e($error) ?></div>
			<?php endif; ?>

			<form class="form-grid" method="post" action="/login">
				<input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>">
				<label for="email">E-mail</label>
				<input id="email" name="email" type="email" required maxlength="254" value="<?= $e($email) ?>" autocomplete="username">
				<label for="mot_de_passe">Mot de passe</label>
				<input id="mot_de_passe" name="mot_de_passe" type="password" required autocomplete="current-password">
				<p class="form-actions">
					<button class="button" type="submit">Se connecter</button>
				</p>
			</form>

			<p class="muted" style="margin-top:1rem; font-size:0.9rem;">Compte par défaut (première utilisation) : <strong>admin@clinique.local</strong> / <strong>admin1234</strong></p>
		</section>
	</main>
</body>
</html>
