<?php

use app\controllers\ApiExampleController;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * Routes historiques du squelette FlightPHP, conservées.
 * Les routes de l'application sont chargées par module plus bas.
 *
 * @var Router $router
 * @var Engine $app
 */

// La racine ouvre l'accueil public ou le tableau de bord connecté.
$router->get('/', function () use ($app): void {
	$app->redirect('/accueil');
});

$router->group('', function (Router $router) use ($app): void {
	// Détail d'un produit : utilise maintenant la table « produits ».
	$router->get('/produit/@id', function ($id) use ($app) {
		$controller = new ApiExampleController(Flight::app());
		$produit = $controller->getById($id);

		if ($produit === null) {
			http_response_code(404);
			$app->response()->status(404);
			$app->render('errors/404');
			return;
		}

		$app->render('produit', ['produit' => $produit]);
	});

	// Démonstration conservée (avec échappement du paramètre).
	$router->get('/hello-world/@name', function ($name) {
		echo '<h1>Hello world! Oh hey ' . e($name) . '!</h1>';
	});

	// API publique des produits (conservée).
	$router->get('/api/produits', [ApiExampleController::class, 'getAll']);

	// API des comptes : conservée mais protégée (données personnelles).
	$middlewaresAdmin = [
		AuthMiddleware::class,
		new RoleMiddleware($app, ['administrateur']),
	];

	$router->group('/api/users', function (Router $router): void {
		$router->get('', [ApiExampleController::class, 'getUsers']);
		$router->get('/@id:[0-9]+', [ApiExampleController::class, 'getUser']);
		$router->post('/@id:[0-9]+', [ApiExampleController::class, 'updateUser']);
	}, $middlewaresAdmin);
}, [SecurityHeadersMiddleware::class]);

// Routes de l'application, chargées par module.
foreach (['accueil', 'auth', 'catalogue', 'profil', 'admin', 'journal'] as $module) {
	require __DIR__ . DIRECTORY_SEPARATOR . 'routes' . DIRECTORY_SEPARATOR . $module . '.php';
}
