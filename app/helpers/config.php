<?php

declare(strict_types=1);

/**
 * Lit une valeur de configuration avec la notation pointée.
 * Exemple : config('mail.transport', 'log').
 */
function config(string $cle, mixed $defaut = null): mixed
{
	$valeur = $GLOBALS['vetcare_config'] ?? [];

	foreach (explode('.', $cle) as $partie) {
		if (!is_array($valeur) || !array_key_exists($partie, $valeur)) {
			return $defaut;
		}
		$valeur = $valeur[$partie];
	}

	return $valeur;
}
