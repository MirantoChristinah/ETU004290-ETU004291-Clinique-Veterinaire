#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Crée (ou promeut) le premier administrateur.
 *
 * Ce script est volontairement réservé à la ligne de commande :
 * il n'existe aucune route web permettant de devenir administrateur.
 *
 * Usage :
 *   php bin/creer-admin.php --email=admin@clinique.test --nom="Admin Principal"
 *   php bin/creer-admin.php --email=... --nom=... --password=...
 *   php bin/creer-admin.php --email=... --nom=... --promouvoir
 *
 * Sans --password, le mot de passe est demandé sans écho.
 * La variable d'environnement VETCARE_ADMIN_PASSWORD peut aussi être utilisée.
 */

if (PHP_SAPI !== 'cli') {
	fwrite(STDERR, "Ce script doit être exécuté en ligne de commande.\n");
	exit(1);
}

/**
 * Récupère une option --nom=valeur.
 */
function option(array $arguments, string $nom): ?string
{
	$prefixe = '--' . $nom . '=';

	foreach ($arguments as $argument) {
		if (strpos($argument, $prefixe) === 0) {
			return substr($argument, strlen($prefixe));
		}
	}

	return null;
}

function demander(string $invite): string
{
	fwrite(STDOUT, $invite);
	$valeur = fgets(STDIN);

	return $valeur === false ? '' : trim($valeur);
}

function demander_mot_de_passe(string $invite): string
{
	fwrite(STDOUT, $invite);

	$masquer = DIRECTORY_SEPARATOR === '/' && function_exists('shell_exec');
	if ($masquer) {
		shell_exec('stty -echo');
	}

	$valeur = fgets(STDIN);

	if ($masquer) {
		shell_exec('stty echo');
		fwrite(STDOUT, "\n");
	}

	return $valeur === false ? '' : rtrim($valeur, "\r\n");
}

if (in_array('--help', $argv, true) || in_array('-h', $argv, true)) {
	fwrite(STDOUT, <<<'TXT'
Création du premier administrateur VetCare

Options :
  --email=...       Adresse e-mail du compte (obligatoire)
  --nom=...         Nom complet (défaut : Administrateur)
  --password=...    Mot de passe (sinon demande interactive)
  --promouvoir      Si l'e-mail existe déjà, le compte est promu administrateur
  --help            Affiche cette aide

Exemple :
  php bin/creer-admin.php --email=admin@clinique.test --nom="Admin Principal"

TXT
	);
	exit(0);
}

$racine = dirname(__DIR__);
$cheminBase = $racine . '/database/clinique.db';

// Autoload minimal des classes app\... pour ce script CLI autonome.
spl_autoload_register(static function (string $classe) use ($racine): void {
	$prefixe = 'app\\';

	if (strncmp($classe, $prefixe, strlen($prefixe)) !== 0) {
		return;
	}

	$chemin = $racine . '/app/'
		. str_replace('\\', '/', substr($classe, strlen($prefixe)))
		. '.php';

	if (is_file($chemin)) {
		require $chemin;
	}
});

if (is_file($cheminBase) === false) {
	fwrite(STDERR, "Base introuvable. Lancez d'abord : php bin/init-db.php\n");
	exit(1);
}

$email = option($argv, 'email');
$nom = option($argv, 'nom');
$motDePasse = option($argv, 'password');
$promouvoir = in_array('--promouvoir', $argv, true);

if ($email === null || trim($email) === '') {
	$email = demander('Adresse e-mail : ');
}

$email = trim($email);

if ($nom === null || trim($nom) === '') {
	$nom = 'Administrateur';
}

$nom = trim($nom);

if ($motDePasse === null || $motDePasse === '') {
	$motDePasse = getenv('VETCARE_ADMIN_PASSWORD') ?: '';
}

if ($motDePasse === '') {
	$motDePasse = demander_mot_de_passe('Mot de passe (8 caractères minimum) : ');
	$confirmation = demander_mot_de_passe('Confirmer le mot de passe : ');

	if (hash_equals($motDePasse, $confirmation) === false) {
		fwrite(STDERR, "Les deux mots de passe ne correspondent pas.\n");
		exit(1);
	}
}

if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
	fwrite(STDERR, "Adresse e-mail invalide.\n");
	exit(1);
}

if (mb_strlen($motDePasse) < 8) {
	fwrite(STDERR, "Le mot de passe doit contenir au moins 8 caractères.\n");
	exit(1);
}

try {
	$pdo = new PDO('sqlite:' . $cheminBase);
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
	$pdo->exec('PRAGMA foreign_keys = ON');

	$roleModele = new \app\models\RoleModel($pdo);
	$role = $roleModele->trouverParNom('administrateur');

	if ($role === null) {
		fwrite(STDERR, "Le rôle « administrateur » est absent. Recréez la base.\n");
		exit(1);
	}

	$utilisateurModele = new \app\models\UtilisateurModel($pdo);
	$existant = $utilisateurModele->trouverParEmail($email);

	if ($existant !== null && $promouvoir === false) {
		fwrite(
			STDERR,
			"Un compte utilise déjà cet e-mail. Utilisez --promouvoir pour le promouvoir administrateur.\n"
		);
		exit(1);
	}

	$hash = password_hash($motDePasse, PASSWORD_DEFAULT);
	$pdo->beginTransaction();

	if ($existant !== null) {
		$id = (int) $existant['id'];
		$utilisateurModele->promouvoirAdministrateur(
			$id,
			$nom,
			$hash,
			(int) $role['id']
		);
		$action = 'promotion_admin';
	} else {
		$id = $utilisateurModele->creer($nom, $email, $hash, (int) $role['id'], 1);
		$action = 'creation_admin';
	}

	$journalModele = new \app\models\JournalModel($pdo);
	$journalModele->enregistrer(
		null,
		$action,
		'utilisateurs',
		$id,
		'Compte administrateur configuré via la ligne de commande.'
	);

	$pdo->commit();

	fwrite(STDOUT, "Administrateur prêt : {$email} (id {$id}).\n");
	fwrite(STDOUT, "Connectez-vous sur /connexion.\n");
} catch (Throwable $exception) {
	if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
		$pdo->rollBack();
	}

	fwrite(STDERR, 'Création de l’administrateur impossible : ' . $exception->getMessage() . "\n");
	exit(1);
}
