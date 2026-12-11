<?php
$titre = 'Mon profil';
$pageWorkspace = true;
require __DIR__ . '/../layouts/header.php';

$erreurs = $erreurs ?? [];

$nomComplet = trim((string) $compte['nom_complet']);
$initiales = mb_substr($nomComplet, 0, 1) . '.' . mb_substr($nomComplet, strpos($nomComplet, ' ') + 1, 1) . '.';
$roleGestion = in_array($role, ['gestionnaire', 'administrateur'], true);
$roleAdmin = $role === 'administrateur';
?>

<div class="profile-shell">
	<?php
	$workspaceUser = $compte;
	$sectionActive = 'profile';
	require __DIR__ . '/../layouts/workspace-sidebar.php';
	?>

	<div class="profile-workspace">
		<header class="profile-topbar">
			<div>
				<h1>Profil &amp; Paramètres</h1>
				<p>Gérez vos informations personnelles et la sécurité de votre compte.</p>
			</div>
			<div class="profile-top-actions">
				<?php if ($roleGestion): ?>
					<a class="btn btn-primary btn-small" href="/produits/nouveau"><span aria-hidden="true"><?= icone_svg('ajouter') ?></span> Nouveau produit</a>
				<?php endif; ?>
				<?php if ($roleAdmin): ?>
					<a class="btn btn-secondary btn-small" href="/admin/comptes/nouveau"><span aria-hidden="true"><?= icone_svg('ajouter') ?></span> Ajouter un compte</a>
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
					<p><?= e((string) $compte['email']) ?> <span class="badge badge-success"><?= e(libelle_role((string) $compte['role'])) ?></span></p>
				</div>
				<p class="profile-since">Compte actif depuis le <?= e(formater_date((string) $compte['date_creation'])) ?></p>
			</section>

			<div class="profile-panels">
				<section class="panel profile-panel" aria-labelledby="titre-informations">
					<div class="profile-panel-heading">
						<h2 id="titre-informations">Informations personnelles</h2>
						<p>Modifiez votre nom complet et votre adresse e-mail.</p>
					</div>

					<form method="post" action="/profil" novalidate data-ajax="true">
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
							<p class="field-help">L’adresse doit être unique sur la plateforme. Un changement doit être confirmé par un lien envoyé à la nouvelle adresse.</p>
							<?php if (!empty($emailEnAttente)): ?>
								<p class="field-help">Changement en attente : <strong><?= e($emailEnAttente) ?></strong> (l’ancienne adresse reste active jusqu’à confirmation).</p>
							<?php endif; ?>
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

				<section class="panel profile-panel" aria-labelledby="titre-preferences">
					<div class="profile-panel-heading">
						<h2 id="titre-preferences"><?= e(t('prefs.title')) ?></h2>
						<p><?= e(t('prefs.note')) ?></p>
					</div>

					<form method="post" action="/profil/preferences" novalidate>
						<?= csrf_field() ?>
						<div class="prefs-grid">
							<div class="pref-card field">
								<label for="langue"><?= e(t('prefs.language')) ?></label>
								<select id="langue" name="langue">
									<option value="fr" <?= ($preferences['langue'] ?? 'fr') === 'fr' ? 'selected' : '' ?>><?= e(t('lang.fr')) ?></option>
									<option value="en" <?= ($preferences['langue'] ?? 'fr') === 'en' ? 'selected' : '' ?>><?= e(t('lang.en')) ?></option>
								</select>
								<p class="field-help">Les libellés principaux du menu et des actions s’affichent dans la langue choisie.</p>
							</div>

							<div class="pref-card field">
								<label for="notifications_activees"><?= e(t('prefs.notifications')) ?></label>
								<select id="notifications_activees" name="notifications_activees">
									<option value="1" <?= (int) ($preferences['notifications_activees'] ?? 1) === 1 ? 'selected' : '' ?>><?= e(t('prefs.notifications_on')) ?></option>
									<option value="0" <?= (int) ($preferences['notifications_activees'] ?? 1) === 0 ? 'selected' : '' ?>><?= e(t('prefs.notifications_off')) ?></option>
								</select>
								<p class="field-help">Désactive l’affichage des alertes de notification sur le tableau de bord.</p>
							</div>
						</div>

						<div class="actions">
							<button type="submit" class="btn btn-primary"><?= e(t('action.save')) ?></button>
						</div>
					</form>
				</section>
			</div>
		</div>
	</div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
