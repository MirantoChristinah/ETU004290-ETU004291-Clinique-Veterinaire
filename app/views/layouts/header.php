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
$pageWorkspace = $pageWorkspace ?? false;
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

<?php if (!$pageAuth && !$pageWorkspace): ?>
<header class="site-header">
	<div class="container header-inner">
		<a class="logo" href="/accueil" aria-label="VetCare, accueil">
			<span aria-hidden="true">🐾</span> VetCare
		</a>

		<?php require __DIR__ . '/menu.php'; ?>
	</div>
</header>
<?php endif; ?>

<main id="contenu" class="<?= $pageAuth ? 'auth-main' : ($pageWorkspace ? 'workspace-main' : 'container main-content') ?>">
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
