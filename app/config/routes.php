<?php

use app\controllers\ApiExampleController;
use app\controllers\AccueilController;
use app\controllers\ClinicController;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\SessionAuthMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

// La racine renvoie toujours vers la page de connexion.
// Une fois connecté, /connexion redirige vers l'espace correspondant au rôle.
$router->get('/', function () use ($app): void {
	$app->redirect('/connexion');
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

// Compatibilité : ancienne URL mal orthographiée.
$router->get('/dasboard', function () use ($app): void {
	$app->redirect('/dashboard');
});

// Tableau de bord : indicateurs et graphique réservés aux gestionnaires et
// administrateurs (un utilisateur standard n'y a pas accès).
$router->group('', function (Router $router): void {
	$router->get('/dashboard', [AccueilController::class, 'dashboard']);
}, [
	SecurityHeadersMiddleware::class,
	AuthMiddleware::class,
	new RoleMiddleware($app, ['gestionnaire', 'administrateur']),
]);

// Routes protégées (accès réservé aux utilisateurs connectés).
$router->group('', function (Router $router) use ($app): void {
	$router->get('/clients', fn() => (new ClinicController($app))->clients());
	$router->get('/clients/new', fn() => (new ClinicController($app))->clientForm());
	$router->post('/clients', fn() => (new ClinicController($app))->saveClient());
	$router->get('/clients/@id:[0-9]+', fn($id) => (new ClinicController($app))->clientDetail($id));
	$router->get('/clients/@id:[0-9]+/modifier', fn($id) => (new ClinicController($app))->clientForm($id));
	$router->post('/clients/@id:[0-9]+', fn($id) => (new ClinicController($app))->saveClient($id));
	$router->post('/clients/@id:[0-9]+/supprimer', fn($id) => (new ClinicController($app))->deleteClient($id));

	$router->get('/animaux', fn() => (new ClinicController($app))->animals());
	$router->get('/animaux/new', fn() => (new ClinicController($app))->animalForm());
	$router->post('/animaux', fn() => (new ClinicController($app))->saveAnimal());
	$router->get('/animaux/@id:[0-9]+', fn($id) => (new ClinicController($app))->animalDetail($id));
	$router->get('/animaux/@id:[0-9]+/modifier', fn($id) => (new ClinicController($app))->animalForm($id));
	$router->post('/animaux/@id:[0-9]+', fn($id) => (new ClinicController($app))->saveAnimal($id));
	$router->post('/animaux/@id:[0-9]+/supprimer', fn($id) => (new ClinicController($app))->deleteAnimal($id));

	$router->get('/commandes', fn() => (new ClinicController($app))->orders());
	$router->get('/commandes/new', fn() => (new ClinicController($app))->orderForm());
	$router->post('/commandes', fn() => (new ClinicController($app))->saveOrder());
	$router->get('/commandes/@id:[0-9]+/modifier', fn($id) => (new ClinicController($app))->orderForm($id));
	$router->post('/commandes/@id:[0-9]+', fn($id) => (new ClinicController($app))->saveOrder($id));
	$router->get('/commandes/@id:[0-9]+', fn($id) => (new ClinicController($app))->orderDetail($id));
	$router->get('/commandes/@id:[0-9]+/modifier', fn($id) => (new ClinicController($app))->orderForm($id));
	$router->post('/commandes/@id:[0-9]+/modifier', fn($id) => (new ClinicController($app))->saveOrder($id));
	$router->post('/commandes/@id:[0-9]+/statut', fn($id) => (new ClinicController($app))->changeOrderStatus($id));
	$router->post('/commandes/@id:[0-9]+/supprimer', fn($id) => (new ClinicController($app))->deleteOrder($id));

	$router->get('/historique', fn() => (new ClinicController($app))->history());
	$router->get('/corbeille', fn() => (new ClinicController($app))->trash());
	$router->post('/corbeille/@type/@id:[0-9]+/restaurer', fn($type, $id) => (new ClinicController($app))->restoreTrash($type, $id));
	$router->post('/corbeille/@type/@id:[0-9]+/supprimer', fn($type, $id) => (new ClinicController($app))->deleteTrashPermanently($type, $id));
}, [SecurityHeadersMiddleware::class, SessionAuthMiddleware::class]);
