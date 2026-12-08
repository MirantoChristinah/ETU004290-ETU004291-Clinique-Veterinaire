<?php

declare(strict_types=1);

namespace app\middlewares;

use flight\Engine;

/**
 * Restreint l'accès aux rôles indiqués.
 *
 * À utiliser après AuthMiddleware afin que la session soit rafraîchie.
 */
class RoleMiddleware
{
	protected Engine $app;

	/** @var array<int, string> */
	protected array $rolesAutorises;

	/**
	 * @param array<int, string> $rolesAutorises
	 */
	public function __construct(Engine $app, array $rolesAutorises = [])
	{
		$this->app = $app;
		$this->rolesAutorises = $rolesAutorises;
	}

	public function before(array $params): void
	{
		$utilisateur = utilisateur_connecte();

		if ($utilisateur === null) {
			flash('error', 'Veuillez vous connecter pour accéder à cette page.');
			$this->app->redirect('/connexion');
			exit;
		}

		if (
			$this->rolesAutorises === []
			|| in_array($utilisateur['role'], $this->rolesAutorises, true)
		) {
			return;
		}

		http_response_code(403);
		$this->app->response()->status(403);
		$this->app->render('errors/403');
		exit;
	}
}
