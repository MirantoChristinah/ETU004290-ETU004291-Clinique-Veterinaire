<?php

declare(strict_types=1);

/**
 * Récupère un champ POST texte, sans espaces superflus.
 */
function champ_post(string $cle, string $defaut = ''): string
{
	$valeur = $_POST[$cle] ?? null;

	return is_string($valeur) ? trim($valeur) : $defaut;
}

/**
 * Récupère un champ POST sans le modifier (utile pour les mots de passe).
 */
function champ_post_brut(string $cle, string $defaut = ''): string
{
	$valeur = $_POST[$cle] ?? null;

	return is_string($valeur) ? $valeur : $defaut;
}

/**
 * Récupère un champ GET texte, sans espaces superflus.
 */
function champ_get(string $cle, string $defaut = ''): string
{
	$valeur = $_GET[$cle] ?? null;

	return is_string($valeur) ? trim($valeur) : $defaut;
}

/**
 * Retourne 1 si la case est cochée, 0 sinon.
 */
function champ_coche(string $cle): int
{
	return isset($_POST[$cle]) ? 1 : 0;
}

/**
 * Valide une adresse e-mail.
 */
function email_valide(string $email): bool
{
	return $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Vérifie qu'une chaîne a une longueur comprise entre $min et $max.
 */
function longueur_valide(string $valeur, int $min, int $max): bool
{
	$longueur = mb_strlen($valeur);

	return $longueur >= $min && $longueur <= $max;
}

/**
 * Valide un mot de passe. Retourne un message d'erreur ou null.
 */
function erreur_mot_de_passe(string $motDePasse): ?string
{
	if (mb_strlen($motDePasse) < 8) {
		return 'Le mot de passe doit contenir au moins 8 caractères.';
	}

	if (mb_strlen($motDePasse) > 255) {
		return 'Le mot de passe est trop long (255 caractères maximum).';
	}

	return null;
}

/**
 * Vérifie que la confirmation correspond au mot de passe.
 */
function confirmation_valide(string $motDePasse, string $confirmation): bool
{
	return $motDePasse !== '' && hash_equals($motDePasse, $confirmation);
}

/**
 * Enregistre les erreurs et les anciennes valeurs, puis redirige (PRG).
 *
 * @param array<string, string> $erreurs
 * @param array<string, scalar> $anciennes
 */
function rediriger_avec_erreurs(string $url, array $erreurs, array $anciennes = []): void
{
	$_SESSION['_erreurs'] = $erreurs;
	$_SESSION['_anciennes'] = $anciennes;

	Flight::redirect($url);
	exit;
}

/**
 * Récupère puis vide les erreurs de formulaire.
 *
 * @return array<string, string>
 */
function erreurs_formulaire(): array
{
	$erreurs = $_SESSION['_erreurs'] ?? [];
	unset($_SESSION['_erreurs']);

	return is_array($erreurs) ? $erreurs : [];
}

/**
 * Récupère puis vide les anciennes valeurs de formulaire.
 *
 * @return array<string, mixed>
 */
function anciennes_donnees(): array
{
	$anciennes = $_SESSION['_anciennes'] ?? [];
	unset($_SESSION['_anciennes']);

	return is_array($anciennes) ? $anciennes : [];
}

/**
 * Lit une ancienne valeur avec une valeur par défaut.
 *
 * @param array<string, mixed> $anciennes
 */
function ancienne_valeur(array $anciennes, string $cle, string $defaut = ''): string
{
	$valeur = $anciennes[$cle] ?? $defaut;

	return is_scalar($valeur) ? (string) $valeur : $defaut;
}
