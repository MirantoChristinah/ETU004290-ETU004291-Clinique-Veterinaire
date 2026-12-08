<?php

use app\controllers\CategorieController;
use app\controllers\ProduitController;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * Catalogue : catégories, produits et services.
 * Accessible aux gestionnaires et aux administrateurs.
 *
 * @var Router $router
 * @var Engine $app
 */
$middlewaresGestion = [
	AuthMiddleware::class,
	new RoleMiddleware($app, ['gestionnaire', 'administrateur']),
];

$router->group('/categories', function (Router $router): void {
	$router->get('', [CategorieController::class, 'index']);
	$router->get('/nouvelle', [CategorieController::class, 'creer']);
	$router->post('', [CategorieController::class, 'enregistrer']);
	$router->get('/@id:[0-9]+', [CategorieController::class, 'detail']);
	$router->get('/@id:[0-9]+/modifier', [CategorieController::class, 'modifier']);
	$router->post('/@id:[0-9]+', [CategorieController::class, 'mettreAJour']);
	$router->post('/@id:[0-9]+/supprimer', [CategorieController::class, 'supprimer']);
}, $middlewaresGestion);

$router->group('/produits', function (Router $router): void {
	$router->get('', [ProduitController::class, 'index']);
	$router->get('/nouveau', [ProduitController::class, 'creer']);
	$router->post('', [ProduitController::class, 'enregistrer']);
	$router->get('/@id:[0-9]+', [ProduitController::class, 'detail']);
	$router->get('/@id:[0-9]+/modifier', [ProduitController::class, 'modifier']);
	$router->post('/@id:[0-9]+', [ProduitController::class, 'mettreAJour']);
	$router->post('/@id:[0-9]+/supprimer', [ProduitController::class, 'supprimer']);
}, $middlewaresGestion);
