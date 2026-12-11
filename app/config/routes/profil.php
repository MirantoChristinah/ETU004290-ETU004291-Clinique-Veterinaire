<?php

use app\controllers\ProfilController;
use app\middlewares\AuthMiddleware;
use flight\net\Router;

/**
 * Profil de l'utilisateur connecté.
 *
 * @var Router $router
 */
$router->group('/profil', function (Router $router): void {
	$router->get('', [ProfilController::class, 'index']);
	$router->post('', [ProfilController::class, 'mettreAJour']);
	$router->post('/mot-de-passe', [ProfilController::class, 'changerMotDePasse']);
	$router->post('/preferences', [ProfilController::class, 'enregistrerPreferences']);
}, [AuthMiddleware::class]);
