<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\RoleModel;
use app\models\UtilisateurModel;
use PDOException;
use Throwable;

class AuthController extends BaseController
{
	public function afficherInscription(): void
	{
		$this->redirigerSiConnecte();

		$this->rendre('auth/inscription', [
			'erreurs' => erreurs_formulaire(),
			'anciennes' => anciennes_donnees(),
		]);
	}

	public function inscrire(): void
	{
		$this->redirigerSiConnecte();

		verifier_csrf('/inscription');

		$nomComplet = champ_post('nom_complet');
		$email = champ_post('email');
		$motDePasse = champ_post_brut('mot_de_passe');

		$erreurs = [];

		if (longueur_valide($nomComplet, 2, 120) === false) {
			$erreurs['nom_complet'] = 'Le nom complet doit contenir entre 2 et 120 caractères.';
		}

		if (email_valide($email) === false || longueur_valide($email, 3, 190) === false) {
			$erreurs['email'] = 'Veuillez saisir une adresse e-mail valide.';
		}

		$erreurMotDePasse = erreur_mot_de_passe($motDePasse);
		if ($erreurMotDePasse !== null) {
			$erreurs['mot_de_passe'] = $erreurMotDePasse;
		}

		$modele = new UtilisateurModel($this->app->db());

		if (!isset($erreurs['email']) && $modele->emailExiste($email)) {
			$erreurs['email'] = 'Cette adresse e-mail est déjà utilisée.';
		}

		$isAjax = strpos($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '', 'XMLHttpRequest') !== false;

		if ($erreurs !== []) {
			if ($isAjax) {
				http_response_code(400);
				echo json_encode(['errors' => $erreurs]);
				exit;
			}
			rediriger_avec_erreurs('/inscription', $erreurs, [
				'nom_complet' => $nomComplet,
				'email' => $email,
			]);
		}

		$roleModele = new RoleModel($this->app->db());
		$role = $roleModele->trouverParNom('utilisateur');

		if ($role === null) {
			error_log('Rôle « utilisateur » absent de la table roles.');
			if ($isAjax) {
				http_response_code(500);
				echo json_encode(['error' => 'Une erreur est survenue. Veuillez réessayer plus tard.']);
				exit;
			}
			flash('error', 'Une erreur est survenue. Veuillez réessayer plus tard.');
			$this->app->redirect('/inscription');
			exit;
		}

		try {
			$id = $modele->creer(
				$nomComplet,
				$email,
				password_hash($motDePasse, PASSWORD_DEFAULT),
				(int) $role['id'],
				1,
				false
			);
		} catch (PDOException $exception) {
			error_log('Inscription impossible : ' . $exception->getMessage());
			if ($isAjax) {
				http_response_code(500);
				echo json_encode(['error' => 'Cette adresse e-mail est déjà utilisée ou une erreur est survenue.']);
				exit;
			}
			flash('error', 'Cette adresse e-mail est déjà utilisée ou une erreur est survenue.');
			$this->app->redirect('/inscription');
			exit;
		}

		journaliser('inscription', 'utilisateurs', $id, 'Inscription via le formulaire public.');

		// Envoi du lien de vérification : l'adresse doit être confirmée avant la connexion.
		$jetonVerification = jwt_generer([
			'sub' => $id,
			'email' => $email,
			'purpose' => 'verification_email',
		], 86400);

		$lienVerification = '/verifier-email?jeton=' . rawurlencode($jetonVerification);

		envoyer_mail(
			$email,
			'Vérifiez votre adresse e-mail',
			"Bienvenue sur VetCare.\n"
			. "Pour activer votre compte, ouvrez ce lien :\n"
			. $lienVerification . "\n\n"
			. "Ce lien expire dans 24 heures. Si vous n'êtes pas à l'origine de cette inscription, ignorez cet e-mail."
		);

		// Le jeton est aussi mis à disposition sur la page /verifier-email.
		$_SESSION['dernier_jeton_verification'] = [
			'email' => $email,
			'jeton' => $jetonVerification,
			'lien' => $lienVerification,
		];

		$message = 'Votre compte a été créé. Un jeton de vérification (JWT) a été généré. Consultez la page /verifier-email pour récupérer votre jeton, puis connectez-vous.';

		if ($isAjax) {
			echo json_encode([
				'success' => true,
				'message' => $message,
				'redirect' => '/connexion',
				'verification_token' => $jetonVerification,
				'verification_url' => $lienVerification,
			]);
		} else {
			flash('success', $message);
			$this->app->redirect('/connexion');
		}
		exit;
	}

