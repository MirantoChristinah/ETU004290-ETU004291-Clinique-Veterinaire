<?php

declare(strict_types=1);

namespace app\middlewares;

use app\models\UtilisateurModel;
use flight\Engine;

/**
 * Vérifie qu'un utilisateur est connecté et que son compte est toujours actif.
 * Rafraîchit aussi son rôle en session (un changement de rôle s'applique
 * dès la requête suivante).
 */
class AuthMiddleware
{
	protected Engine $app;

	public function __construct(Engine $app)
	{
		$this->app = $app;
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

		$_SESSION['utilisateur'] = session_utilisateur_depuis_ligne($compte);
	}
}
