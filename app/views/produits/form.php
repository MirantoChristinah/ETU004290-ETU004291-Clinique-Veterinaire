<?php
$estEdition = $produit !== null;
$titre = $estEdition ? 'Modifier un produit ou service' : 'Nouveau produit ou service';
require __DIR__ . '/../layouts/header.php';

$action = $estEdition ? '/produits/' . (int) $produit['id'] : '/produits';
?>

<?php if ($estEdition): ?><p class="breadcrumb"><a href="/produits">Produits &amp; Services</a> / Modifier</p><?php endif; ?>
<div class="page-heading">
	<div>
		<p class="eyebrow">Catalogue</p>
		<h1><?= e($titre) ?></h1>
		<p class="muted">
			Un produit possède un stock obligatoire. Un service n’a pas de stock.
			Les prix sont des montants entiers en Ariary.
		</p>
	</div>
	<a class="btn btn-secondary" href="<?= $estEdition ? '/produits/' . (int) $produit['id'] : '/produits' ?>">
		Retour
	</a>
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

<section class="panel">
	<form method="post" action="<?= e($action) ?>" novalidate data-ajax="true" data-produit-form>
		<?= csrf_field() ?>

		<div class="form-grid">
			<div class="field">
				<label for="nom">Nom</label>
				<input
					type="text"
					id="nom"
					name="nom"
					value="<?= e($valeurs['nom']) ?>"
					maxlength="150"
					required
					autofocus
				>
				<p class="field-help">2 à 150 caractères.</p>
				<?php if (isset($erreurs['nom'])): ?>
					<p class="field-error"><?= e($erreurs['nom']) ?></p>
				<?php endif; ?>
			</div>

			<div class="field">
				<label for="type">Type</label>
				<select id="type" name="type" required>
					<option value="produit" <?= $valeurs['type'] === 'produit' ? 'selected' : '' ?>>Produit</option>
					<option value="service" <?= $valeurs['type'] === 'service' ? 'selected' : '' ?>>Service</option>
				</select>
				<p class="field-help">Le type détermine si un stock est demandé.</p>
				<?php if (isset($erreurs['type'])): ?>
					<p class="field-error"><?= e($erreurs['type']) ?></p>
				<?php endif; ?>
			</div>

			<div class="field">
				<label for="categorie_id">Catégorie (facultative)</label>
				<select id="categorie_id" name="categorie_id">
					<option value="">Sans catégorie</option>
					<?php foreach ($categories as $categorie): ?>
						<option
							value="<?= (int) $categorie['id'] ?>"
							<?= $valeurs['categorie_id'] === (string) $categorie['id'] ? 'selected' : '' ?>
						>
							<?= e($categorie['nom']) ?>
						</option>
					<?php endforeach; ?>
				</select>
				<?php if ($categories === []): ?>
					<p class="field-help">
						Aucune catégorie disponible.
						<a href="/categories/nouvelle">Créer une catégorie</a>.
					</p>
				<?php endif; ?>
				<?php if (isset($erreurs['categorie_id'])): ?>
					<p class="field-error"><?= e($erreurs['categorie_id']) ?></p>
				<?php endif; ?>
			</div>

			<div class="field">
				<label for="prix_unitaire">Prix unitaire (Ariary)</label>
				<input
					type="number"
					id="prix_unitaire"
					name="prix_unitaire"
					value="<?= e($valeurs['prix_unitaire']) ?>"
					min="0"
					max="2000000000"
					step="1"
					inputmode="numeric"
					required
				>
				<p class="field-help">Montant entier, sans décimale.</p>
				<?php if (isset($erreurs['prix_unitaire'])): ?>
					<p class="field-error"><?= e($erreurs['prix_unitaire']) ?></p>
				<?php endif; ?>
			</div>

			<div class="field" data-stock-field>
				<label for="quantite_stock">Quantité en stock</label>
				<input
					type="number"
					id="quantite_stock"
					name="quantite_stock"
					value="<?= e($valeurs['quantite_stock']) ?>"
					min="0"
					max="1000000000"
					step="1"
					inputmode="numeric"
				>
				<p class="field-help">Obligatoire pour un produit. Ignoré pour un service.</p>
				<?php if (isset($erreurs['quantite_stock'])): ?>
					<p class="field-error"><?= e($erreurs['quantite_stock']) ?></p>
				<?php endif; ?>
			</div>
		</div>

		<div class="field">
			<label for="description">Description (facultative)</label>
			<textarea id="description" name="description" rows="5" maxlength="2000"><?= e($valeurs['description']) ?></textarea>
			<p class="field-help">2000 caractères maximum.</p>
			<?php if (isset($erreurs['description'])): ?>
				<p class="field-error"><?= e($erreurs['description']) ?></p>
			<?php endif; ?>
		</div>

		<div class="field">
			<label class="checkbox-label">
				<input
					type="checkbox"
					name="est_actif"
					value="1"
					<?= $valeurs['est_actif'] === '1' ? 'checked' : '' ?>
				>
				Élément actif et visible dans le catalogue public
			</label>
			<?php if (isset($erreurs['est_actif'])): ?>
				<p class="field-error"><?= e($erreurs['est_actif']) ?></p>
			<?php endif; ?>
		</div>

		<div class="actions">
			<button type="submit" class="btn btn-primary">
				<?= $estEdition ? 'Enregistrer les modifications' : 'Créer le produit ou service' ?>
			</button>
			<a class="btn btn-secondary" href="/produits">Annuler</a>
		</div>
	</form>

	<?php if ($estEdition): ?>
		<p class="muted meta">
			Créé le <?= e(formater_date((string) $produit['date_creation'])) ?>
			· Modifié le <?= e(formater_date((string) $produit['date_modification'])) ?>
		</p>
	<?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
