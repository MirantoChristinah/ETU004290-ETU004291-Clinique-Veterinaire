<?php
$titre = 'Inscription';
$pageAuth = true;
require __DIR__ . '/../layouts/header.php';

$anciennes = $anciennes ?? [];
$erreurs = $erreurs ?? [];
?>

<div class="auth-shell">
	<section class="auth-branding" aria-label="Présentation de VetCare">
		<a class="auth-logo" href="/accueil"><span aria-hidden="true">🐾</span> VetCare <small>Clinique vétérinaire</small></a>
		<div class="auth-brand-copy">
			<p class="auth-eyebrow">Rejoignez votre clinique</p>
			<h1>Un espace simple pour mieux prendre soin.</h1>
			<p>Retrouvez les informations essentielles de la clinique dans un espace sécurisé, pensé pour faciliter le suivi au quotidien.</p>
			<div class="auth-benefits" aria-label="Fonctionnalités">
				<div><strong>Suivi</strong><span>Clients &amp; animaux</span></div>
				<div><strong>Catalogue</strong><span>Produits vétérinaires</span></div>
				<div><strong>Gestion</strong><span>Commandes &amp; factures</span></div>
			</div>
		</div>
		<p class="auth-brand-note">Compte créé avec le rôle utilisateur</p>
	</section>

	<section class="auth-content" aria-labelledby="auth-title">
		<div class="panel auth-card auth-card-signup">
			<nav class="auth-tabs" aria-label="Accès au compte">
				<a href="/connexion">Connexion</a>
				<a href="/inscription" aria-current="page">Inscription</a>
			</nav>
			<h2 id="auth-title">Créer votre compte</h2>
			<p class="auth-subtitle">Quelques informations pour commencer.</p>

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

		<form method="post" action="/inscription" novalidate data-ajax="true">
			<?= csrf_field() ?>

			<div class="field">
				<label for="nom_complet">Nom complet</label>
				<input
					type="text"
					id="nom_complet"
					name="nom_complet"
					value="<?= e(ancienne_valeur($anciennes, 'nom_complet')) ?>"
					autocomplete="name"
					maxlength="120"
					required
					aria-describedby="erreur-nom-complet"
				>
				<?php if (isset($erreurs['nom_complet'])): ?>
					<p class="field-error" id="erreur-nom-complet"><?= e($erreurs['nom_complet']) ?></p>
				<?php endif; ?>
			</div>

			<div class="field">
				<label for="email">Adresse e-mail</label>
				<input
					type="email"
					id="email"
					name="email"
					value="<?= e(ancienne_valeur($anciennes, 'email')) ?>"
					autocomplete="email"
					maxlength="190"
					required
					aria-describedby="erreur-email"
				>
				<?php if (isset($erreurs['email'])): ?>
					<p class="field-error" id="erreur-email"><?= e($erreurs['email']) ?></p>
				<?php endif; ?>
			</div>

			<div class="field">
				<label for="mot_de_passe">Mot de passe</label>
				<input
					type="password"
					id="mot_de_passe"
					name="mot_de_passe"
					autocomplete="new-password"
					minlength="8"
					required
					aria-describedby="aide-mot-de-passe erreur-mot-de-passe"
				>
				<p class="field-help" id="aide-mot-de-passe">8 caractères minimum.</p>
				<?php if (isset($erreurs['mot_de_passe'])): ?>
					<p class="field-error" id="erreur-mot-de-passe"><?= e($erreurs['mot_de_passe']) ?></p>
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
					required
					aria-describedby="erreur-confirmation"
				>
				<?php if (isset($erreurs['confirmation'])): ?>
					<p class="field-error" id="erreur-confirmation"><?= e($erreurs['confirmation']) ?></p>
				<?php endif; ?>
			</div>

			<button type="submit" class="btn btn-primary btn-block">Créer mon compte</button>
		</form>

		<p class="auth-security-note">Déjà inscrit ? <a href="/connexion">Se connecter</a></p>
	</section>
	</div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
