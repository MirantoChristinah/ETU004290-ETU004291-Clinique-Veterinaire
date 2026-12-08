<p class="breadcrumb"><a href="/animaux">Animaux</a> / Fiche</p>
<section class="page-heading"><div><p class="eyebrow">Fiche animal</p><h1><?= $e($animal['nom']) ?></h1><p>Propriétaire : <a href="/clients/<?= $e($animal['client_id']) ?>"><?= $e($animal['client_prenom'] . ' ' . $animal['client_nom']) ?></a></p></div>
<div class="actions"><a class="button" href="/animaux/<?= $e($animal['id']) ?>/modifier">Modifier</a>
<?php if ($isManager): ?>
<form method="post" action="/animaux/<?= $e($animal['id']) ?>/supprimer" data-confirm="Déplacer cet animal dans la corbeille ?"><input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>"><button class="button button-danger" type="submit">Supprimer</button></form>
<?php endif; ?>
</div></section>
<section class="panel definition-list"><dl>
	<dt>Espèce</dt><dd><?= $e($animal['espece']) ?></dd><dt>Race</dt><dd><?= $e($animal['race'] ?: 'Non renseignée') ?></dd>
	<dt>Date de naissance</dt><dd><?= $e($animal['date_naissance'] ?: 'Non renseignée') ?></dd>
	<dt>Sexe</dt><dd><?= $e($animal['sexe']) ?></dd><dt>Poids (kg)</dt><dd><?= $e($animal['poids_kg'] ?: 'Non renseigné') ?></dd>
	<dt>Notes</dt><dd><?= nl2br($e($animal['notes'] ?: 'Aucune')) ?></dd>
</dl></section>
