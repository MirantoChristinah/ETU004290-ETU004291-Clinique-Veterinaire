<p class="breadcrumb"><a href="/clients">Clients</a> / Formulaire</p>
<?php if ($errors): ?><div class="notice notice-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= $e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="panel form-grid" method="post" action="<?= !empty($client['id']) ? '/clients/' . $e($client['id']) : '/clients' ?>">
	<input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>">
	<label for="prenom">Prénom <span aria-hidden="true">*</span></label><input id="prenom" name="prenom" required maxlength="100" value="<?= $e($client['prenom']) ?>">
	<label for="nom">Nom <span aria-hidden="true">*</span></label><input id="nom" name="nom" required maxlength="100" value="<?= $e($client['nom']) ?>">
	<label for="telephone">Téléphone</label><input id="telephone" name="telephone" type="tel" maxlength="30" value="<?= $e($client['telephone']) ?>">
	<label for="email">E-mail</label><input id="email" name="email" type="email" maxlength="254" value="<?= $e($client['email']) ?>">
	<label for="adresse">Adresse</label><textarea id="adresse" name="adresse" maxlength="500" rows="3"><?= $e($client['adresse']) ?></textarea>
	<p class="form-actions"><a class="button button-secondary" href="/clients">Annuler</a><button class="button" type="submit">Enregistrer</button></p>
</form>
