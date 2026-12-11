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

// Mot de passe oublié
$router->get('/mot-de-passe-oublie', [AuthController::class, 'oublierMotDePasse']);
$router->post('/mot-de-passe-oublie', [AuthController::class, 'oubliMotDePasse']);

// Réinitialisation du mot de passe (jeton dans l'URL)
$router->get('/reset-mot-de-passe/@jeton', [AuthController::class, 'resetMotDePasse']);
$router->post('/reset-mot-de-passe/@jeton', [AuthController::class, 'appliquerResetMotDePasse']);

// Vérification de l'adresse e-mail
$router->get('/verifier-email', [AuthController::class, 'afficherVerificationEmail']);
$router->post('/verifier-email', [AuthController::class, 'renvoyerVerificationEmail']);
$router->get('/verifier-email/@jeton', [AuthController::class, 'verifierEmail']);
