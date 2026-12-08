<?php

use app\controllers\CategorieController;
use app\controllers\ProduitController;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * Catalogue : catégories, produits et services.
 *
 * D'après la matrice des droits :
 *  - tous les utilisateurs connectés peuvent consulter les produits/services ;
 *  - seul le gestionnaire peut créer, modifier ou supprimer un produit/service
 *    ou une catégorie (l'administrateur n'a pas ces droits métier).
 *
 * @var Router $router
 * @var Engine $app
 */
$middlewaresAuth = [
	AuthMiddleware::class,
];

$middlewaresGestionnaire = [
	AuthMiddleware::class,
	new RoleMiddleware($app, ['gestionnaire']),
];

// Produits et services : consultation pour tous les utilisateurs connectés.
$router->group('/produits', function (Router $router): void {
	$router->get('', [ProduitController::class, 'index']);
	$router->get('/@id:[0-9]+', [ProduitController::class, 'detail']);
}, $middlewaresAuth);

// Produits et services : écriture réservée au gestionnaire.
$router->group('/produits', function (Router $router): void {
	$router->get('/nouveau', [ProduitController::class, 'creer']);
	$router->post('', [ProduitController::class, 'enregistrer']);
	$router->get('/@id:[0-9]+/modifier', [ProduitController::class, 'modifier']);
	$router->post('/@id:[0-9]+', [ProduitController::class, 'mettreAJour']);
	$router->post('/@id:[0-9]+/supprimer', [ProduitController::class, 'supprimer']);
}, $middlewaresGestionnaire);

// Catégories : consultation pour tous les utilisateurs connectés (les fiches
// produits y renvoient), écriture réservée au gestionnaire.
$router->group('/categories', function (Router $router): void {
	$router->get('', [CategorieController::class, 'index']);
	$router->get('/@id:[0-9]+', [CategorieController::class, 'detail']);
}, $middlewaresAuth);

$router->group('/categories', function (Router $router): void {
	$router->get('/nouvelle', [CategorieController::class, 'creer']);
	$router->post('', [CategorieController::class, 'enregistrer']);
	$router->get('/@id:[0-9]+/modifier', [CategorieController::class, 'modifier']);
	$router->post('/@id:[0-9]+', [CategorieController::class, 'mettreAJour']);
	$router->post('/@id:[0-9]+/supprimer', [CategorieController::class, 'supprimer']);
}, $middlewaresGestionnaire);
