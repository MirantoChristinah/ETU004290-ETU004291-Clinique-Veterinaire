<?php
$titre = 'Connexion';
$pageAuth = true;
require __DIR__ . '/../layouts/header.php';

$anciennes = $anciennes ?? [];
$erreurs = $erreurs ?? [];
?>

<div class="auth-shell">
	<section class="auth-branding" aria-label="Présentation de VetCare">
		<a class="auth-logo" href="/accueil"><span aria-hidden="true"><?= icone_svg('logo') ?></span> VetCare <small>Clinique vétérinaire</small></a>
		<div class="auth-brand-copy">
			<p class="auth-eyebrow">Votre clinique, en un seul espace</p>
			<h1>Gestion claire des soins, clients et commandes.</h1>
			<p>Accédez aux dossiers propriétaires et animaux, au catalogue de produits vétérinaires et au suivi des factures selon votre rôle.</p>
			<div class="auth-benefits" aria-label="Espaces disponibles">
				<div><strong>Utilisateur</strong><span>Saisie des commandes</span></div>
				<div><strong>Gestionnaire</strong><span>Suivi &amp; catalogue</span></div>
				<div><strong>Administrateur</strong><span>Comptes &amp; droits</span></div>
			</div>
		</div>
		<p class="auth-brand-note">Sessions sécurisées · Journal des actions actif</p>
	</section>
	<section class="auth-content" aria-labelledby="auth-title">
			<a href="/accueil">Retour à l'accueil</a>

		<div class="panel auth-card">
			<nav class="auth-tabs" aria-label="Accès au compte">
				<a href="/connexion" aria-current="page">Connexion</a>
				<a href="/inscription">Inscription</a>
			</nav>
			<h2 id="auth-title">Se connecter à VetCare</h2>
			<p class="auth-subtitle">Entrez vos identifiants professionnels.</p>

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

		<form method="post" action="/connexion" novalidate data-ajax="true">
			<?= csrf_field() ?>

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
				<div class="auth-label-row">
					<label for="mot_de_passe">Mot de passe</label>
					<a href="/mot-de-passe-oublie">Mot de passe oublié ?</a>
				</div>
				<div class="password-input">
					<input
						type="password"
						id="mot_de_passe"
						name="mot_de_passe"
						autocomplete="current-password"
						required
						aria-describedby="erreur-mot-de-passe"
					>
					<label class="password-toggle" for="afficher_mot_de_passe">
						<input
							type="checkbox"
							id="afficher_mot_de_passe"
							data-password-toggle="mot_de_passe"
							aria-controls="mot_de_passe"
						>
						<span data-password-toggle-label>Afficher</span>
					</label>
				</div>
				<?php if (isset($erreurs['mot_de_passe'])): ?>
					<p class="field-error" id="erreur-mot-de-passe"><?= e($erreurs['mot_de_passe']) ?></p>
				<?php endif; ?>
			</div>

			<button type="submit" class="btn btn-primary btn-block">Ouvrir ma session</button>
		</form>

		<p class="auth-security-note"><a href="/verifier-email">Adresse e-mail non vérifiée ? Recevoir un nouveau lien</a></p>

		<div class="auth-credentials">
			<h4>Identifiants de test</h4>
			<ul>
				<li><strong>Admin :</strong> admin@vetcare.test</li>
				<li><strong>Gestionnaire :</strong> gestion@vetcare.test</li>
				<li><strong>Utilisateur :</strong> utilisateur@vetcare.test</li>
			</ul>
			<p>Mot de passe : <strong>Admin1234!</strong> (pour tous les comptes de test)</p>
		</div>

		<p class="auth-security-note">Vos informations restent protégées et confidentielles.</p>
	</section>
	</div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
