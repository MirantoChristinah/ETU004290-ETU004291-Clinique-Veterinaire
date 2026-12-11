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

/**
 * Formate un montant entier en Ariary.
 */
function formater_ariary($montant): string
{
	if ($montant === null || $montant === '') {
		return '—';
	}

	return number_format((float) $montant, 0, ',', ' ') . ' Ar';
}

/**
 * Libellé français d'un type de produit.
 */
function libelle_type_produit(string $type): string
{
	return $type === 'service' ? 'Service' : 'Produit';
}

/**
 * Libellé français d'un statut de commande.
 */
function libelle_statut_commande(string $statut): string
{
	return [
		'draft' => 'Brouillon',
		'validated' => 'Validée',
		'delivered' => 'Livrée',
		'cancelled' => 'Annulée',
	][$statut] ?? ucfirst($statut);
}

/**
 * Classe CSS associée à un statut de commande.
 */
function classe_statut_commande(string $statut): string
{
	return [
		'draft' => 'is-pending',
		'validated' => 'is-paid',
		'delivered' => 'is-paid',
		'cancelled' => 'is-cancelled',
	][$statut] ?? 'is-pending';
}

/**
 * Indique si un statut de commande est final (plus modifiable).
 */
function statut_commande_final(string $statut): bool
{
	return in_array($statut, ['delivered', 'cancelled'], true);
}
