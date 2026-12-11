<?php $editionAnimal = !empty($animal['id']); ?>
<p class="breadcrumb"><a href="/animaux">Animaux</a> / <?= $editionAnimal ? 'Modifier ' . $e($animal['nom']) : 'Nouvel animal' ?></p>
<?php if (!$clients): ?><p class="notice notice-error">Créez d’abord un client avant d’enregistrer un animal.</p><?php endif; ?>
<?php if ($errors): ?><div class="notice notice-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= $e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="clinic-form" method="post" action="<?= !empty($animal['id']) ? '/animaux/' . $e($animal['id']) : '/animaux' ?>">
	<input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>">
	<section class="clinic-form-section" aria-labelledby="identite-animal">
		<header class="clinic-form-section-heading">
			<h2 id="identite-animal">1. Animal rattaché</h2>
			<p>Rattachez l’animal à son propriétaire dans le dossier clinique.</p>
		</header>
		<div class="clinic-form-grid clinic-form-grid-three">
			<div class="clinic-field">
				<label for="client_id">Propriétaire <span aria-hidden="true">*</span></label>
				<select id="client_id" name="client_id" required><option value="">Choisir un client</option><?php foreach ($clients as $client): ?><option value="<?= $e($client['id']) ?>" <?= (string) $animal['client_id'] === (string) $client['id'] ? 'selected' : '' ?>><?= $e($client['prenom'] . ' ' . $client['nom']) ?></option><?php endforeach; ?></select>
				<?php if (isset($errors['client_id'])): ?><p class="field-error"><?= $e($errors['client_id']) ?></p><?php endif; ?>
			</div>
			<div class="clinic-field">
				<label for="nom">Nom de l’animal <span aria-hidden="true">*</span></label>
				<input id="nom" name="nom" required maxlength="100" placeholder="Ex. Bobby" value="<?= $e($animal['nom']) ?>">
				<?php if (isset($errors['nom'])): ?><p class="field-error"><?= $e($errors['nom']) ?></p><?php endif; ?>
			</div>
			<div class="clinic-field">
				<label for="id_espece">Espèce <span aria-hidden="true">*</span></label>
				<select id="id_espece" name="id_espece" required data-espece-select>
					<option value="">Choisir une espèce</option>
					<?php foreach ($especes as $espece): ?>
						<option value="<?= $e($espece['id_espece']) ?>" <?= (string) $animal['id_espece'] === (string) $espece['id_espece'] ? 'selected' : '' ?>><?= $e($espece['nom']) ?></option>
					<?php endforeach; ?>
				</select>
				<?php if (isset($errors['id_espece'])): ?><p class="field-error"><?= $e($errors['id_espece']) ?></p><?php endif; ?>
			</div>
			<div class="clinic-field">
				<label for="id_race">Race</label>
				<select id="id_race" name="id_race" data-race-select>
					<option value="">Non renseignée</option>
					<?php foreach ($races as $race): ?>
						<option value="<?= $e($race['id_race']) ?>" data-espece="<?= $e($race['id_espece']) ?>" <?= (string) $animal['id_race'] === (string) $race['id_race'] ? 'selected' : '' ?>><?= $e($race['nom']) ?></option>
					<?php endforeach; ?>
				</select>
				<?php if (isset($errors['id_race'])): ?><p class="field-error"><?= $e($errors['id_race']) ?></p><?php endif; ?>
			</div>
			<div class="clinic-field">
				<label for="sexe">Sexe</label>
				<select id="sexe" name="sexe"><?php foreach (['inconnu' => 'Inconnu', 'male' => 'Mâle', 'femelle' => 'Femelle'] as $value => $label): ?><option value="<?= $e($value) ?>" <?= $animal['sexe'] === $value ? 'selected' : '' ?>><?= $e($label) ?></option><?php endforeach; ?></select>
			</div>
			<div class="clinic-field">
				<label for="date_naissance">Date de naissance</label>
				<input id="date_naissance" name="date_naissance" type="date" max="<?= date('Y-m-d') ?>" value="<?= $e($animal['date_naissance']) ?>">
				<?php if (isset($errors['date_naissance'])): ?><p class="field-error"><?= $e($errors['date_naissance']) ?></p><?php endif; ?>
			</div>
			<div class="clinic-field">
				<label for="poids_kg">Poids (kg)</label>
				<input id="poids_kg" name="poids_kg" type="number" step="0.01" min="0.01" inputmode="decimal" placeholder="Ex. 14,5" value="<?= $e($animal['poids_kg']) ?>">
				<?php if (isset($errors['poids_kg'])): ?><p class="field-error"><?= $e($errors['poids_kg']) ?></p><?php endif; ?>
			</div>
			<div class="clinic-field clinic-field-full">
				<label for="notes">Notes médicales</label>
				<textarea id="notes" name="notes" rows="4" placeholder="Allergies, antécédents ou rappels vaccinaux…"><?= $e($animal['notes']) ?></textarea>
				<?php if (isset($errors['notes'])): ?><p class="field-error"><?= $e($errors['notes']) ?></p><?php endif; ?>
			</div>
		</div>
	</section>
	<footer class="clinic-form-actions">
		<a class="button button-secondary" href="<?= $editionAnimal ? '/animaux/' . (int) $animal['id'] : '/animaux' ?>">Annuler</a>
		<button class="button" type="submit" <?= !$clients ? 'disabled' : '' ?>><span aria-hidden="true"><?= icone_svg('sauvegarder') ?></span> Enregistrer l’animal</button>
	</footer>
</form>
