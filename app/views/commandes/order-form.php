<?php $isEdition = !empty($order['id']); ?>
<p class="breadcrumb"><a href="/commandes">Commandes</a> / <?= $isEdition ? 'Modifier #' . (int) $order['id'] : 'Nouvelle commande' ?></p>
<?php if (!$clients): ?><p class="notice notice-error">Créez d’abord un client pour enregistrer une commande.</p><?php endif; ?>
<?php if (!$products): ?><p class="notice notice-error">Aucun produit ou service actif n’est disponible dans le catalogue.</p><?php endif; ?>
<?php if ($errors): ?><div class="notice notice-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= $e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="clinic-form clinic-order-form" method="post" action="<?= $isEdition ? '/commandes/' . (int) $order['id'] . '/modifier' : '/commandes' ?>">
	<input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>">
	<section class="clinic-form-section" aria-labelledby="commande-client">
		<header class="clinic-form-section-heading"><h2 id="commande-client">1. Client et animal</h2></header>
		<div class="clinic-form-grid clinic-form-grid-two">
			<div class="clinic-field">
				<label for="client_id">Client <span aria-hidden="true">*</span></label>
				<select id="client_id" name="client_id" required data-client-select><option value="">Choisir un client</option><?php foreach ($clients as $client): ?><option value="<?= $e($client['id']) ?>" <?= (string) $order['client_id'] === (string) $client['id'] ? 'selected' : '' ?>><?= $e($client['prenom'] . ' ' . $client['nom']) ?></option><?php endforeach; ?></select>
				<?php if (isset($errors['client_id'])): ?><p class="field-error"><?= $e($errors['client_id']) ?></p><?php endif; ?>
			</div>
			<div class="clinic-field">
				<label for="animal_id">Animal</label>
				<select id="animal_id" name="animal_id" data-animal-select><option value="">Aucun animal</option><?php foreach ($animals as $animal): ?><option value="<?= $e($animal['id']) ?>" data-client="<?= $e($animal['client_id']) ?>" <?= (string) $order['animal_id'] === (string) $animal['id'] ? 'selected' : '' ?>><?= $e($animal['nom']) ?></option><?php endforeach; ?></select>
				<?php if (isset($errors['animal_id'])): ?><p class="field-error"><?= $e($errors['animal_id']) ?></p><?php endif; ?>
			</div>
			<div class="clinic-field">
				<label for="statut">Statut</label>
				<?php if ($role === 'gestionnaire'): ?>
					<select id="statut" name="statut"><?php foreach (\app\models\CommandeModel::STATUTS as $value => $label): ?><option value="<?= $e($value) ?>" <?= $order['statut'] === $value ? 'selected' : '' ?>><?= $e($label) ?></option><?php endforeach; ?></select>
				<?php else: ?>
					<p class="field-help">Statut actuel : <strong><?= $e(libelle_statut_commande((string) $order['statut'])) ?></strong>. Seul un gestionnaire peut le modifier.</p>
					<input type="hidden" name="statut" value="<?= $e((string) $order['statut']) ?>">
				<?php endif; ?>
				<?php if (isset($errors['statut'])): ?><p class="field-error"><?= $e($errors['statut']) ?></p><?php endif; ?>
			</div>
		</div>
	</section>
	<section class="clinic-form-section" aria-labelledby="commande-articles">
		<header class="clinic-form-section-heading">
			<h2 id="commande-articles">2. Articles de la commande</h2>
			<p>Ajoutez les produits ou services et indiquez les quantités.</p>
		</header>
		<?php $formLines = $order['lignes'] ?: [['produit_id' => '', 'quantite' => 1]]; ?>
		<div class="order-lines" data-order-lines><?php foreach ($formLines as $formLine): ?><div class="order-line">
			<label><span>Produit ou service</span><select name="produit_id[]" aria-label="Produit ou service"><option value="">Choisir un article</option><?php foreach ($products as $product): ?><option value="<?= $e($product['id']) ?>" <?= (string) $formLine['produit_id'] === (string) $product['id'] ? 'selected' : '' ?>><?= $e($product['nom']) ?> — <?= $e(number_format((int) $product['prix_unitaire'], 0, ',', ' ')) ?> Ar</option><?php endforeach; ?></select></label>
			<label><span>Quantité</span><input name="quantite[]" type="number" min="1" step="1" value="<?= $e($formLine['quantite']) ?>" aria-label="Quantité"></label>
		</div><?php endforeach; ?></div>
		<?php if (isset($errors['lignes'])): ?><p class="field-error"><?= $e($errors['lignes']) ?></p><?php endif; ?>
		<button class="button button-secondary order-add-line" type="button" data-add-order-line><span aria-hidden="true"><?= icone_svg('ajouter') ?></span> Ajouter une ligne</button>
		<template id="order-line-template"><div class="order-line">
			<label><span>Produit ou service</span><select name="produit_id[]" aria-label="Produit ou service"><option value="">Choisir un article</option><?php foreach ($products as $product): ?><option value="<?= $e($product['id']) ?>"><?= $e($product['nom']) ?> — <?= e(number_format((int) $product['prix_unitaire'], 0, ',', ' ')) ?> Ar</option><?php endforeach; ?></select></label>
			<label><span>Quantité</span><input name="quantite[]" type="number" min="1" step="1" value="1" aria-label="Quantité"></label>
		</div></template>
		<div class="clinic-field order-notes">
			<label for="notes">Notes complémentaires</label>
			<textarea id="notes" name="notes" rows="3" placeholder="Précisions utiles sur la commande…"><?= $e($order['notes']) ?></textarea>
		</div>
	</section>
	<footer class="clinic-form-actions">
		<a class="button button-secondary" href="<?= $isEdition ? '/commandes/' . (int) $order['id'] : '/commandes' ?>">Annuler</a>
		<button class="button" type="submit" <?= !$clients || !$products ? 'disabled' : '' ?>><span aria-hidden="true"><?= icone_svg('sauvegarder') ?></span> <?= $isEdition ? 'Enregistrer les modifications' : 'Enregistrer la commande' ?></button>
	</footer>
</form>
