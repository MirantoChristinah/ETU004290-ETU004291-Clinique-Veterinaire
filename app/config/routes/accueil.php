<?php

use app\controllers\AccueilController;

/** @var flight\net\Router $router */

// La page d'accueil reste accessible après connexion.
$router->get('/accueil', [AccueilController::class, 'index']);
