<?php

declare(strict_types=1);

/**
 * Échappe une valeur pour un affichage HTML sûr.
 */
function e($valeur): string
{
	if ($valeur === null) {
		return '';
	}

	return htmlspecialchars((string) $valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Formate une date SQLite (UTC) pour l'affichage.
 */
function formater_date(?string $date): string
{
	if ($date === null || $date === '') {
		return '—';
	}

	$horodatage = strtotime($date);

	return $horodatage === false ? $date : date('d/m/Y H:i', $horodatage);
}
