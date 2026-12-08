#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Crée la base SQLite à partir de database/schema.sql.
 *
 * Usage :
 *   php bin/init-db.php
 *   php bin/init-db.php --reset   (supprime et recrée la base)
 */

if (PHP_SAPI !== 'cli') {
	fwrite(STDERR, "Ce script doit être exécuté en ligne de commande.\n");
	exit(1);
}

$racine = dirname(__DIR__);
$cheminBase = $racine . '/database/clinique.db';
$cheminSchema = $racine . '/database/schema.sql';
$cheminSeed = $racine . '/database/seed.sql';
$reinitialiser = in_array('--reset', $argv, true);

if (is_file($cheminSchema) === false) {
	fwrite(STDERR, "Schéma introuvable : database/schema.sql\n");
	exit(1);
}

if (is_file($cheminBase) && $reinitialiser === false) {
	try {
		$pdo = new PDO('sqlite:' . $cheminBase);
		$existe = (int) $pdo->query(
			"SELECT COUNT(*) FROM sqlite_master WHERE type = 'table' AND name = 'utilisateurs'"
		)->fetchColumn();

		if ($existe > 0) {
			fwrite(
				STDOUT,
				"La base existe déjà. Utilisez « php bin/init-db.php --reset » pour la recréer.\n"
			);
			exit(0);
		}
	} catch (Throwable $exception) {
		fwrite(STDERR, 'Lecture de la base impossible : ' . $exception->getMessage() . "\n");
		exit(1);
	}
}

if ($reinitialiser) {
	foreach ([$cheminBase, $cheminBase . '-wal', $cheminBase . '-shm'] as $fichier) {
		if (is_file($fichier)) {
			unlink($fichier);
		}
	}
}

try {
	$pdo = new PDO('sqlite:' . $cheminBase);
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
	$pdo->exec('PRAGMA foreign_keys = ON');

	$schema = file_get_contents($cheminSchema);
	if ($schema === false || trim($schema) === '') {
		throw new RuntimeException('Le schéma SQL est vide.');
	}

	$pdo->beginTransaction();
	$pdo->exec($schema);

	if (is_file($cheminSeed) && filesize($cheminSeed) > 0) {
		$seed = file_get_contents($cheminSeed);
		if ($seed !== false && trim($seed) !== '') {
			$pdo->exec($seed);
		}
	}

	$pdo->commit();

	$roles = (int) $pdo->query('SELECT COUNT(*) FROM roles')->fetchColumn();
	$utilisateurs = (int) $pdo->query('SELECT COUNT(*) FROM utilisateurs')->fetchColumn();

	fwrite(STDOUT, "Base créée : database/clinique.db\n");
	fwrite(STDOUT, "Rôles présents : {$roles}\n");
	fwrite(STDOUT, "Comptes présents : {$utilisateurs}\n");
	fwrite(STDOUT, "Prochaine étape : php bin/creer-admin.php --email=... --nom=...\n");
} catch (Throwable $exception) {
	if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
		$pdo->rollBack();
	}

	fwrite(STDERR, 'Création de la base impossible : ' . $exception->getMessage() . "\n");
	exit(1);
}
