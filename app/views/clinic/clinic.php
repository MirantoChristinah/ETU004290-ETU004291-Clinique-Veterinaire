<?php
$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$isManager = in_array($user['role'], ['gestionnaire', 'administrateur'], true);
$pageTitle = [
	'dashboard' => 'Tableau de bord',
	'clients' => 'Clients',
	'client-detail' => 'Fiche client',
	'client-form' => 'Formulaire client',
	'animals' => 'Animaux',
	'animal-detail' => 'Fiche animal',
	'animal-form' => 'Formulaire animal',
	'orders' => 'Commandes',
	'order-detail' => 'Détail commande',
	'order-form' => 'Nouvelle commande',
	'history' => 'Historique',
	'trash' => 'Corbeille',
][$view] ?? 'Clinique vétérinaire';
?>
<!doctype html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= $e($pageTitle) ?> · Clinique vétérinaire</title>
	<link rel="stylesheet" href="/styles.css">
</head>
<body>
	<header class="site-header">
		<div class="container header-content">
			<a class="brand" href="/">Clinique vétérinaire</a>
			<nav aria-label="Navigation principale">
				<a href="/" <?= $view === 'dashboard' ? 'aria-current="page"' : '' ?>>Accueil</a>
				<a href="/clients" <?= strpos($view, 'client') === 0 ? 'aria-current="page"' : '' ?>>Clients</a>
				<a href="/animaux" <?= strpos($view, 'animal') === 0 ? 'aria-current="page"' : '' ?>>Animaux</a>
				<a href="/commandes" <?= strpos($view, 'order') === 0 ? 'aria-current="page"' : '' ?>>Commandes</a>
				<?php if ($isManager): ?>
					<a href="/historique" <?= $view === 'history' ? 'aria-current="page"' : '' ?>>Historique</a>
					<a href="/corbeille" <?= $view === 'trash' ? 'aria-current="page"' : '' ?>>Corbeille</a>
				<?php endif; ?>
			</nav>
			<div class="signed-in">
				<span>Connecté : <?= $e($user['nom_complet']) ?> (<?= $e($user['role']) ?>)</span>
				<form method="post" action="/logout" style="display:inline; margin-left: .75rem;">
					<input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>">
					<button type="submit" class="button button-secondary" style="padding: .25rem .6rem; font-size: .9rem;">Déconnexion</button>
				</form>
			</div>
		</div>
	</header>
	<main class="container">
		<?php if ($flash): ?>
			<div class="notice notice-<?= $e($flash['type']) ?>" role="status"><?= $e($flash['message']) ?></div>
		<?php endif; ?>
		<?php
		$viewMap = [
			'dashboard' => __DIR__ . '/../dashboard/dashboard.php',
			'clients' => __DIR__ . '/../clients/clients.php',
			'client-detail' => __DIR__ . '/../clients/client-detail.php',
			'client-form' => __DIR__ . '/../clients/client-form.php',
			'animals' => __DIR__ . '/../animaux/animals.php',
			'animal-detail' => __DIR__ . '/../animaux/animal-detail.php',
			'animal-form' => __DIR__ . '/../animaux/animal-form.php',
			'orders' => __DIR__ . '/../commandes/orders.php',
			'order-detail' => __DIR__ . '/../commandes/order-detail.php',
			'order-form' => __DIR__ . '/../commandes/order-form.php',
			'history' => __DIR__ . '/../history/history.php',
			'trash' => __DIR__ . '/../trash/trash.php',
		];
		$viewFile = $viewMap[$view] ?? null;
		if ($viewFile === null || !is_file($viewFile)) {
			echo '<p class="notice notice-error" role="alert">Page introuvable.</p>';
		} else {
			require $viewFile;
		}
		?>
	</main>
	<footer class="container">Gestion vétérinaire · Les données sont enregistrées dans la base de la clinique.</footer>
	<script nonce="<?= $e(Flight::get('csp_nonce')) ?>">
		document.querySelectorAll('[data-confirm]').forEach((form) => {
			form.addEventListener('submit', (event) => {
				if (!window.confirm(form.dataset.confirm)) event.preventDefault();
			});
		});
		const clientSelect = document.querySelector('[data-client-select]');
		const animalSelect = document.querySelector('[data-animal-select]');
		if (clientSelect && animalSelect) {
			const filterAnimals = () => {
				for (const option of animalSelect.options) {
					option.hidden = option.value !== '' && option.dataset.client !== clientSelect.value;
				}
				if (animalSelect.selectedOptions[0]?.hidden) animalSelect.value = '';
			};
			clientSelect.addEventListener('change', filterAnimals);
			filterAnimals();
		}
		const addLine = document.querySelector('[data-add-order-line]');
		const lineTemplate = document.querySelector('#order-line-template');
		if (addLine && lineTemplate) {
			addLine.addEventListener('click', () => {
				document.querySelector('[data-order-lines]').append(lineTemplate.content.cloneNode(true));
			});
		}
		document.querySelectorAll('[data-percent]').forEach((bar) => {
			bar.style.height = `${bar.dataset.percent}%`;
		});
	</script>
</body>
</html>
