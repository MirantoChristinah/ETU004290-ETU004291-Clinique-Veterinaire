<?php

/*
 * Amorçage de l'application : autoload, configuration, session,
 * helpers, services, routes et gestion des erreurs.
 */

$ds = DIRECTORY_SEPARATOR;

require __DIR__ . $ds . '..' . $ds . '..' . $ds . 'vendor' . $ds . 'autoload.php';

if (file_exists(__DIR__ . $ds . 'config.php') === false) {
	Flight::halt(
		500,
		'Fichier de configuration introuvable. Copiez app/config/config_sample.php vers app/config/config.php.'
	);
}

// FlightPHP : instance unique de l'application
$app = Flight::app();

// Configuration (retourne un tableau)
$config = require __DIR__ . $ds . 'config.php';
$GLOBALS['vetcare_config'] = $config;

/**********************************************
 *                  Session                   *
 **********************************************/
if (session_status() === PHP_SESSION_NONE) {
	$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
		|| (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;

	session_name('vetcare_session');
	session_set_cookie_params([
		'lifetime' => 0,
		'path' => '/',
		'domain' => '',
		'secure' => $https,
		'httponly' => true,
		'samesite' => 'Lax',
	]);

	ini_set('session.use_strict_mode', '1');
	ini_set('session.use_only_cookies', '1');

	session_start();
}

/**********************************************
 *              Helpers partagés              *
 **********************************************/
require_once __DIR__ . $ds . '..' . $ds . 'helpers' . $ds . 'html.php';
require_once __DIR__ . $ds . '..' . $ds . 'helpers' . $ds . 'flash.php';
require_once __DIR__ . $ds . '..' . $ds . 'helpers' . $ds . 'csrf.php';
require_once __DIR__ . $ds . '..' . $ds . 'helpers' . $ds . 'validation.php';
require_once __DIR__ . $ds . '..' . $ds . 'helpers' . $ds . 'auth.php';
require_once __DIR__ . $ds . '..' . $ds . 'helpers' . $ds . 'journal.php';
require_once __DIR__ . $ds . '..' . $ds . 'helpers' . $ds . 'config.php';
require_once __DIR__ . $ds . '..' . $ds . 'helpers' . $ds . 'mail.php';
require_once __DIR__ . $ds . '..' . $ds . 'helpers' . $ds . 'jwt.php';
require_once __DIR__ . $ds . '..' . $ds . 'helpers' . $ds . 'lang.php';

/**********************************************
 *                  Services                  *
 **********************************************/
require __DIR__ . $ds . 'services.php';

/**********************************************
 *        En-têtes de sécurité (toutes pages) *
 **********************************************/
$app->before('start', function () use ($app): void {
	(new app\middlewares\SecurityHeadersMiddleware($app))->before([]);
});

/**********************************************
 *                  Routes                    *
 **********************************************/
$router = $app->router();
require __DIR__ . $ds . 'routes.php';

/**********************************************
 *              Page introuvable              *
 **********************************************/
require_once __DIR__ . $ds . '..' . $ds . 'api' . $ds . 'Reponse.php';

$app->map('notFound', function () use ($app): void {
	$url = Flight::request()->url;
	if (is_string($url) && str_starts_with($url, '/api')) {
		Reponse::erreur('Route introuvable', 404);
		return;
	}

	http_response_code(404);
	$app->response()->status(404);
	$app->render('errors/404');
});

$app->map('error', function (Throwable $error) use ($app): void {
	$url = Flight::request()->url;
	if (is_string($url) && str_starts_with($url, '/api')) {
		Reponse::erreur('Erreur interne du serveur', 500);
		return;
	}

	throw $error;
});
