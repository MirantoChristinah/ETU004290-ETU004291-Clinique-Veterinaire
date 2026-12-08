<?php

namespace app\middlewares;

use flight\Engine;
use Flight;

class SessionAuthMiddleware
{
	private Engine $app;

	public function __construct(Engine $app)
	{
		$this->app = $app;
	}

	public function before(array $params): void
	{
		if (session_status() === PHP_SESSION_NONE) {
			ini_set('session.use_strict_mode', '1');
			session_set_cookie_params([
				'httponly' => true,
				'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
				'samesite' => 'Lax',
			]);
			if (!session_start()) {
				$this->app->halt(500, 'Impossible de démarrer la session.');
			}
		}

		$userId = filter_var($_SESSION['utilisateur_id'] ?? null, FILTER_VALIDATE_INT);
		if (!$userId) {
			$this->redirectToLogin('Connexion requise.');
			return;
		}

		$stmt = Flight::db()->prepare(
			'SELECT u.id, u.nom_complet, u.email, r.nom AS role
			FROM utilisateurs u JOIN roles r ON r.id = u.role_id
			WHERE u.id = :id AND u.est_actif = 1'
		);
		$stmt->execute(['id' => $userId]);
		$user = $stmt->fetch(\PDO::FETCH_ASSOC);
		if (!$user) {
			unset($_SESSION['utilisateur_id']);
			$this->redirectToLogin('La session n’est plus valide. Veuillez vous reconnecter.');
			return;
		}
		$this->app->set('current_user', $user);
	}

	private function redirectToLogin(string $message): void
	{
		$_SESSION['flash'] = ['type' => 'error', 'message' => $message];
		$this->app->redirect('/login');
	}
}
