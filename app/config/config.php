<?php

/**********************************************
 *      Configuration de l'application        *
 **********************************************
 *
 * Ce fichier n'est pas suivi par Git : il peut contenir des
 * informations sensibles. En cas de réinstallation, copier
 * config_sample.php vers config.php.
 **********************************************/

/**********************************************
 *         Environnement de l'application     *
 **********************************************/
// Les dates SQLite (datetime('now')) sont en UTC. On reste cohérent.
date_default_timezone_set('UTC');

// Niveau de rapport d'erreurs (E_ALL en développement)
error_reporting(E_ALL);

// Encodage des caractères
if (function_exists('mb_internal_encoding') === true) {
	mb_internal_encoding('UTF-8');
}

// Locale française pour les fonctions de formatage
if (function_exists('setlocale') === true) {
	setlocale(LC_ALL, 'fr_FR.UTF-8', 'fr_FR', 'fr');
}

/**********************************************
 *           Réglages FlightPHP               *
 **********************************************/

// Récupère l'instance de l'application
if (empty($app) === true) {
	$app = Flight::app();
}

// Autoload des classes du dossier app/ (namespace app\...)
$app->path(__DIR__ . $ds . '..' . $ds . '..');

// Variables de configuration de Flight
$app->set('flight.base_url', '/');            // Application servie à la racine
$app->set('flight.case_sensitive', false);    // Routes insensibles à la casse
$app->set('flight.log_errors', true);         // Journalisation des erreurs
$app->set('flight.handle_errors', false);     // Tracy gère les erreurs en développement
$app->set('flight.views.path', __DIR__ . $ds . '..' . $ds . 'views');
$app->set('flight.views.extension', '.php');
$app->set('flight.content_length', false);

// Nonce CSP généré à chaque requête
$nonce = bin2hex(random_bytes(16));
$app->set('csp_nonce', $nonce);

/**********************************************
 *           Configuration utilisateur        *
 **********************************************/
return [
	/**************************************
	 *         Base de données SQLite     *
	 **************************************/
	'database' => [
		'file_path' => dirname(__DIR__, 2) . $ds . 'database' . $ds . 'clinique.db',
	],

	// Nom affiché dans l'interface
	'application' => [
		'nom' => 'VetCare',
	],

	// Envoi des e-mails (réinitialisation, vérification d'adresse).
	'mail' => [
		'transport' => 'log',
		'from' => 'no-reply@vetcare.test',
	],

	// Clé secrète utilisée pour signer les jetons (JWT).
	'app' => [
		'secret' => 'vetcare-dev-secret-change-me-2026',
	],
];
