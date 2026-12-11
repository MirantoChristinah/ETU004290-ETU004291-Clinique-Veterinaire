<?php

/**********************************************
 *      Exemple de configuration              *
 **********************************************
 *
 * Copier ce fichier vers config.php :
 *   cp app/config/config_sample.php app/config/config.php
 *
 * Ne jamais versionner config.php s'il contient des secrets.
 **********************************************/

/**********************************************
 *         Environnement de l'application     *
 **********************************************/
date_default_timezone_set('UTC');
error_reporting(E_ALL);

if (function_exists('mb_internal_encoding') === true) {
	mb_internal_encoding('UTF-8');
}

if (function_exists('setlocale') === true) {
	setlocale(LC_ALL, 'fr_FR.UTF-8', 'fr_FR', 'fr');
}

/**********************************************
 *           Réglages FlightPHP               *
 **********************************************/

if (empty($app) === true) {
	$app = Flight::app();
}

$app->path(__DIR__ . $ds . '..' . $ds . '..');

$app->set('flight.base_url', '/');
$app->set('flight.case_sensitive', false);
$app->set('flight.log_errors', true);
$app->set('flight.handle_errors', false);
$app->set('flight.views.path', __DIR__ . $ds . '..' . $ds . 'views');
$app->set('flight.views.extension', '.php');
$app->set('flight.content_length', false);

$nonce = bin2hex(random_bytes(16));
$app->set('csp_nonce', $nonce);

/**********************************************
 *           Configuration utilisateur        *
 **********************************************/
return [
	'database' => [
		'file_path' => dirname(__DIR__, 2) . $ds . 'database' . $ds . 'clinique.db',
	],

	'application' => [
		'nom' => 'VetCare',
	],

	// Envoi des e-mails (réinitialisation, vérification d'adresse).
	// transport = 'log' : écrit dans app/log/mail.log (développement).
	// transport = 'mail' : utilise mail() de PHP (nécessite un serveur SMTP).
	'mail' => [
		'transport' => 'log',
		'from' => 'no-reply@vetcare.test',
	],
];
