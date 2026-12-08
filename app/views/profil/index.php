<?php
$titre = 'Mon profil';
require __DIR__ . '/../layouts/header.php';
?>

<div class="page-heading">
	<div>
		<p class="eyebrow">Compte</p>
		<h1>Mon profil</h1>
		<p class="muted">Modifiez vos informations personnelles et sécurisez votre compte.</p>
	</div>
	<a class="btn btn-secondary" href="/accueil">Retour à l’accueil</a>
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

<section class="panel" aria-labelledby="titre-informations">
	<div class="page-heading">
		<div>
			<h2 id="titre-informations">Informations personnelles</h2>
			<p class="muted">
				Le mot de passe actuel est demandé uniquement si vous modifiez
				l’adresse e-mail.
			</p>
		</div>
		<span class="badge badge-success"><?= e(libelle_role((string) $compte['role_nom'])) ?></span>
	</div>

	<form method="post" action="/profil" novalidate>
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
					autocomplete="name"
				>
				<p class="field-help">2 à 120 caractères.</p>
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
					autocomplete="email"
				>
				<p class="field-help">L’adresse doit être unique sur la plateforme.</p>
				<?php if (isset($erreurs['email'])): ?>
					<p class="field-error"><?= e($erreurs['email']) ?></p>
				<?php endif; ?>
			</div>
		</div>

		<div class="field">
			<label for="mot_de_passe_actuel_profil">Mot de passe actuel (si l’e-mail change)</label>
			<input
				type="password"
				id="mot_de_passe_actuel_profil"
				name="mot_de_passe_actuel_profil"
				autocomplete="current-password"
			>
			<p class="field-help">Obligatoire pour confirmer un changement d’adresse e-mail.</p>
			<?php if (isset($erreurs['mot_de_passe_actuel_profil'])): ?>
				<p class="field-error"><?= e($erreurs['mot_de_passe_actuel_profil']) ?></p>
			<?php endif; ?>
		</div>

		<div class="actions">
			<button type="submit" class="btn btn-primary">Enregistrer mes informations</button>
		</div>
	</form>

	<p class="muted meta">
		Compte créé le <?= e(formater_date((string) $compte['date_creation'])) ?>
		· Dernière modification le <?= e(formater_date((string) $compte['date_modification'])) ?>
	</p>
</section>

<section class="panel" aria-labelledby="titre-mot-de-passe">
	<div class="page-heading">
		<div>
			<h2 id="titre-mot-de-passe">Changer le mot de passe</h2>
			<p class="muted">
				Le mot de passe actuel est obligatoire. Le nouveau mot de passe doit
				contenir au moins 8 caractères.
			</p>
		</div>
	</div>

	<form method="post" action="/profil/mot-de-passe" novalidate>
		<?= csrf_field() ?>

		<div class="form-grid">
			<div class="field">
				<label for="mot_de_passe_actuel">Mot de passe actuel</label>
				<input
					type="password"
					id="mot_de_passe_actuel"
					name="mot_de_passe_actuel"
					autocomplete="current-password"
					required
				>
				<?php if (isset($erreurs['mot_de_passe_actuel'])): ?>
					<p class="field-error"><?= e($erreurs['mot_de_passe_actuel']) ?></p>
				<?php endif; ?>
			</div>

			<div class="field">
				<label for="nouveau_mot_de_passe">Nouveau mot de passe</label>
				<input
					type="password"
					id="nouveau_mot_de_passe"
					name="nouveau_mot_de_passe"
					autocomplete="new-password"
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
					autocomplete="new-password"
					minlength="8"
					maxlength="255"
					required
				>
				<?php if (isset($erreurs['confirmation'])): ?>
					<p class="field-error"><?= e($erreurs['confirmation']) ?></p>
				<?php endif; ?>
			</div>
		</div>

		<div class="actions">
			<button type="submit" class="btn btn-primary">Changer mon mot de passe</button>
		</div>
	</form>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
