<p class="breadcrumb"><a href="/commandes">Commandes</a> / Nouvelle commande</p>
<section class="page-heading"><div><p class="eyebrow">Ventes et actes</p><h1>Nouvelle commande</h1></div></section>
<?php if (!$clients): ?><p class="notice notice-error">Créez d’abord un client pour enregistrer une commande.</p><?php endif; ?>
<?php if (!$products): ?><p class="notice notice-error">Aucun produit ou service actif n’est disponible dans le catalogue.</p><?php endif; ?>
<?php if ($errors): ?><div class="notice notice-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= $e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="panel form-grid" method="post" action="/commandes">
	<input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>">
	<label for="client_id">Client <span aria-hidden="true">*</span></label><select id="client_id" name="client_id" required data-client-select><option value="">Choisir un client</option><?php foreach ($clients as $client): ?><option value="<?= $e($client['id']) ?>" <?= (string) $order['client_id'] === (string) $client['id'] ? 'selected' : '' ?>><?= $e($client['prenom'] . ' ' . $client['nom']) ?></option><?php endforeach; ?></select>
	<label for="animal_id">Animal</label><select id="animal_id" name="animal_id" data-animal-select><option value="">Aucun animal</option><?php foreach ($animals as $animal): ?><option value="<?= $e($animal['id']) ?>" data-client="<?= $e($animal['client_id']) ?>" <?= (string) $order['animal_id'] === (string) $animal['id'] ? 'selected' : '' ?>><?= $e($animal['nom']) ?></option><?php endforeach; ?></select>
	<label for="statut">Statut</label><select id="statut" name="statut"><?php foreach (['en_attente' => 'En attente', 'payee' => 'Payée', 'annulee' => 'Annulée'] as $value => $label): ?><option value="<?= $e($value) ?>" <?= $order['statut'] === $value ? 'selected' : '' ?>><?= $e($label) ?></option><?php endforeach; ?></select>
	<label>Articles <span aria-hidden="true">*</span></label>
	<?php $formLines = $order['lignes'] ?: [['produit_id' => '', 'quantite' => 1]]; ?>
	<div class="order-lines" data-order-lines><?php foreach ($formLines as $formLine): ?><div class="order-line">
		<select name="produit_id[]" aria-label="Produit ou service"><option value="">Choisir un article</option><?php foreach ($products as $product): ?><option value="<?= $e($product['id']) ?>" <?= (string) $formLine['produit_id'] === (string) $product['id'] ? 'selected' : '' ?>><?= $e($product['nom']) ?> — <?= $e(number_format((int) $product['prix_unitaire'], 0, ',', ' ')) ?></option><?php endforeach; ?></select>
		<input name="quantite[]" type="number" min="1" step="1" value="<?= $e($formLine['quantite']) ?>" aria-label="Quantité">
	</div><?php endforeach; ?></div>
	<button class="button button-secondary" type="button" data-add-order-line>Ajouter une ligne</button>
	<template id="order-line-template"><div class="order-line">
		<select name="produit_id[]" aria-label="Produit ou service"><option value="">Choisir un article</option><?php foreach ($products as $product): ?><option value="<?= $e($product['id']) ?>"><?= $e($product['nom']) ?> — <?= $e(number_format((int) $product['prix_unitaire'], 0, ',', ' ')) ?></option><?php endforeach; ?></select>
		<input name="quantite[]" type="number" min="1" step="1" value="1" aria-label="Quantité">
	</div></template>
	<label for="notes">Notes</label><textarea id="notes" name="notes" rows="3"><?= $e($order['notes']) ?></textarea>
	<p class="form-actions"><a class="button button-secondary" href="/commandes">Annuler</a><button class="button" type="submit" <?= !$clients || !$products ? 'disabled' : '' ?>>Enregistrer la commande</button></p>
</form>
