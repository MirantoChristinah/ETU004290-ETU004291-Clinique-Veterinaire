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
 * Retourne une icône SVG accessible uniquement lorsqu'un libellé existe à côté.
 */
function icone_svg(string $nom, string $classe = ''): string
{
	$classes = trim('vetcare-icon ' . $classe);
	$svg = [
		'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
		'client' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
		'animal' => '<circle cx="12" cy="12" r="3"/><circle cx="5" cy="7" r="2"/><circle cx="19" cy="7" r="2"/><circle cx="5" cy="17" r="2"/><circle cx="19" cy="17" r="2"/>',
		'produit' => '<path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>',
		'categorie' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
		'commande' => '<path d="M6 2h12l2 4H4Z"/><path d="M4 6v14h16V6"/><path d="M9 10h6"/>',
		'historique' => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l3 2"/>',
		'corbeille' => '<path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v5M14 11v5"/>',
		'utilisateur' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
		'role' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06-1.4 1.4-.06-.06A1.65 1.65 0 0 0 16.5 18a1.65 1.65 0 0 0-1 .6V19H13v.4a1.65 1.65 0 0 0-1-.6 1.65 1.65 0 0 0-1.82.33l-.06.06-1.4-1.4.06-.06A1.65 1.65 0 0 0 9 16.5a1.65 1.65 0 0 0-.6-1H7v-2.5h1.4a1.65 1.65 0 0 0 .6-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06 1.4-1.4.06.06A1.65 1.65 0 0 0 12 8.9a1.65 1.65 0 0 0 1-.6V7h2.5v1.3a1.65 1.65 0 0 0 1 .6 1.65 1.65 0 0 0 1.82-.33l.06-.06 1.4 1.4-.06.06A1.65 1.65 0 0 0 19.1 12a1.65 1.65 0 0 0 .6 1H21v2h-1.3a1.65 1.65 0 0 0-.3-.0Z"/>',
		'journal' => '<path d="M14 2H6a2 2 0 0 0-2 2v16h16V8Z"/><path d="M14 2v6h6"/><path d="M8 13h8M8 17h6"/>',
		'profil' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/><circle cx="12" cy="12" r="9"/>',
		'deconnexion' => '<path d="M10 17l5-5-5-5"/><path d="M15 12H3"/><path d="M15 3h5v18h-5"/>',
		'ajouter' => '<path d="M12 5v14M5 12h14"/>',
		'modifier' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
		'afficher' => '<path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12Z"/><circle cx="12" cy="12" r="3"/>',
		'supprimer' => '<path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/>',
		'recherche' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
		'sauvegarder' => '<path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/>',
		'activer' => '<path d="M20 6 9 17l-5-5"/>',
		'desactiver' => '<circle cx="12" cy="12" r="9"/><path d="M8 12h8"/>',
		'alerte' => '<path d="M10.3 2.9 1.8 17a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 2.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4M12 17h.01"/>',
		'succes' => '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
		'fleche-gauche' => '<path d="M19 12H5M12 19l-7-7 7-7"/>',
		'fleche-droite' => '<path d="M5 12h14M12 5l7 7-7 7"/>',
		'logo' => '<path d="M12 22V12"/><path d="M5 12c0-4 3-7 7-7s7 3 7 7"/><circle cx="12" cy="12" r="3"/><path d="M5 19c2-2 5-2 7 0 2-2 5-2 7 0"/>',
	];

return '<svg class="' . e($classes) . '" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . ($svg[$nom] ?? $svg['alerte']) . '</svg>';
}

/**
 * Indique si un statut de commande est final (plus modifiable).
 */
function statut_commande_final(string $statut): bool
{
	return in_array($statut, ['delivered', 'cancelled'], true);
}
