<?php

namespace app\controllers;

use app\helpers\Csrf;
use flight\Engine;
use Flight;

class AuthController
{
	private Engine $app;

	public function __construct(Engine $app)
	{
		$this->app = $app;
	}

	public function loginForm(): void
	{
		$this->ensureSession();
		if (!empty($_SESSION['utilisateur_id'])) {
			$this->app->redirect('/');
			return;
		}
		$this->ensureDefaultAdmin();
		$flash = $_SESSION['flash'] ?? null;
		unset($_SESSION['flash']);
		$this->app->render('auth/login', [
			'csrf' => Csrf::token(),
			'flash' => $flash,
			'email' => '',
			'error' => null,
			'hasUsers' => $this->hasUsers(),
		]);
	}

	public function login(): void
	{
		$this->ensureSession();
		if (!Csrf::isValid($_POST['csrf_token'] ?? null)) {
			$this->renderLogin('', 'La session du formulaire a expiré. Rechargez la page.');
			return;
		}

		$email = trim((string) ($_POST['email'] ?? ''));
		$password = (string) ($_POST['mot_de_passe'] ?? '');

		if ($email === '' || $password === '') {
			$this->renderLogin($email, 'Veuillez saisir votre e-mail et votre mot de passe.');
			return;
		}

		$stmt = Flight::db()->prepare(
			'SELECT u.id, u.nom_complet, u.email, u.mot_de_passe_hache, u.est_actif, r.nom AS role
			FROM utilisateurs u JOIN roles r ON r.id = u.role_id
			WHERE u.email = :email LIMIT 1'
		);
		$stmt->execute(['email' => $email]);
		$user = $stmt->fetch(\PDO::FETCH_ASSOC);

		if (!$user || (int) $user['est_actif'] !== 1 || !password_verify($password, $user['mot_de_passe_hache'])) {
			$this->renderLogin($email, 'Identifiants invalides ou compte inactif.');
			return;
		}

		session_regenerate_id(true);
		$_SESSION['utilisateur_id'] = (int) $user['id'];
		$_SESSION['flash'] = ['type' => 'success', 'message' => 'Connexion réussie.'];
		$this->app->redirect('/');
	}

	public function logout(): void
	{
		$this->ensureSession();
		if (!Csrf::isValid($_POST['csrf_token'] ?? null)) {
			$this->app->halt(403, 'La session du formulaire a expiré. Rechargez la page.');
		}
		$_SESSION = [];
		if (session_status() === PHP_SESSION_ACTIVE) {
			session_destroy();
		}
		$this->app->redirect('/login');
	}

	private function renderLogin(string $email, string $error): void
	{
		$this->app->render('auth/login', [
			'csrf' => Csrf::token(),
			'flash' => null,
			'email' => $email,
			'error' => $error,
			'hasUsers' => $this->hasUsers(),
		]);
	}

	private function hasUsers(): bool
	{
		$stmt = Flight::db()->query('SELECT COUNT(*) FROM utilisateurs');
		return (int) $stmt->fetchColumn() > 0;
	}

	private function ensureDefaultAdmin(): void
	{
		if ($this->hasUsers()) {
			return;
		}
		$roleId = (int) Flight::db()->query("SELECT id FROM roles WHERE nom = 'administrateur' LIMIT 1")->fetchColumn();
		if ($roleId < 1) {
			return;
		}
		$stmt = Flight::db()->prepare(
			'INSERT INTO utilisateurs (role_id, nom_complet, email, mot_de_passe_hache, est_actif)
			VALUES (:role_id, :nom_complet, :email, :mot_de_passe_hache, 1)'
		);
		$stmt->execute([
			'role_id' => $roleId,
			'nom_complet' => 'Administrateur',
			'email' => 'admin@clinique.local',
			'mot_de_passe_hache' => password_hash('admin1234', PASSWORD_DEFAULT),
		]);
	}

	private function ensureSession(): void
	{
		if (session_status() === PHP_SESSION_NONE) {
			ini_set('session.use_strict_mode', '1');
			session_set_cookie_params([
				'httponly' => true,
				'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
				'samesite' => 'Lax',
			]);
			session_start();
		}
	}
}
