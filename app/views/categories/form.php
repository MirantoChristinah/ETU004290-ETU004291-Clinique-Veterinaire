<?php
$estEdition = $categorie !== null;
$titre = $estEdition ? 'Modifier une catégorie' : 'Nouvelle catégorie';
require __DIR__ . '/../layouts/header.php';

$action = $estEdition ? '/categories/' . (int) $categorie['id'] : '/categories';
?>

<?php if ($estEdition): ?><p class="breadcrumb"><a href="/categories">Catégories</a> / Modifier</p><?php endif; ?>
<div class="page-heading">
	<div>
		<p class="eyebrow">Catalogue</p>
		<h1><?= e($titre) ?></h1>
		<p class="muted">
			<?= $estEdition
				? 'Modifiez le nom ou la description de la catégorie.'
				: 'Créez une catégorie pour regrouper des produits et services.' ?>
		</p>
	</div>
	<a class="btn btn-secondary" href="/categories">Retour à la liste</a>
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
	<form method="post" action="<?= e($action) ?>" novalidate data-ajax="true">
		<?= csrf_field() ?>

		<div class="field">
			<label for="nom">Nom de la catégorie</label>
			<input
				type="text"
				id="nom"
				name="nom"
				value="<?= e($valeurs['nom']) ?>"
				maxlength="100"
				required
				autofocus
			>
			<p class="field-help">2 à 100 caractères. Le nom doit être unique.</p>
			<?php if (isset($erreurs['nom'])): ?>
				<p class="field-error"><?= e($erreurs['nom']) ?></p>
			<?php endif; ?>
		</div>

		<div class="field">
			<label for="description">Description (facultative)</label>
			<textarea id="description" name="description" rows="5" maxlength="2000"><?= e($valeurs['description']) ?></textarea>
			<p class="field-help">2000 caractères maximum.</p>
			<?php if (isset($erreurs['description'])): ?>
				<p class="field-error"><?= e($erreurs['description']) ?></p>
			<?php endif; ?>
		</div>

		<div class="actions">
			<button type="submit" class="btn btn-primary">
				<?= $estEdition ? 'Enregistrer les modifications' : 'Créer la catégorie' ?>
			</button>
			<a class="btn btn-secondary" href="/categories">Annuler</a>
		</div>
	</form>

	<?php if ($estEdition): ?>
		<p class="muted meta">Créée le <?= e(formater_date((string) $categorie['date_creation'])) ?></p>
	<?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
