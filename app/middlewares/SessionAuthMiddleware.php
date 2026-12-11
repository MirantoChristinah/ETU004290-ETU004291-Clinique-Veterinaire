<?php

declare(strict_types=1);

namespace app\middlewares;

use app\models\UtilisateurModel;
use flight\Engine;

/**
 * Middleware d'authentification pour les pages "clinic".
 *
 * Il s'appuie sur la session VetCare ($_SESSION['utilisateur']) et expose
 * l'utilisateur courant à Flight sous la clé "current_user" pour les contrôleurs
 * qui en dépendent.
 */
class SessionAuthMiddleware
{
	public function __construct(private Engine $app)
	{
	}

	public function before(array $params): void
	{
		$utilisateur = utilisateur_connecte();

		if ($utilisateur === null) {
			flash('error', 'Veuillez vous connecter pour accéder à cette page.');
			$this->app->redirect('/connexion');
			exit;
		}

		$modele = new UtilisateurModel($this->app->db());
		$compte = $modele->trouverParId((int) $utilisateur['id']);

		if ($compte === null || (int) $compte['est_actif'] !== 1) {
			vider_session_utilisateur();
			if (session_status() === PHP_SESSION_ACTIVE) {
				session_regenerate_id(true);
			}
			flash('error', 'Votre compte n’est plus actif. Veuillez vous reconnecter.');
			$this->app->redirect('/connexion');
			exit;
		}

		$session = session_utilisateur_depuis_ligne($compte);
		$_SESSION['utilisateur'] = $session;

		// Charge les préférences côté serveur (langue, notifications).
		if (!isset($_SESSION['preferences']) || ($_SESSION['preferences']['user_id'] ?? null) !== (int) $session['id']) {
			$preferences = new \app\models\PreferenceModel($this->app->db());
			$_SESSION['preferences'] = $preferences->getForUser((int) $session['id']);
			$_SESSION['preferences']['user_id'] = (int) $session['id'];
		}

		// Compatibilité avec ClinicController (attend "current_user").
		$this->app->set('current_user', $session);
	}
}
