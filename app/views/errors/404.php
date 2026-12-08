<?php
$titre = 'Page introuvable';
require __DIR__ . '/../layouts/header.php';
?>

<section class="panel error-page">
	<p class="error-code">404</p>
	<h1>Page introuvable</h1>
	<p>La page ou l’élément demandé n’existe pas ou a été supprimé.</p>
	<div class="actions">
		<a class="btn btn-primary" href="/accueil">Retour à l’accueil</a>
	</div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
