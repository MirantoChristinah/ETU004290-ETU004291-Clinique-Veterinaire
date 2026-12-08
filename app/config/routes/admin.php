<?php

use app\controllers\admin\CompteController;
use app\controllers\admin\RoleController;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * Routes réservées à l'administrateur.
 *
 * @var Router $router
 * @var Engine $app
 */
$middlewaresAdmin = [
	AuthMiddleware::class,
	new RoleMiddleware($app, ['administrateur']),
];

$router->group('/admin', function (Router $router): void {
	// Gestion des comptes
	$router->get('/comptes', [CompteController::class, 'index']);
	$router->get('/comptes/nouveau', [CompteController::class, 'creer']);
	$router->post('/comptes', [CompteController::class, 'enregistrer']);
	$router->get('/comptes/@id:[0-9]+/modifier', [CompteController::class, 'modifier']);
	$router->post('/comptes/@id:[0-9]+', [CompteController::class, 'mettreAJour']);
	$router->post('/comptes/@id:[0-9]+/basculer', [CompteController::class, 'basculerActivation']);
	$router->post('/comptes/@id:[0-9]+/supprimer', [CompteController::class, 'supprimer']);

	// Gestion des rôles
	$router->get('/roles', [RoleController::class, 'index']);
	$router->get('/roles/nouveau', [RoleController::class, 'creer']);
	$router->post('/roles', [RoleController::class, 'enregistrer']);
	$router->get('/roles/@id:[0-9]+/modifier', [RoleController::class, 'modifier']);
	$router->post('/roles/@id:[0-9]+', [RoleController::class, 'mettreAJour']);
	$router->post('/roles/@id:[0-9]+/supprimer', [RoleController::class, 'supprimer']);
}, $middlewaresAdmin);