	public function afficherConnexion(): void
	{
		$this->redirigerSiConnecte();

		$this->rendre('auth/connexion', [
			'erreurs' => erreurs_formulaire(),
			'anciennes' => anciennes_donnees(),
		]);
	}

	public function connecter(): void
	{
		$this->redirigerSiConnecte();

		verifier_csrf('/connexion');

		$email = champ_post('email');
		$motDePasse = champ_post_brut('mot_de_passe');
		$isAjax = strpos($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '', 'XMLHttpRequest') !== false;

		$erreurs = [];
		if ($email === '') {
			$erreurs['email'] = 'Veuillez renseigner votre adresse e-mail.';
		} elseif (email_valide($email) === false) {
			$erreurs['email'] = 'Veuillez saisir une adresse e-mail valide.';
		}
		if ($motDePasse === '') {
			$erreurs['mot_de_passe'] = 'Veuillez renseigner votre mot de passe.';
		}

		if ($erreurs !== []) {
			if ($isAjax) {
				http_response_code(400);
				echo json_encode(['errors' => $erreurs]);
				exit;
			}
			rediriger_avec_erreurs('/connexion', $erreurs, ['email' => $email]);
		}

		$modele = new UtilisateurModel($this->app->db());
		$compte = $modele->trouverParEmail($email);

		// Message volontairement identique dans les deux cas (pas d'énumération de comptes).
		$passwordOk = $compte !== null && password_verify($motDePasse, (string) $compte['mot_de_passe_hache']);

		if ($compte === null || $passwordOk === false) {
			journaliser(
				'connexion_echouee',
				'utilisateurs',
				$compte === null ? null : (int) $compte['id'],
				'E-mail ou mot de passe incorrect.'
			);
			if ($isAjax) {
				http_response_code(401);
				echo json_encode(['errors' => ['mot_de_passe' => 'E-mail ou mot de passe incorrect.']]);
				exit;
			}
			rediriger_avec_erreurs('/connexion', ['mot_de_passe' => 'E-mail ou mot de passe incorrect.'], ['email' => $email]);
		}

		// Compte inactif
		if ($compte['est_actif'] !== 1) {
			journaliser('connexion_refusee', 'utilisateurs', (int) $compte['id'], 'Compte inactif.');
			if ($isAjax) {
				http_response_code(403);
				echo json_encode(['error' => 'Votre compte est inactif. Veuillez contacter un administrateur.']);
				exit;
			}
			flash('error', 'Votre compte est inactif. Veuillez contacter un administrateur.');
			$this->app->redirect('/connexion');
			exit;
		}

		// Adresse e-mail non vérifiée : la connexion est refusée.
		if ($compte['date_verification_email'] === null) {
			journaliser('connexion_refusee', 'utilisateurs', (int) $compte['id'], 'Adresse e-mail non vérifiée.');
			if ($isAjax) {
				http_response_code(403);
				echo json_encode(['error' => 'Votre adresse e-mail n’est pas encore vérifiée. Consultez le lien reçu ou demandez-en un nouveau.']);
				exit;
			}
			flash('error', 'Votre adresse e-mail n’est pas encore vérifiée. Consultez le lien reçu ou demandez-en un nouveau.');
			$this->app->redirect('/verifier-email');
			exit;
		}

		// Régénérer l'ID de session
		session_regenerate_id(true);

		// Connecter l'utilisateur
		$_SESSION['utilisateur'] = [
			'id' => $compte['id'],
			'email' => $compte['email'],
			'role' => $compte['role'],
		];

		// Charger les préférences serveur (langue, notifications).
		try {
			$preferences = new \app\models\PreferenceModel($this->app->db());
			$_SESSION['preferences'] = $preferences->getForUser((int) $compte['id']);
			$_SESSION['preferences']['user_id'] = (int) $compte['id'];
		} catch (\Throwable $e) {
			$_SESSION['preferences'] = ['langue' => 'fr', 'notifications_activees' => 1, 'user_id' => (int) $compte['id']];
		}

		// Journaliser la connexion
		journaliser('connexion', 'utilisateurs', $compte['id'], 'Connexion réussie.');

		$destination = $this->destinationApresConnexion((string) $compte['role']);

		if ($isAjax) {
			echo json_encode(['success' => true, 'redirect' => $destination, 'message' => 'Connexion réussie.']);
		} else {
			$this->app->redirect($destination);
		}
		exit;
	}

