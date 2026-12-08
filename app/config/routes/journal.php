<?php

use app\controllers\admin\JournalController;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * Journal des actions : lecture réservée à l'administrateur.
 *
 * @var Router $router
 * @var Engine $app
 */
$middlewaresAdmin = [
	AuthMiddleware::class,
	new RoleMiddleware($app, ['administrateur']),
];

$router->group('/admin/journal', function (Router $router): void {
	$router->get('', [JournalController::class, 'index']);
}, $middlewaresAdmin);
