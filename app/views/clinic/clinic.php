<?php
$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$user = $user ?? (function_exists('utilisateur_connecte') ? (utilisateur_connecte() ?? []) : []);
$role = (string) ($user['role'] ?? '');
$isManager = in_array($role, ['gestionnaire', 'administrateur'], true);
$isAdmin = $role === 'administrateur';
// Droits métier issus de la matrice :
// - utilisateur + gestionnaire peuvent créer/modifier clients, animaux, commandes ;
// - seul le gestionnaire peut supprimer ces fiches.
$canEditBusiness = in_array($role, ['utilisateur', 'gestionnaire'], true);
$canDeleteBusiness = $role === 'gestionnaire';
$canPurgeTrash = $role === 'administrateur';
$workspaceUser = $user;
$sectionActive = 'dashboard';
if (strpos((string) $view, 'client') === 0) {
	$sectionActive = 'clients';
} elseif (strpos((string) $view, 'animal') === 0) {
	$sectionActive = 'animals';
} elseif (strpos((string) $view, 'order') === 0) {
	$sectionActive = 'orders';
} elseif ($view === 'history' || $view === 'trash') {
	$sectionActive = $view;
}
$pageTitle = [
	'clients' => 'Clients',
	'animals' => 'Animaux',
	'orders' => 'Commandes',
	'history' => 'Historique',
	'trash' => 'Corbeille',
][$view] ?? 'Clinique vétérinaire';
switch ($view) {
	case 'client-detail':
		$pageTitle = trim((string) ($client['prenom'] ?? '') . ' ' . (string) ($client['nom'] ?? ''));
		break;
	case 'client-form':
		$pageTitle = !empty($client['id']) ? 'Modifier le client' : 'Ajouter un client';
		break;
	case 'animal-detail':
		$pageTitle = (string) ($animal['nom'] ?? 'Fiche animal');
		break;
	case 'animal-form':
		$pageTitle = !empty($animal['id']) ? 'Modifier l’animal' : 'Ajouter un animal';
		break;
	case 'order-detail':
		$pageTitle = 'Commande #' . (string) ($order['id'] ?? '');
		break;
	case 'order-form':
		$pageTitle = !empty($order['id']) ? 'Modifier la commande #' . (int) $order['id'] : 'Nouvelle commande';
		break;
}
$pageDescription = [
	'clients' => 'Répertoire des propriétaires et de leurs animaux.',
	'client-detail' => 'Coordonnées du propriétaire et animaux rattachés.',
	'client-form' => 'Enregistrez les coordonnées du propriétaire.',
	'animals' => 'Registre médical des animaux de la clinique.',
	'animal-detail' => 'Informations et suivi de l’animal.',
	'animal-form' => 'Rattachez un animal à son propriétaire.',
	'orders' => 'Suivi des commandes, règlements et actes de soins.',
	'order-detail' => 'Détail des articles et du règlement.',
	'order-form' => 'Enregistrez une commande et ses lignes.',
	'history' => 'Traçabilité des actions réalisées dans la clinique.',
	'trash' => 'Restaurez ou supprimez définitivement les éléments archivés.',
][$view] ?? 'Gestion de la clinique vétérinaire.';
$topAction = null;
if ($view === 'clients' && $canEditBusiness) {
	$topAction = ['href' => '/clients/new', 'label' => 'Ajouter un client', 'style' => 'btn-secondary'];
} elseif ($view === 'animals' && $canEditBusiness) {
	$topAction = ['href' => '/animaux/new', 'label' => 'Ajouter un animal', 'style' => 'btn-secondary'];
} elseif ($view === 'orders' && $canEditBusiness) {
	$topAction = ['href' => '/commandes/new', 'label' => 'Nouvelle commande', 'style' => 'btn-primary'];
} elseif ($view === 'client-form') {
	$topAction = ['href' => '/clients', 'label' => 'Retour aux clients', 'style' => 'btn-secondary', 'icon_svg' => 'fleche-gauche'];
} elseif ($view === 'animal-form') {
	$topAction = ['href' => '/animaux', 'label' => 'Retour aux animaux', 'style' => 'btn-secondary', 'icon_svg' => 'fleche-gauche'];
} elseif ($view === 'order-form') {
	$topAction = ['href' => '/commandes', 'label' => 'Retour aux commandes', 'style' => 'btn-secondary', 'icon_svg' => 'fleche-gauche'];
}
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
<body class="workspace-body">
	<main class="workspace-main">
		<div class="dashboard-shell">
			<?php require __DIR__ . '/../layouts/workspace-sidebar.php'; ?>
			<div class="dashboard-workspace">
				<header class="dashboard-topbar">
					<div>
						<h1><?= $e($pageTitle) ?></h1>
						<p><?= $e($pageDescription) ?></p>
					</div>
					<?php if ($topAction !== null): ?>
						<div class="dashboard-actions">
							<a class="btn <?= $e($topAction['style']) ?> btn-small" href="<?= $e($topAction['href']) ?>"><span aria-hidden="true"><?= icone_svg($topAction['icon_svg'] ?? 'ajouter') ?></span> <?= $e($topAction['label']) ?></a>
						</div>
					<?php endif; ?>
				</header>
				<div class="dashboard-content clinic-content">
					<?php
					$breadcrumbs = [];
					$isEditForm = ($view === 'client-form' && !empty($client['id']))
						|| ($view === 'animal-form' && !empty($animal['id']))
						|| ($view === 'order-form' && !empty($order['id']));
					$breadcrumbMap = [
						'client-detail' => [['label' => 'Clients', 'href' => '/clients'], ['label' => $pageTitle, 'href' => null]],
						'animal-detail' => [['label' => 'Animaux', 'href' => '/animaux'], ['label' => $pageTitle, 'href' => null]],
						'order-detail' => [['label' => 'Commandes', 'href' => '/commandes'], ['label' => $pageTitle, 'href' => null]],
					];
					if ($isEditForm) {
						$breadcrumbMap['client-form'] = [['label' => 'Clients', 'href' => '/clients'], ['label' => $pageTitle, 'href' => null]];
						$breadcrumbMap['animal-form'] = [['label' => 'Animaux', 'href' => '/animaux'], ['label' => $pageTitle, 'href' => null]];
						$breadcrumbMap['order-form'] = [['label' => 'Commandes', 'href' => '/commandes'], ['label' => $pageTitle, 'href' => null]];
					}
					$breadcrumbs = $breadcrumbMap[$view] ?? [];
					?>
					<?php if ($breadcrumbs !== []): ?>
						<nav class="breadcrumb" aria-label="Fil d’Ariane">
							<?php foreach ($breadcrumbs as $i => $crumb): ?>
								<?php if (!empty($crumb['href'])): ?>
									<a href="<?= $e($crumb['href']) ?>"><?= $e($crumb['label']) ?></a>
								<?php else: ?>
									<span aria-current="page"><?= $e($crumb['label']) ?></span>
								<?php endif; ?>
								<?php if ($i < count($breadcrumbs) - 1): ?><span class="breadcrumb-sep" aria-hidden="true">/</span><?php endif; ?>
							<?php endforeach; ?>
						</nav>
					<?php endif; ?>
					<?php foreach ($messages as $message): ?>
						<?php $type = in_array(($message['type'] ?? ''), ['success', 'error', 'info'], true) ? $message['type'] : 'info'; ?>
						<div class="notice notice-<?= $e($type) ?> alert alert-<?= $e($type) ?>" role="status"><?= $e($message['message'] ?? '') ?></div>
					<?php endforeach; ?>
					<?php
					$viewMap = [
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
				</div>
			</div>
		</div>
	</main>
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
		const especeSelect = document.querySelector('[data-espece-select]');
		const raceSelect = document.querySelector('[data-race-select]');
		if (especeSelect && raceSelect) {
			const filterRaces = () => {
				let selectedRaceStillVisible = false;
				for (const option of raceSelect.options) {
					if (option.value === '') continue;
					const matches = especeSelect.value !== '' && option.dataset.espece === especeSelect.value;
					option.hidden = !matches;
					option.disabled = !matches;
					if (matches && option.selected) selectedRaceStillVisible = true;
				}
				if (!selectedRaceStillVisible && raceSelect.value !== '') raceSelect.value = '';
			};
			especeSelect.addEventListener('change', filterRaces);
			filterRaces();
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