	public function deconnecter(): void
	{
		if (!est_connecte()) {
			$this->app->redirect('/connexion');
			exit;
		}

		// Journaliser la déconnexion
		journaliser('déconnexion', 'utilisateurs', (int) $_SESSION['utilisateur']['id'], 'Déconnexion.');

		// Détruire la session
		$_SESSION = [];
		session_destroy();

		$isAjax = strpos($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '', 'XMLHttpRequest') !== false;
		if ($isAjax) {
			echo json_encode(['success' => true, 'message' => 'Déconnexion réussie.']);
		} else {
			$this->app->redirect('/connexion');
		}
		exit;
	}

	public function oublierMotDePasse(): void
	{
		$this->rendre('auth/mot-de-passe-oublie', ['erreurs' => erreurs_formulaire()]);
	}

	public function oubliMotDePasse(): void
	{
		verifier_csrf('/mot-de-passe-oublie');

		$email = champ_post('email');
		$erreurs = [];

		if (email_valide($email) === false) {
			$erreurs['email'] = 'Veuillez saisir une adresse e-mail valide.';
		}

		$isAjax = strpos($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '', 'XMLHttpRequest') !== false;

		if ($erreurs !== []) {
			if ($isAjax) {
				http_response_code(400);
				echo json_encode(['errors' => $erreurs]);
				exit;
			}
			rediriger_avec_erreurs('/mot-de-passe-oublie', $erreurs, ['email' => $email]);
		}

		$modele = new UtilisateurModel($this->app->db());
		$utilisateur = $modele->trouverParEmail($email);

		// Message identique que le compte existe ou non (pas d'énumération).
		$message = 'Si cette adresse e-mail est enregistrée, un lien de réinitialisation vous a été envoyé.';

		if ($utilisateur !== null) {
			try {
				$jeton = $modele->genererTokenReinitialisation($email);
				if ($jeton !== null) {
					envoyer_mail(
						$email,
						'Réinitialisation de votre mot de passe',
						"Une demande de réinitialisation a été faite pour votre compte VetCare.\n"
						. "Ouvrez ce lien pour choisir un nouveau mot de passe :\n"
						. '/reset-mot-de-passe/' . $jeton . "\n\n"
						. "Ce lien expire dans 1 heure et ne peut être utilisé qu'une fois. Si vous n'êtes pas à l'origine de cette demande, ignorez cet e-mail."
					);
				} else {
					error_log('Limite de demandes de réinitialisation atteinte pour ' . $email);
				}
			} catch (Throwable $exception) {
				error_log('Génération du lien de réinitialisation impossible : ' . $exception->getMessage());
			}
		}

		if ($isAjax) {
			echo json_encode(['success' => true, 'message' => $message]);
		} else {
			flash('info', $message);
			$this->app->redirect('/mot-de-passe-oublie');
		}
		exit;
	}

	public function resetMotDePasse(string $jeton): void
	{
		if ($this->validerJetonReset($jeton) === null) {
			$this->introuvable();
		}

		$this->rendre('auth/reset-mot-de-passe', [
			'jeton' => $jeton,
			'erreurs' => erreurs_formulaire(),
		]);
	}

