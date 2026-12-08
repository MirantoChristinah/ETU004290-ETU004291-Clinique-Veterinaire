<?php

/**
 * Routeur pour le serveur PHP intégré.
 *
 * Lancement :
 *   php -S localhost:8000 -t public public/router.php
 *
 * Les fichiers statiques existants (CSS, JS, images) sont servis directement ;
 * toutes les autres requêtes passent par public/index.php.
 */

$chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$chemin = is_string($chemin) ? $chemin : '/';

if ($chemin !== '/') {
	$fichier = realpath(__DIR__ . $chemin);

	if (
		$fichier !== false
		&& strpos($fichier, __DIR__ . DIRECTORY_SEPARATOR) === 0
		&& is_file($fichier)
	) {
		return false;
	}
}

require __DIR__ . '/index.php';
