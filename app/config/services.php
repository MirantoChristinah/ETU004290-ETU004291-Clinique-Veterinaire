<?php

use flight\Engine;
use flight\debug\tracy\TracyExtensionLoader;
use Tracy\Debugger;

/*********************************************
 *         Services de l'application          *
 *********************************************
 * @var array  $config  Configuration issue de config.php
 * @var Engine $app     Instance FlightPHP
 * @var string $ds      Séparateur de répertoire
 **********************************************/

/*********************************************
 *       Tracy : debug explicite seulement     *
 *********************************************/
// En production, Tracy journalise l'erreur mais n'affiche pas de trace
// technique au visiteur. Pour retrouver la barre de debug en local :
//   VETCARE_DEBUG=1 php -S localhost:8000 -t public
$debug = getenv('VETCARE_DEBUG') === '1';
Debugger::enable($debug ? Debugger::DEVELOPMENT : Debugger::PRODUCTION);
Debugger::$logDirectory = __DIR__ . $ds . '..' . $ds . 'log';
Debugger::$strictMode = $debug;
Debugger::$showBar = $debug;

if ($debug && PHP_SAPI !== 'cli') {
	(new TracyExtensionLoader($app));
}

/**********************************************
 *           Connexion SQLite (PDO)           *
 **********************************************/
$dbPath = $config['database']['file_path'] ?? null;

if (!is_string($dbPath) || !is_file($dbPath)) {
	Flight::halt(
		500,
		'Base de données introuvable. Exécutez « php bin/init-db.php » à la racine du projet.'
	);
}

$app->register('db', PDO::class, ['sqlite:' . $dbPath], function (PDO $db): void {
	$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
	$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

	// Indispensable pour que les clés étrangères soient appliquées par SQLite.
	$db->exec('PRAGMA foreign_keys = ON');
});