	public function appliquerResetMotDePasse(string $jeton): void
	{
		verifier_csrf('/reset-mot-de-passe/' . $jeton);

		$nouveauMotDePasse = champ_post_brut('nouveau_mot_de_passe');
		$confirmation = champ_post_brut('confirmation');

		$erreurs = [];

		$erreurMotDePasse = erreur_mot_de_passe($nouveauMotDePasse);
		if ($erreurMotDePasse !== null) {
			$erreurs['nouveau_mot_de_passe'] = $erreurMotDePasse;
		} elseif (confirmation_valide($nouveauMotDePasse, $confirmation) === false) {
			$erreurs['confirmation'] = 'La confirmation ne correspond pas au nouveau mot de passe.';
		}

		$validation = $this->validerJetonReset($jeton);
		if ($validation === null) {
			$erreurs['token'] = 'Lien de réinitialisation invalide ou expiré.';
		}

		$isAjax = strpos($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '', 'XMLHttpRequest') !== false;

		if ($erreurs !== []) {
			if ($isAjax) {
				http_response_code(400);
				echo json_encode(['errors' => $erreurs]);
				exit;
			}
			rediriger_avec_erreurs('/reset-mot-de-passe/' . $jeton, $erreurs);
		}

		$modele = new UtilisateurModel($this->app->db());

		try {
			$modele->mettreAJourMotDePasse(
				$validation['utilisateur_id'],
				password_hash($nouveauMotDePasse, PASSWORD_DEFAULT)
			);
			$modele->marquerTokenUtilise($validation['jeton_id']);
		} catch (PDOException $exception) {
			error_log('Réinitialisation du mot de passe impossible : ' . $exception->getMessage());
			if ($isAjax) {
				http_response_code(500);
				echo json_encode(['error' => 'Impossible de réinitialiser le mot de passe. Veuillez réessayer.']);
				exit;
			}
			flash('error', 'Impossible de réinitialiser le mot de passe. Veuillez réessayer.');
			$this->app->redirect('/reset-mot-de-passe/' . $jeton);
			exit;
		}

		journaliser(
			'modification',
			'utilisateurs',
			$validation['utilisateur_id'],
			'Réinitialisation du mot de passe.'
		);

		if ($isAjax) {
			echo json_encode([
				'success' => true,
				'message' => 'Votre mot de passe a été mis à jour. Vous pouvez vous connecter.',
				'redirect' => '/connexion',
			]);
		} else {
			flash('success', 'Votre mot de passe a été mis à jour. Vous pouvez vous connecter.');
			$this->app->redirect('/connexion');
		}
		exit;
	}

	public function afficherVerificationEmail(): void
	{
		$jeton = trim((string) ($_GET['jeton'] ?? ''));
		if ($jeton !== '') {
			$this->verifierEmail($jeton);
			return;
		}

		$dernierJeton = $_SESSION['dernier_jeton_verification'] ?? null;

		$this->rendre('auth/verifier-email', [
			'erreurs' => erreurs_formulaire(),
			'valeurs' => anciennes_donnees(),
			'dernier_jeton' => $dernierJeton,
		]);
	}

	public function renvoyerVerificationEmail(): void
	{
		verifier_csrf('/verifier-email');

		$email = champ_post('email');
		$erreurs = [];
		if (email_valide($email) === false) {
			$erreurs['email'] = 'Veuillez saisir une adresse e-mail valide.';
		}

		$isAjax = strpos($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '', 'XMLHttpRequest') !== false;

		if ($erreurs !== []) {
			if ($isAjax) {
				http_response_code(400);
				echo json_encode(['errors' => $erreurs]);
				exit;
			}
			rediriger_avec_erreurs('/verifier-email', $erreurs, ['email' => $email]);
		}

		$modele = new UtilisateurModel($this->app->db());
		$utilisateur = $modele->trouverParEmail($email);

		// Même message que le compte existe ou non (pas d'énumération).
		$message = 'Si cette adresse est enregistrée et non vérifiée, un nouveau lien vous a été envoyé.';

		if ($utilisateur !== null && $utilisateur['date_verification_email'] === null) {
			$jeton = jwt_generer([
				'sub' => (int) $utilisateur['id'],
				'email' => (string) $utilisateur['email'],
				'purpose' => 'verification_email',
			], 86400);

			$lienVerification = '/verifier-email?jeton=' . rawurlencode($jeton);

			envoyer_mail(
				$email,
				'Vérifiez votre adresse e-mail',
				"Voici un nouveau lien pour vérifier votre adresse :\n"
				. $lienVerification . "\n\n"
				. "Ce lien expire dans 24 heures."
			);

			// Jeton mis à disposition sur /verifier-email.
			$_SESSION['dernier_jeton_verification'] = [
				'email' => (string) $utilisateur['email'],
				'jeton' => $jeton,
				'lien' => $lienVerification,
			];
		}

		if ($isAjax) {
			echo json_encode(['success' => true, 'message' => $message]);
		} else {
			flash('info', $message);
			$this->app->redirect('/verifier-email');
		}
		exit;
	}

