<?php

declare(strict_types=1);

/**
 * Retourne l'utilisateur connecté stocké en session, ou null.
 *
 * @return array{id: int, nom_complet: string, email: string, role_id: int, role: string, est_actif: int}|null
 */
function utilisateur_connecte(): ?array
{
	$utilisateur = $_SESSION['utilisateur'] ?? null;

	if (!is_array($utilisateur) || !isset($utilisateur['id'], $utilisateur['role'])) {
		return null;
	}

	return $utilisateur;
}

function est_connecte(): bool
{
	return utilisateur_connecte() !== null;
}

function role_actuel(): ?string
{
	$utilisateur = utilisateur_connecte();

	return $utilisateur['role'] ?? null;
}

/**
 * Vérifie si l'utilisateur connecté possède l'un des rôles donnés.
 */
function a_role(string ...$roles): bool
{
	$role = role_actuel();

	return $role !== null && in_array($role, $roles, true);
}

/**
 * Construit les données de session à partir d'une ligne utilisateur (avec role_nom).
 *
 * @param array<string, mixed> $ligne
 * @return array{id: int, nom_complet: string, email: string, role_id: int, role: string, est_actif: int}
 */
function session_utilisateur_depuis_ligne(array $ligne): array
{
	return [
		'id' => (int) $ligne['id'],
		'nom_complet' => (string) $ligne['nom_complet'],
		'email' => (string) $ligne['email'],
		'role_id' => (int) $ligne['role_id'],
		'role' => (string) ($ligne['role_nom'] ?? $ligne['role'] ?? ''),
		'est_actif' => (int) ($ligne['est_actif'] ?? 0),
	];
}

/**
 * Libellé français d'un rôle.
 */
function libelle_role(string $role): string
{
	return [
		'utilisateur' => 'Utilisateur',
		'gestionnaire' => 'Gestionnaire',
		'administrateur' => 'Administrateur',
	][$role] ?? ucfirst($role);
}

/**
 * Vide les données d'authentification de la session.
 */
function vider_session_utilisateur(): void
{
	unset($_SESSION['utilisateur'], $_SESSION['_csrf']);
}
