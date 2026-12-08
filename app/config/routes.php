<?php

use app\controllers\AuthController;
use app\controllers\ClinicController;
use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\SessionAuthMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

// Routes publiques (connexion)
$router->group('', function (Router $router) use ($app) {
	$router->get('/login', fn() => (new AuthController($app))->loginForm());
	$router->post('/login', fn() => (new AuthController($app))->login());
	$router->post('/logout', fn() => (new AuthController($app))->logout());
}, [SecurityHeadersMiddleware::class]);

// Routes protégées (accès réservé aux utilisateurs connectés)
$router->group('', function (Router $router) use ($app) {
	$router->get('/', fn() => (new ClinicController($app))->dashboard());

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
	$router->get('/commandes/@id:[0-9]+', fn($id) => (new ClinicController($app))->orderDetail($id));
	$router->post('/commandes/@id:[0-9]+/supprimer', fn($id) => (new ClinicController($app))->deleteOrder($id));

	$router->get('/historique', fn() => (new ClinicController($app))->history());
	$router->get('/corbeille', fn() => (new ClinicController($app))->trash());
	$router->post('/corbeille/@type/@id:[0-9]+/restaurer', fn($type, $id) => (new ClinicController($app))->restoreTrash($type, $id));
	$router->post('/corbeille/@type/@id:[0-9]+/supprimer', fn($type, $id) => (new ClinicController($app))->deleteTrashPermanently($type, $id));
}, [SecurityHeadersMiddleware::class, SessionAuthMiddleware::class]);
