<p class="breadcrumb"><a href="/clients">Clients</a> / Fiche</p>
<section class="page-heading">
	<div><p class="eyebrow">Fiche client</p><h1><?= $e($client['prenom'] . ' ' . $client['nom']) ?></h1></div>
	<div class="actions"><a class="button" href="/clients/<?= $e($client['id']) ?>/modifier">Modifier</a>
		<?php if ($isManager): ?>
		<form method="post" action="/clients/<?= $e($client['id']) ?>/supprimer" data-confirm="Déplacer ce client dans la corbeille ?">
			<input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>"><button class="button button-danger" type="submit">Supprimer</button>
		</form>
		<?php endif; ?>
	</div>
</section>
<section class="panel definition-list">
	<dl><dt>Téléphone</dt><dd><?= $e($client['telephone'] ?: 'Non renseigné') ?></dd>
		<dt>E-mail</dt><dd><?= $e($client['email'] ?: 'Non renseigné') ?></dd>
		<dt>Adresse</dt><dd><?= nl2br($e($client['adresse'] ?: 'Non renseignée')) ?></dd>
		<dt>Créé le</dt><dd><?= $e($client['date_creation']) ?></dd>
	</dl>
</section>
<section class="panel">
	<div class="section-title"><h2>Animaux (<?= $e($client['nombre_animaux']) ?>)</h2><a href="/animaux/new">Ajouter un animal</a></div>
	<?php if (!$client['animaux']): ?><p class="empty-state">Aucun animal associé à ce client.</p>
	<?php else: ?><ul class="simple-list"><?php foreach ($client['animaux'] as $animal): ?>
		<li><a href="/animaux/<?= $e($animal['id']) ?>"><?= $e($animal['nom']) ?></a> — <?= $e($animal['espece']) ?><?= $animal['race'] ? ' · ' . $e($animal['race']) : '' ?></li>
	<?php endforeach; ?></ul><?php endif; ?>
	<p><a href="/commandes?q=<?= rawurlencode($client['nom']) ?>">Commandes : <?= $e($client['nombre_commandes']) ?></a></p>
</section>
