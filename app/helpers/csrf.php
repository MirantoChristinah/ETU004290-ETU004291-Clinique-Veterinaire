<?php

declare(strict_types=1);

/**
 * Retourne le jeton CSRF de la session, en le créant si nécessaire.
 */
function csrf_token(): string
{
	if (
		!isset($_SESSION['_csrf'])
		|| !is_string($_SESSION['_csrf'])
		|| strlen($_SESSION['_csrf']) < 32
	) {
		$_SESSION['_csrf'] = bin2hex(random_bytes(32));
	}

	return $_SESSION['_csrf'];
}

/**
 * Champ caché à insérer dans chaque formulaire POST.
 */
function csrf_field(): string
{
	return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

/**
 * Vérifie le jeton CSRF. En cas d'échec : message, redirection et arrêt.
 */
function verifier_csrf(string $retour = '/'): void
{
	$jetonSession = $_SESSION['_csrf'] ?? null;
	$jetonEnvoye = $_POST['_csrf'] ?? null;

	if (
		!is_string($jetonSession)
		|| $jetonSession === ''
		|| !is_string($jetonEnvoye)
		|| $jetonEnvoye === ''
		|| !hash_equals($jetonSession, $jetonEnvoye)
	) {
		flash('error', 'Votre session a expiré. Merci de réessayer.');
		Flight::redirect($retour);
		exit;
	}
}
