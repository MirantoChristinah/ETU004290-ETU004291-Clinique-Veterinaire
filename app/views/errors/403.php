<?php
$titre = 'Accès refusé';
require __DIR__ . '/../layouts/header.php';
?>

<section class="panel error-page">
	<p class="error-code">403</p>
	<h1>Accès refusé</h1>
	<p>Vous n’avez pas les droits nécessaires pour consulter cette page.</p>
	<div class="actions">
		<a class="btn btn-primary" href="/accueil">Retour à l’accueil</a>
	</div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
