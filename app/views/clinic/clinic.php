<?php
$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$user = $user ?? (function_exists('utilisateur_connecte') ? (utilisateur_connecte() ?? []) : []);
$role = (string) ($user['role'] ?? '');
$isManager = in_array($role, ['gestionnaire', 'administrateur'], true);
$isAdmin = $role === 'administrateur';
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
$messages = function_exists('lire_flash') ? lire_flash() : [];
if (!empty($flash) && is_array($flash)) {
	$messages[] = $flash;
}
$nonceCsp = class_exists(\Flight::class) ? (string) \Flight::get('csp_nonce') : '';
?>
<!doctype html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= $e($pageTitle) ?> · VetCare</title>
	<link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="clinic-body">
	<header class="site-header clinic-header">
		<div class="container header-inner clinic-header-inner">
			<a class="logo brand" href="/accueil" aria-label="VetCare, accueil">
				<span aria-hidden="true">🐾</span> VetCare
			</a>
			<nav aria-label="Navigation principale" class="clinic-nav">
				<a href="/dashboard" <?= $view === 'dashboard' ? 'aria-current="page"' : '' ?>>Tableau de bord</a>
				<a href="/clients" <?= strpos((string) $view, 'client') === 0 ? 'aria-current="page"' : '' ?>>Clients</a>
				<a href="/animaux" <?= strpos((string) $view, 'animal') === 0 ? 'aria-current="page"' : '' ?>>Animaux</a>
				<a href="/commandes" <?= strpos((string) $view, 'order') === 0 ? 'aria-current="page"' : '' ?>>Commandes</a>
				<?php if ($isManager): ?>
					<a href="/historique" <?= $view === 'history' ? 'aria-current="page"' : '' ?>>Historique</a>
					<a href="/corbeille" <?= $view === 'trash' ? 'aria-current="page"' : '' ?>>Corbeille</a>
				<?php endif; ?>
			</nav>
			<div class="signed-in clinic-user">
				<span class="clinic-user-name">Connecté : <?= $e($user['nom_complet'] ?? '') ?> (<?= $e($role) ?>)</span>
				<form method="post" action="/deconnexion" class="inline-form">
					<?php if (function_exists('csrf_field')): ?>
						<?= csrf_field() ?>
					<?php else: ?>
						<input type="hidden" name="csrf_token" value="<?= $e($csrf ?? '') ?>">
					<?php endif; ?>
					<button type="submit" class="btn btn-secondary btn-small">Déconnexion</button>
				</form>
			</div>
		</div>
	</header>
	<main class="container main-content clinic-main">
		<?php foreach ($messages as $message): ?>
			<?php $type = in_array(($message['type'] ?? ''), ['success', 'error', 'info'], true) ? $message['type'] : 'info'; ?>
			<div class="notice notice-<?= $e($type) ?> alert alert-<?= $e($type) ?>" role="status"><?= $e($message['message'] ?? '') ?></div>
		<?php endforeach; ?>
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
			echo '<p class="notice notice-error alert alert-error" role="alert">Page introuvable.</p>';
		} else {
			require $viewFile;
		}
		?>
	</main>
	<footer class="site-footer clinic-footer"><div class="container">VetCare · Gestion vétérinaire.</div></footer>
	<script nonce="<?= $e($nonceCsp) ?>">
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
