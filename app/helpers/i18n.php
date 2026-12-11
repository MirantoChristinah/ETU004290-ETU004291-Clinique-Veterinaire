<?php

declare(strict_types=1);

/**
 * Traductions minimales (libellés principaux) pour la préférence de langue.
 * Les textes non traduits restent en français par défaut.
 */
function traductions_app(): array
{
	return [
		'fr' => [
			'nav.dashboard' => 'Tableau de bord',
			'nav.clients' => 'Clients',
			'nav.animals' => 'Animaux',
			'nav.orders' => 'Commandes',
			'nav.products' => 'Produits & Services',
			'nav.history' => 'Historique',
			'nav.trash' => 'Corbeille',
			'nav.accounts' => 'Comptes',
			'nav.roles' => 'Rôles',
			'nav.journal' => 'Journal',
			'nav.profile' => 'Mon profil',
			'nav.logout' => 'Déconnexion',
			'nav.home' => 'Accueil',
			'nav.login' => 'Connexion',
			'nav.register' => 'Inscription',
			'nav.menu' => 'Menu',
			'action.save' => 'Enregistrer',
			'action.cancel' => 'Annuler',
			'action.filter' => 'Filtrer',
			'action.reset' => 'Effacer',
			'action.back' => 'Retour',
			'lang.fr' => 'Français',
			'lang.en' => 'Anglais',
			'prefs.title' => 'Préférences',
			'prefs.language' => 'Langue',
			'prefs.notifications' => 'Notifications',
			'prefs.notifications_on' => 'Activées',
			'prefs.notifications_off' => 'Désactivées',
			'prefs.saved' => 'Préférences enregistrées.',
			'prefs.note' => 'Ces préférences sont enregistrées sur le serveur et retrouvées après reconnexion.',
		],
		'en' => [
			'nav.dashboard' => 'Dashboard',
			'nav.clients' => 'Clients',
			'nav.animals' => 'Animals',
			'nav.orders' => 'Orders',
			'nav.products' => 'Products & Services',
			'nav.history' => 'History',
			'nav.trash' => 'Trash',
			'nav.accounts' => 'Accounts',
			'nav.roles' => 'Roles',
			'nav.journal' => 'Log',
			'nav.profile' => 'My profile',
			'nav.logout' => 'Log out',
			'nav.home' => 'Home',
			'nav.login' => 'Log in',
			'nav.register' => 'Sign up',
			'nav.menu' => 'Menu',
			'action.save' => 'Save',
			'action.cancel' => 'Cancel',
			'action.filter' => 'Filter',
			'action.reset' => 'Clear',
			'action.back' => 'Back',
			'lang.fr' => 'French',
			'lang.en' => 'English',
			'prefs.title' => 'Preferences',
			'prefs.language' => 'Language',
			'prefs.notifications' => 'Notifications',
			'prefs.notifications_on' => 'Enabled',
			'prefs.notifications_off' => 'Disabled',
			'prefs.saved' => 'Preferences saved.',
			'prefs.note' => 'These preferences are stored on the server and restored after you sign in again.',
		],
	];
}

function langue_active(): string
{
	$langue = $_SESSION['preferences']['langue'] ?? 'fr';
	return in_array($langue, ['fr', 'en'], true) ? $langue : 'fr';
}

function notifications_activees(): bool
{
	return (int) ($_SESSION['preferences']['notifications_activees'] ?? 1) === 1;
}

function t(string $cle): string
{
	$all = traductions_app();
	$langue = langue_active();
	return $all[$langue][$cle] ?? $all['fr'][$cle] ?? $cle;
}
