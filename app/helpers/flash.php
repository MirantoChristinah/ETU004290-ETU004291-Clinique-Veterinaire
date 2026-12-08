<?php

declare(strict_types=1);

/**
 * Ajoute un message flash pour la prochaine requête.
 *
 * Types utilisés : success, error, info.
 */
function flash(string $type, string $message): void
{
	if (!isset($_SESSION['_flash']) || !is_array($_SESSION['_flash'])) {
		$_SESSION['_flash'] = [];
	}

	$_SESSION['_flash'][] = [
		'type' => $type,
		'message' => $message,
	];
}

/**
 * Récupère puis vide les messages flash.
 *
 * @return array<int, array{type: string, message: string}>
 */
function lire_flash(): array
{
	$messages = $_SESSION['_flash'] ?? [];
	unset($_SESSION['_flash']);

	return is_array($messages) ? $messages : [];
}
