<?php

use app\controllers\AuthController;
use app\middlewares\AuthMiddleware;

/** @var flight\net\Router $router */

// Inscription (visiteur)
$router->get('/inscription', [AuthController::class, 'afficherInscription']);
$router->post('/inscription', [AuthController::class, 'inscrire']);

// Connexion (visiteur)
$router->get('/connexion', [AuthController::class, 'afficherConnexion']);
$router->post('/connexion', [AuthController::class, 'connecter']);

// Déconnexion : uniquement en POST, avec CSRF et session active
$router->post('/deconnexion', [AuthController::class, 'deconnecter'], false)
	->addMiddleware(AuthMiddleware::class);
