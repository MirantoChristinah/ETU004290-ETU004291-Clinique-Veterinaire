<?php
$titre = 'Mon profil';
$pageProfil = true;
require __DIR__ . '/../layouts/header.php';

$nomComplet = trim((string) $compte['nom_complet']);
preg_match_all('/(?:^|\s)(\p{L})/u', $nomComplet, $initialesTrouvees);
$initiales = strtoupper(implode('', array_slice($initialesTrouvees[1] ?? [], 0, 2)));
$roleGestion = in_array($role, ['gestionnaire', 'administrateur'], true);
$roleAdmin = $role === 'administrateur';
?>

<div class="profile-shell">
	<aside class="profile-sidebar">
		<a class="profile-brand" href="/accueil" aria-label="VetCare, accueil">
			<span aria-hidden="true">🐾</span>
			<span>VetCare<small>Clinique vétérinaire</small></span>
		</a>

		<nav class="profile-nav" aria-label="Navigation principale">
			<div class="profile-nav-section">
				<p class="profile-nav-heading">Gestion</p>
				<a class="profile-nav-link" href="/accueil"><span aria-hidden="true">▦</span> Tableau de bord</a>
				<?php if ($roleGestion): ?>
					<a class="profile-nav-link" href="/produits"><span aria-hidden="true">◇</span> Produits &amp; services</a>
					<a class="profile-nav-link" href="/categories"><span aria-hidden="true">▤</span> Catégories</a>
				<?php endif; ?>
			</div>

			<?php if ($roleAdmin): ?>
				<div class="profile-nav-section">
					<p class="profile-nav-heading">Administration</p>
					<a class="profile-nav-link" href="/admin/comptes"><span aria-hidden="true">♙</span> Utilisateurs</a>
					<a class="profile-nav-link" href="/admin/roles"><span aria-hidden="true">⚙</span> Gestion des rôles</a>
					<a class="profile-nav-link" href="/admin/journal"><span aria-hidden="true">▧</span> Journal d’activité</a>
				</div>
			<?php endif; ?>

			<div class="profile-nav-section">
				<p class="profile-nav-heading">Compte</p>
				<a class="profile-nav-link is-active" href="/profil" aria-current="page"><span aria-hidden="true">⚙</span> Profil &amp; paramètres</a>
			</div>
		</nav>

		<div class="profile-sidebar-account">
			<div class="profile-user-mini">
				<span class="profile-avatar profile-avatar-small" aria-hidden="true"><?= e($initiales !== '' ? $initiales : 'VC') ?></span>
				<span class="profile-user-label"><strong><?= e($nomComplet) ?></strong><small><?= e(libelle_role((string) $compte['role_nom'])) ?></small></span>
			</div>
			<form method="post" action="/deconnexion">
				<?= csrf_field() ?>
				<button type="submit" class="profile-logout"><span aria-hidden="true">⇥</span> Déconnexion</button>
			</form>
		</div>
	</aside>

	<div class="profile-workspace">
		<header class="profile-topbar">
			<div>
				<h1>Profil &amp; Paramètres</h1>
				<p>Gérez vos informations personnelles et la sécurité de votre compte.</p>
			</div>
			<div class="profile-top-actions">
				<?php if ($roleGestion): ?>
					<a class="btn btn-primary btn-small" href="/produits/nouveau"><span aria-hidden="true">＋</span> Nouveau produit</a>
				<?php endif; ?>
				<?php if ($roleAdmin): ?>
					<a class="btn btn-secondary btn-small" href="/admin/comptes/nouveau"><span aria-hidden="true">♙</span> Ajouter un compte</a>
				<?php endif; ?>
			</div>
		</header>

		<div class="profile-content">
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

			<section class="profile-summary" aria-label="Résumé du compte">
				<span class="profile-avatar" aria-hidden="true"><?= e($initiales !== '' ? $initiales : 'VC') ?></span>
				<div class="profile-summary-name">
					<h2><?= e($nomComplet) ?></h2>
					<p><?= e((string) $compte['email']) ?> <span class="badge badge-success"><?= e(libelle_role((string) $compte['role_nom'])) ?></span></p>
				</div>
				<p class="profile-since">Compte actif depuis le <?= e(formater_date((string) $compte['date_creation'])) ?></p>
			</section>

			<div class="profile-panels">
				<section class="panel profile-panel" aria-labelledby="titre-informations">
					<div class="profile-panel-heading">
						<h2 id="titre-informations">Informations personnelles</h2>
						<p>Modifiez votre nom complet et votre adresse e-mail.</p>
					</div>

					<form method="post" action="/profil" novalidate>
						<?= csrf_field() ?>
						<div class="field">
							<label for="nom_complet">Nom complet</label>
							<input type="text" id="nom_complet" name="nom_complet" value="<?= e($valeurs['nom_complet']) ?>" maxlength="120" required autocomplete="name">
							<p class="field-help">2 à 120 caractères.</p>
							<?php if (isset($erreurs['nom_complet'])): ?>
								<p class="field-error"><?= e($erreurs['nom_complet']) ?></p>
							<?php endif; ?>
						</div>

						<div class="field">
							<label for="email">Adresse e-mail</label>
							<input type="email" id="email" name="email" value="<?= e($valeurs['email']) ?>" maxlength="190" required autocomplete="email">
							<p class="field-help">L’adresse doit être unique sur la plateforme.</p>
							<?php if (isset($erreurs['email'])): ?>
								<p class="field-error"><?= e($erreurs['email']) ?></p>
							<?php endif; ?>
						</div>

						<div class="field">
							<label for="mot_de_passe_actuel_profil">Mot de passe actuel (si l’e-mail change)</label>
							<input type="password" id="mot_de_passe_actuel_profil" name="mot_de_passe_actuel_profil" autocomplete="current-password">
							<p class="field-help">Nécessaire uniquement pour confirmer un changement d’adresse e-mail.</p>
							<?php if (isset($erreurs['mot_de_passe_actuel_profil'])): ?>
								<p class="field-error"><?= e($erreurs['mot_de_passe_actuel_profil']) ?></p>
							<?php endif; ?>
						</div>

						<div class="actions">
							<button type="submit" class="btn btn-primary">Enregistrer le profil</button>
						</div>
					</form>
					<p class="profile-meta">Dernière modification : <?= e(formater_date((string) $compte['date_modification'])) ?></p>
				</section>

				<section class="panel profile-panel" aria-labelledby="titre-mot-de-passe">
					<div class="profile-panel-heading">
						<h2 id="titre-mot-de-passe">Sécurité &amp; mot de passe</h2>
						<p>La saisie du mot de passe actuel est requise pour toute modification.</p>
					</div>

					<form method="post" action="/profil/mot-de-passe" novalidate>
						<?= csrf_field() ?>
						<div class="field">
							<label for="mot_de_passe_actuel">Mot de passe actuel</label>
							<input type="password" id="mot_de_passe_actuel" name="mot_de_passe_actuel" autocomplete="current-password" required>
							<?php if (isset($erreurs['mot_de_passe_actuel'])): ?>
								<p class="field-error"><?= e($erreurs['mot_de_passe_actuel']) ?></p>
							<?php endif; ?>
						</div>

						<div class="field">
							<label for="nouveau_mot_de_passe">Nouveau mot de passe (8 caractères minimum)</label>
							<input type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" autocomplete="new-password" minlength="8" maxlength="255" required>
							<p class="field-help">8 à 255 caractères.</p>
							<?php if (isset($erreurs['nouveau_mot_de_passe'])): ?>
								<p class="field-error"><?= e($erreurs['nouveau_mot_de_passe']) ?></p>
							<?php endif; ?>
						</div>

						<div class="field">
							<label for="confirmation">Confirmer le nouveau mot de passe</label>
							<input type="password" id="confirmation" name="confirmation" autocomplete="new-password" minlength="8" maxlength="255" required>
							<?php if (isset($erreurs['confirmation'])): ?>
								<p class="field-error"><?= e($erreurs['confirmation']) ?></p>
							<?php endif; ?>
						</div>

						<div class="actions">
							<button type="submit" class="btn btn-primary">Mettre à jour le mot de passe</button>
						</div>
					</form>
				</section>
			</div>
		</div>
	</div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
