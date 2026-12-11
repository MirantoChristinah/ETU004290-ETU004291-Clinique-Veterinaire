<?php
/**
 * Gabarit : en-tête et menu selon le rôle.
 *
 * Variables attendues : $titre (facultative).
 */
$utilisateur = utilisateur_connecte();
$role = $utilisateur['role'] ?? null;
$titrePage = $titre ?? 'VetCare';
$pageAuth = $pageAuth ?? false;
$pageWorkspaceCustom = $pageWorkspace ?? false;
$workspaceAuto = $utilisateur !== null && !$pageAuth && !$pageWorkspaceCustom;
$pageWorkspace = $pageWorkspaceCustom || $workspaceAuto;
$workspacePath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$sectionActive = $sectionActive ?? 'dashboard';

if (str_starts_with($workspacePath, '/clients')) {
	$sectionActive = 'clients';
} elseif (str_starts_with($workspacePath, '/animaux')) {
	$sectionActive = 'animals';
} elseif (str_starts_with($workspacePath, '/commandes')) {
	$sectionActive = 'orders';
} elseif (str_starts_with($workspacePath, '/produits') || str_starts_with($workspacePath, '/produit/')) {
	$sectionActive = 'products';
} elseif (str_starts_with($workspacePath, '/categories')) {
	$sectionActive = 'categories';
} elseif (str_starts_with($workspacePath, '/admin/comptes')) {
	$sectionActive = 'admin-users';
} elseif (str_starts_with($workspacePath, '/admin/roles')) {
	$sectionActive = 'admin-roles';
} elseif (str_starts_with($workspacePath, '/admin/journal')) {
	$sectionActive = 'admin-journal';
} elseif (str_starts_with($workspacePath, '/historique')) {
	$sectionActive = 'history';
} elseif (str_starts_with($workspacePath, '/corbeille')) {
	$sectionActive = 'trash';
} elseif (str_starts_with($workspacePath, '/profil')) {
	$sectionActive = 'profile';
} elseif (in_array($workspacePath, ['/accueil', '/dashboard'], true)) {
	$sectionActive = 'dashboard';
}

$workspaceTopAction = null;
if ($workspacePath === '/clients' && in_array($role, ['utilisateur', 'gestionnaire'], true)) {
	$workspaceTopAction = ['href' => '/clients/new', 'label' => 'Ajouter un client'];
} elseif ($workspacePath === '/animaux' && in_array($role, ['utilisateur', 'gestionnaire'], true)) {
	$workspaceTopAction = ['href' => '/animaux/new', 'label' => 'Ajouter un animal'];
} elseif ($workspacePath === '/commandes' && in_array($role, ['utilisateur', 'gestionnaire'], true)) {
	$workspaceTopAction = ['href' => '/commandes/new', 'label' => 'Nouvelle commande'];
} elseif ($workspacePath === '/produits' && $role === 'gestionnaire') {
	$workspaceTopAction = ['href' => '/produits/nouveau', 'label' => 'Nouveau produit / service'];
} elseif ($workspacePath === '/categories' && $role === 'gestionnaire') {
	$workspaceTopAction = ['href' => '/categories/nouvelle', 'label' => 'Nouvelle catégorie'];
} elseif ($workspacePath === '/admin/comptes' && $role === 'administrateur') {
	$workspaceTopAction = ['href' => '/admin/comptes/nouveau', 'label' => 'Ajouter un compte'];
} elseif ($workspacePath === '/admin/roles' && $role === 'administrateur') {
	$workspaceTopAction = ['href' => '/admin/roles/nouveau', 'label' => 'Nouveau rôle'];
}
$messages = lire_flash();
$typesAutorises = ['success', 'error', 'info'];
$nonceCsp = (string) Flight::get('csp_nonce');
?>
<!doctype html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e($titrePage) ?> — VetCare</title>
	<link rel="stylesheet" href="/assets/css/app.css">
	<script src="/assets/js/app.js" nonce="<?= e($nonceCsp) ?>" defer></script>
</head>
<body class="<?= $pageAuth ? 'auth-body' : ($pageWorkspace ? 'workspace-body' : '') ?>">
<a class="skip-link" href="#contenu">Aller au contenu principal</a>

<?php if ($workspaceAuto): ?>
<div class="auto-workspace-shell">
	<?php
	$workspaceUser = $utilisateur;
	require __DIR__ . '/workspace-sidebar.php';
	?>
	<div class="auto-workspace-area">
		<header class="dashboard-topbar">
			<div>
				<h1><?= e($titrePage) ?></h1>
				<p>Espace de gestion VetCare</p>
			</div>
			<?php if ($workspaceTopAction !== null): ?>
				<div class="dashboard-actions">
					<a class="btn btn-primary btn-small" href="<?= e($workspaceTopAction['href']) ?>"><span aria-hidden="true"><?= icone_svg('ajouter') ?></span> <?= e($workspaceTopAction['label']) ?></a>
				</div>
			<?php endif; ?>
		</header>
<?php endif; ?>

<?php if (!$pageAuth && !$pageWorkspace): ?>
<header class="site-header">
	<div class="container header-inner">
		<a class="logo" href="/accueil" aria-label="VetCare, accueil">
			<span aria-hidden="true"><?= icone_svg('logo') ?></span> VetCare
		</a>

		<?php require __DIR__ . '/menu.php'; ?>
	</div>
</header>
<?php endif; ?>

<main id="contenu" class="<?= $pageAuth ? 'auth-main' : ($workspaceAuto ? 'auto-workspace-main' : ($pageWorkspace ? 'workspace-main' : 'container main-content')) ?>">
	<?php foreach ($messages as $message): ?>
		<?php
		$type = in_array(($message['type'] ?? ''), $typesAutorises, true)
			? $message['type']
			: 'info';
		?>
		<div class="alert alert-<?= e($type) ?>" role="status">
			<?= e($message['message'] ?? '') ?>
		</div>
	<?php endforeach; ?>
