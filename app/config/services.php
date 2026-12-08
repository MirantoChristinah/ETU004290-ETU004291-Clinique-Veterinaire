<?php

use flight\Engine;
use flight\debug\tracy\TracyExtensionLoader;
use Tracy\Debugger;

/*********************************************
 *         Services de l'application          *
 *********************************************
 * @var array  $config  Configuration issue de config.php
 * @var Engine $app     Instance FlightPHP
 **********************************************/

/*********************************************
 *           Tracy (développement)            *
 *********************************************/
Debugger::enable();
Debugger::$logDirectory = __DIR__ . $ds . '..' . $ds . 'log';
Debugger::$strictMode = true;

if (Debugger::$showBar === true && php_sapi_name() !== 'cli') {
	(new TracyExtensionLoader($app));
}

/**********************************************
 *           Connexion SQLite (PDO)           *
 **********************************************/

$dbPath = $config['database']['file_path'];

if (is_file($dbPath) === false) {
	Flight::halt(
		500,
		'Base de données introuvable. Exécutez « php bin/init-db.php » à la racine du projet.'
	);
}

$app->register('db', PDO::class, ['sqlite:' . $dbPath], function (PDO $db): void {
	$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
	$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

$databasePath = $config['database']['file_path'] ?? null;
if (!is_string($databasePath) || !is_file($databasePath)) {
	throw new RuntimeException('SQLite database file not found: ' . (string) $databasePath);
}

$dsn = 'sqlite:' . $databasePath;
$app->register('db', PDO::class, [
	$dsn,
	null,
	null,
	[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],
]);
Flight::db()->exec('PRAGMA foreign_keys = ON');


	// Indispensable pour que les clés étrangères soient appliquées par SQLite.
	$db->exec('PRAGMA foreign_keys = ON');
});