	public function verifierEmail(string $jeton): void
	{
		$modele = new UtilisateurModel($this->app->db());
		$validation = null;

		// Nouveau format : JWT (reçu lors de l'inscription / page de vérification).
		if (substr_count($jeton, '.') === 2) {
			$payload = jwt_verifier_token($jeton);
			if (
				is_array($payload)
				&& ($payload['purpose'] ?? '') === 'verification_email'
				&& isset($payload['sub'], $payload['email'])
			) {
				$utilisateurId = (int) $payload['sub'];
				$emailCible = (string) $payload['email'];
				$compte = $modele->trouverParId($utilisateurId);
				if ($compte !== null && strcasecmp((string) $compte['email'], $emailCible) === 0) {
					$validation = [
						'utilisateur_id' => $utilisateurId,
						'email_cible' => $emailCible,
						'jeton_id' => null,
					];
				}
			}
		} else {
			// Ancien format : jeton hexadécimal stocké en base.
			if ($jeton === '' || strlen($jeton) % 2 !== 0 || !ctype_xdigit($jeton)) {
				$this->introuvable();
			}

			$brut = hex2bin($jeton);
			if ($brut === false) {
				$this->introuvable();
			}

			$validation = $modele->verifierTokenVerificationEmail(hash('sha256', $brut));
		}

		if ($validation === null) {
			$this->rendre('auth/verifier-email', [
				'erreurs' => ['token' => 'Ce lien de vérification est invalide ou expiré.'],
				'valeurs' => [],
				'dernier_jeton' => $_SESSION['dernier_jeton_verification'] ?? null,
			]);
			return;
		}

		try {
			$modele->marquerEmailVerifie($validation['utilisateur_id'], $validation['email_cible']);
			if (!empty($validation['jeton_id'])) {
				$modele->marquerTokenVerificationUtilise((int) $validation['jeton_id']);
			}
		} catch (PDOException $exception) {
			if (!empty($validation['jeton_id'])) {
				$modele->marquerTokenVerificationUtilise((int) $validation['jeton_id']);
			}
			error_log('Vérification e-mail impossible : ' . $exception->getMessage());
			$this->rendre('auth/verifier-email', [
				'erreurs' => ['token' => 'Cette adresse e-mail est déjà utilisée par un autre compte.'],
				'valeurs' => [],
				'dernier_jeton' => $_SESSION['dernier_jeton_verification'] ?? null,
			]);
			return;
		}

		journaliser('verification_email', 'utilisateurs', $validation['utilisateur_id'], 'Adresse e-mail vérifiée.');
		unset($_SESSION['dernier_jeton_verification']);

		$connecte = utilisateur_connecte();
		if ($connecte !== null && (int) $connecte['id'] === $validation['utilisateur_id']) {
			$compte = $modele->trouverParId($validation['utilisateur_id']);
			if ($compte !== null) {
				$_SESSION['utilisateur'] = session_utilisateur_depuis_ligne($compte);
			}
		}

		flash('success', 'Votre adresse e-mail a été vérifiée. Vous pouvez vous connecter.');
		$this->app->redirect($connecte !== null ? '/profil' : '/connexion');
		exit;
	}

	/**
	 * Vérifie un jeton de réinitialisation reçu dans l'URL (hexadécimal).
	 *
	 * @return array{utilisateur_id: int, email: string, jeton_id: int}|null
	 */
	private function validerJetonReset(string $jeton): ?array
	{
		if ($jeton === '' || strlen($jeton) % 2 !== 0 || !ctype_xdigit($jeton)) {
			return null;
		}

		$brut = hex2bin($jeton);
		if ($brut === false) {
			return null;
		}

		$modele = new UtilisateurModel($this->app->db());

		return $modele->verifierTokenReinitialisation(hash('sha256', $brut));
	}

	/**
	 * Destination après connexion selon le rôle.
	 * Le tableau de bord est réservé aux gestionnaires et administrateurs.
	 */
	private function destinationApresConnexion(string $role): string
	{
		return in_array($role, ['gestionnaire', 'administrateur'], true)
			? '/dashboard'
			: '/clients';
	}

	/**
	 * Empêche un utilisateur déjà connecté d'accéder aux pages visiteurs
	 * (connexion / inscription) et le renvoie vers son espace.
	 */
	private function redirigerSiConnecte(): void
	{
		$utilisateur = utilisateur_connecte();

		if ($utilisateur !== null) {
			$this->app->redirect($this->destinationApresConnexion((string) $utilisateur['role']));
			exit;
		}
	}
}