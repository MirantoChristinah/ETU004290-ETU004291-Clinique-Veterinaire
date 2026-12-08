<p class="breadcrumb"><a href="/animaux">Animaux</a> / Formulaire</p>
<section class="page-heading"><div><p class="eyebrow">Données médicales</p><h1><?= !empty($animal['id']) ? 'Modifier l’animal' : 'Nouvel animal' ?></h1></div></section>
<?php if (!$clients): ?><p class="notice notice-error">Créez d’abord un client avant d’enregistrer un animal.</p><?php endif; ?>
<?php if ($errors): ?><div class="notice notice-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= $e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="panel form-grid" method="post" action="<?= !empty($animal['id']) ? '/animaux/' . $e($animal['id']) : '/animaux' ?>">
	<input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>">
	<label for="client_id">Propriétaire <span aria-hidden="true">*</span></label><select id="client_id" name="client_id" required><option value="">Choisir un client</option><?php foreach ($clients as $client): ?><option value="<?= $e($client['id']) ?>" <?= (string) $animal['client_id'] === (string) $client['id'] ? 'selected' : '' ?>><?= $e($client['prenom'] . ' ' . $client['nom']) ?></option><?php endforeach; ?></select>
	<label for="nom">Nom <span aria-hidden="true">*</span></label><input id="nom" name="nom" required maxlength="100" value="<?= $e($animal['nom']) ?>">
	<label for="espece">Espèce <span aria-hidden="true">*</span></label><input id="espece" name="espece" required maxlength="100" value="<?= $e($animal['espece']) ?>">
	<label for="race">Race</label><input id="race" name="race" maxlength="100" value="<?= $e($animal['race']) ?>">
	<label for="date_naissance">Date de naissance</label><input id="date_naissance" name="date_naissance" type="date" max="<?= date('Y-m-d') ?>" value="<?= $e($animal['date_naissance']) ?>">
	<label for="sexe">Sexe</label><select id="sexe" name="sexe"><?php foreach (['inconnu' => 'Inconnu', 'male' => 'Mâle', 'femelle' => 'Femelle'] as $value => $label): ?><option value="<?= $e($value) ?>" <?= $animal['sexe'] === $value ? 'selected' : '' ?>><?= $e($label) ?></option><?php endforeach; ?></select>
	<label for="poids_kg">Poids (kg)</label><input id="poids_kg" name="poids_kg" type="number" step="0.01" min="0.01" value="<?= $e($animal['poids_kg']) ?>">
	<label for="notes">Notes</label><textarea id="notes" name="notes" rows="4"><?= $e($animal['notes']) ?></textarea>
	<p class="form-actions"><a class="button button-secondary" href="/animaux">Annuler</a><button class="button" type="submit" <?= !$clients ? 'disabled' : '' ?>>Enregistrer</button></p>
</form>
