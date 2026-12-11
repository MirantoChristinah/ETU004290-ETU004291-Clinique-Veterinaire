<?php $editionClient = !empty($client['id']); ?>
<p class="breadcrumb"><a href="/clients">Clients</a> / <?= $editionClient ? 'Modifier ' . $e($client['prenom'] . ' ' . $client['nom']) : 'Nouveau client' ?></p>
<?php if ($errors): ?><div class="notice notice-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= $e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="clinic-form" method="post" action="<?= !empty($client['id']) ? '/clients/' . $e($client['id']) : '/clients' ?>">
	<input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>">
	<section class="clinic-form-section" aria-labelledby="coordonnees-client">
		<header class="clinic-form-section-heading">
			<h2 id="coordonnees-client">1. Coordonnées du client</h2>
		</header>
		<div class="clinic-form-grid clinic-form-grid-two">
			<div class="clinic-field">
				<label for="prenom">Prénom <span aria-hidden="true">*</span></label>
				<input id="prenom" name="prenom" required maxlength="100" autocomplete="given-name" value="<?= $e($client['prenom']) ?>">
				<?php if (isset($errors['prenom'])): ?><p class="field-error"><?= $e($errors['prenom']) ?></p><?php endif; ?>
			</div>
			<div class="clinic-field">
				<label for="nom">Nom <span aria-hidden="true">*</span></label>
				<input id="nom" name="nom" required maxlength="100" autocomplete="family-name" value="<?= $e($client['nom']) ?>">
				<?php if (isset($errors['nom'])): ?><p class="field-error"><?= $e($errors['nom']) ?></p><?php endif; ?>
			</div>
			<div class="clinic-field">
				<label for="telephone">Téléphone</label>
				<input id="telephone" name="telephone" type="tel" maxlength="30" autocomplete="tel" placeholder="034 12 456 78" value="<?= $e($client['telephone']) ?>">
				<?php if (isset($errors['telephone'])): ?><p class="field-error"><?= $e($errors['telephone']) ?></p><?php endif; ?>
			</div>
			<div class="clinic-field">
				<label for="email">Adresse e-mail</label>
				<input id="email" name="email" type="email" maxlength="254" autocomplete="email" placeholder="nom@exemple.mg" value="<?= $e($client['email']) ?>">
				<?php if (isset($errors['email'])): ?><p class="field-error"><?= $e($errors['email']) ?></p><?php endif; ?>
			</div>
			<div class="clinic-field clinic-field-full">
				<label for="adresse">Adresse</label>
				<input id="adresse" name="adresse" type="text" maxlength="500" autocomplete="street-address" placeholder="Lot, rue, quartier, ville" value="<?= $e($client['adresse']) ?>">
				<?php if (isset($errors['adresse'])): ?><p class="field-error"><?= $e($errors['adresse']) ?></p><?php endif; ?>
			</div>
		</div>
	</section>
	<footer class="clinic-form-actions">
		<a class="button button-secondary" href="<?= $editionClient ? '/clients/' . (int) $client['id'] : '/clients' ?>">Annuler</a>
		<button class="button" type="submit"><span aria-hidden="true"><?= icone_svg('sauvegarder') ?></span> Enregistrer le client</button>
	</footer>
</form>
