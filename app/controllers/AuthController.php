<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\RoleModel;
use app\models\UtilisateurModel;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PDOException;
require __DIR__ . '/../../vendor/autoload.php';

class AuthController extends BaseController
{
	public function afficherInscription(): void
	{
		if (est_connecte()) {
			$this->app->redirect('/accueil');
			exit;
		}

		$this->rendre('auth/inscription', [
			'erreurs' => erreurs_formulaire(),
			'anciennes' => anciennes_donnees(),
		]);
	}

	public function inscrire(): void
	{
		if (est_connecte()) {
			$this->app->redirect('/accueil');
			exit;
		}

		verifier_csrf('/inscription');

		$nomComplet = champ_post('nom_complet');
		$email = champ_post('email');
		$motDePasse = champ_post_brut('mot_de_passe');
		$confirmation = champ_post_brut('confirmation');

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
		} elseif (confirmation_valide($motDePasse, $confirmation) === false) {
			$erreurs['confirmation'] = 'Les deux mots de passe ne correspondent pas.';
		}

		$modele = new UtilisateurModel($this->app->db());

		if (!isset($erreurs['email']) && $modele->emailExiste($email)) {
			$erreurs['email'] = 'Cette adresse e-mail est déjà utilisée.';
		}

		if ($erreurs !== []) {
			rediriger_avec_erreurs('/inscription', $erreurs, [
				'nom_complet' => $nomComplet,
				'email' => $email,
			]);
		}

		$roleModele = new RoleModel($this->app->db());
		$role = $roleModele->trouverParNom('utilisateur');

		if ($role === null) {
			error_log('Rôle « utilisateur » absent de la table roles.');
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
				1
			);
		} catch (PDOException $exception) {
			error_log('Inscription impossible : ' . $exception->getMessage());
			flash('error', 'Cette adresse e-mail est déjà utilisée ou une erreur est survenue.');
			$this->app->redirect('/inscription');
			exit;
		}

		journaliser('inscription', 'utilisateurs', $id, 'Inscription via le formulaire public.');
		flash('success', 'Votre compte a été créé. Vous pouvez maintenant vous connecter.');
		$this->app->redirect('/connexion');
		exit;
	}

	public function afficherConnexion(): void
	{
		if (est_connecte()) {
			$this->app->redirect('/accueil');
			exit;
		}

		$this->rendre('auth/connexion');
	}

	public function connecter(): void
	{
		if (est_connecte()) {
			$this->app->redirect('/accueil');
			exit;
		}

		verifier_csrf('/connexion');

		$email = champ_post('email');
		$motDePasse = champ_post_brut('mot_de_passe');

		if ($email === '' || $motDePasse === '') {
			flash('error', 'Veuillez renseigner votre adresse e-mail et votre mot de passe.');
			$this->app->redirect('/connexion');
			exit;
		}

		$modele = new UtilisateurModel($this->app->db());
		$compte = $modele->trouverParEmail($email);

		// Message volontairement identique dans les deux cas (pas d'énumération de comptes).
		if (
			$compte === null
			|| password_verify($motDePasse, (string) $compte['mot_de_passe_hache']) === false
		) {
			flash('error', 'E-mail ou mot de passe incorrect.');
			$this->app->redirect('/connexion');
			exit;
		}

		if ((int) $compte['est_actif'] !== 1) {
			flash('error', 'Ce compte est désactivé. Veuillez contacter l’administrateur.');
			$this->app->redirect('/connexion');
			exit;
		}

		// Nouvel identifiant de session après authentification (anti-fixation).
		session_regenerate_id(true);
		unset($_SESSION['_csrf']);

		$_SESSION['utilisateur'] = session_utilisateur_depuis_ligne($compte);

		// Rehachage transparent si l'algorithme par défaut a évolué.
		if (password_needs_rehash((string) $compte['mot_de_passe_hache'], PASSWORD_DEFAULT)) {
			$modele->mettreAJourMotDePasse(
				(int) $compte['id'],
				password_hash($motDePasse, PASSWORD_DEFAULT)
			);
		}

		journaliser('connexion', 'utilisateurs', (int) $compte['id']);
		flash('success', 'Bienvenue ' . $compte['nom_complet'] . ' !');
		$this->app->redirect('/accueil');
		exit;
	}

	public function deconnecter(): void
	{
		verifier_csrf('/connexion');

		$utilisateur = utilisateur_connecte();

		if ($utilisateur !== null) {
			journaliser('deconnexion', 'utilisateurs', (int) $utilisateur['id']);
		}

		vider_session_utilisateur();

		if (session_status() === PHP_SESSION_ACTIVE) {
			session_regenerate_id(true);
		}

		flash('success', 'Vous êtes déconnecté.');
		$this->app->redirect('/connexion');
		exit;
	}

	public function oublierMotDePasse(): void
	{
		if (est_connecte()) {
			$this->app->redirect('/accueil');
			exit;
		}

		$modele = new UtilisateurModel($this->app->db());

		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			verifier_csrf('/mot-de-passe-oublie');

			$email = champ_post('email');

			if (email_valide($email) === false) {
				flash('error', 'Veuillez saisir une adresse e-mail valide.');
				$this->app->redirect('/mot-de-passe-oublie');
				exit;
			}

			// On vérifie que le compte existe (mais on renvoie toujours le même message).
			$compte = $modele->trouverParEmail($email);

			if ($compte === null) {
				// Message identique quel que soit le cas (pas d'énumération de comptes).
				flash('info', 'Si cette adresse e-mail est enregistrée, un lien de réinitialisation vous a été envoyé.');
				$this->app->redirect('/mot-de-passe-oublie');
				exit;
			}

			// Génération du jeton et envoi de l'e-mail.
			try {
				$jeton = $modele->genererTokenReinitialisation($email);

				// Configuration PHPMailer via variables d'environnement.
				$mail = new PHPMailer(true);

				$mail->isSMTP();
				$mail->Host = getenv('SMTP_HOST') ?: 'smtp.example.com';
				$mail->SMTPAuth = true;
				$mail->Username = getenv('SMTP_USERNAME') ?: 'user@example.com';
				$mail->Password = getenv('SMTP_PASSWORD') ?: 'votre_mot_de_passe';
				$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
				$mail->Port = (int) (getenv('SMTP_PORT') ?: 587);

				$mail->setFrom(getenv('SMTP_FROM') ?: 'no-reply@clinique.test', 'Clinique Vétérinaire');
				$mail->addAddress($compte['email']);
				$mail->isHTML(false);
				$mail->Subject = 'Réinitialisation de votre mot de passe';
				$mail->Body = "Bonjour " . e($compte['nom_complet']) . ",\n\n";
				$mail->Body .= "Vous avez demandé la réinitialisation de votre mot de passe.\n";
				$mail->Body .= "Cliquez sur le lien suivant pour définir un nouveau mot de passe (validité : 1 heure) :\n";
				$mail->Body .= "http://" . $_SERVER['HTTP_HOST'] . "/reset-mot-de-passe/" . $jeton . "\n\n";
				$mail->Body .= "Cordialement,\nL'équipe de la Clinique Vétérinaire\n";

				$mail->send();

				flash('info', 'Si cette adresse e-mail est enregistrée, un lien de réinitialisation vous a été envoyé.');
			} catch (Exception $e) {
				error_log('Erreur envoi e-mail : ' . $e->getMessage());
				flash('error', 'Une erreur est survenue lors de l\'envoi de l\'e-mail. Veuillez réessayer plus tard.');
			}

			$this->app->redirect('/mot-de-passe-oublie');
			exit;
		}

		$this->rendre('auth/mot-de-passe-oublie');
	}

	public function oubliMotDePasse(): void
	{
		if (est_connecte()) {
			$this->app->redirect('/accueil');
			exit;
		}

		$modele = new UtilisateurModel($this->app->db());

		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			verifier_csrf('/mot-de-passe-oublie');

			$email = champ_post('email');

			if (email_valide($email) === false) {
				flash('error', 'Veuillez saisir une adresse e-mail valide.');
				$this->app->redirect('/mot-de-passe-oublie');
				exit;
			}

			// On vérifie que le compte existe (mais on renvoie toujours le même message).
			$compte = $modele->trouverParEmail($email);

			if ($compte === null) {
				// Message identique quel que soit le cas (pas d'énumération de comptes).
				flash('info', 'Si cette adresse e-mail est enregistrée, un lien de réinitialisation vous a été envoyé.');
				$this->app->redirect('/mot-de-passe-oublie');
				exit;
			}

			// Génération du jeton et envoi de l'e-mail.
			try {
				$jeton = $modele->genererTokenReinitialisation($email);

				// Configuration PHPMailer via variables d'environnement.
				$mail = new PHPMailer(true);

				$mail->isSMTP();
				$mail->Host = getenv('SMTP_HOST') ?: 'smtp.example.com';
				$mail->SMTPAuth = true;
				$mail->Username = getenv('SMTP_USERNAME') ?: 'user@example.com';
				$mail->Password = getenv('SMTP_PASSWORD') ?: 'votre_mot_de_passe';
				$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
				$mail->Port = (int) (getenv('SMTP_PORT') ?: 587);

				$mail->setFrom(getenv('SMTP_FROM') ?: 'no-reply@clinique.test', 'Clinique Vétérinaire');
				$mail->addAddress($compte['email']);
				$mail->isHTML(false);
				$mail->Subject = 'Réinitialisation de votre mot de passe';
				$mail->Body = "Bonjour " . e($compte['nom_complet']) . ",\n\n";
				$mail->Body .= "Vous avez demandé la réinitialisation de votre mot de passe.\n";
				$mail->Body .= "Cliquez sur le lien suivant pour définir un nouveau mot de passe (validité : 1 heure) :\n";
				$mail->Body .= "http://" . $_SERVER['HTTP_HOST'] . "/reset-mot-de-passe/" . $jeton . "\n\n";
				$mail->Body .= "Cordialement,\nL'équipe de la Clinique Vétérinaire\n";

				$mail->send();

				flash('info', 'Si cette adresse e-mail est enregistrée, un lien de réinitialisation vous a été envoyé.');
			} catch (Exception $e) {
				error_log('Erreur envoi e-mail : ' . $e->getMessage());
				flash('error', 'Une erreur est survenue lors de l\'envoi de l\'e-mail. Veuillez réessayer plus tard.');
			}

			$this->app->redirect('/mot-de-passe-oublie');
			exit;
		}

		$this->rendre('auth/mot-de-passe-oublie', ['erreurs' => []]);
	}

	public function resetMotDePasse(string $jeton): void
	{
		if (est_connecte()) {
			$this->app->redirect('/accueil');
			exit;
		}

		$modele = new UtilisateurModel($this->app->db());

		// Vérifier le jeton (hash SHA-256 stocké en base).
		$jetonHash = hash('sha256', $jeton);
		$validation = $modele->verifierTokenReinitialisation($jetonHash);

		if ($validation === null) {
			// Jeton invalide, expiré ou déjà utilisé.
			flash('error', 'Ce lien de réinitialisation est invalide ou a déjà été utilisé.');
			$this->app->redirect('/mot-de-passe-oublie');
			exit;
		}

	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			verifier_csrf('/reset-mot-de-passe');

			$nouveauMotDePasse = champ_post_brut('nouveau_mot_de_passe');
			$confirmation = champ_post_brut('confirmation');

			if (mb_strlen($nouveauMotDePasse) < 8) {
				flash('error', 'Le nouveau mot de passe doit contenir au moins 8 caractères.');
				$this->rendre('auth/reset-mot-de-passe', [
					'jeton' => $jeton,
					'email' => $validation['email'],
					'utilisateur_id' => $validation['utilisateur_id'],
					'jeton_id' => $validation['jeton_id'],
				]);
				exit;
			}

			$erreurMotDePasse = erreur_mot_de_passe($nouveauMotDePasse);
			if ($erreurMotDePasse !== null) {
				flash('error', $erreurMotDePasse);
				$this->rendre('auth/reset-mot-de-passe', [
					'jeton' => $jeton,
					'email' => $validation['email'],
					'utilisateur_id' => $validation['utilisateur_id'],
					'jeton_id' => $validation['jeton_id'],
				]);
				exit;
			} elseif (confirmation_valide($nouveauMotDePasse, $confirmation) === false) {
				flash('error', 'La confirmation ne correspond pas au nouveau mot de passe.');
				$this->rendre('auth/reset-mot-de-passe', [
					'jeton' => $jeton,
					'email' => $validation['email'],
					'utilisateur_id' => $validation['utilisateur_id'],
					'jeton_id' => $validation['jeton_id'],
				]);
				exit;
			}

			try {
				// Mise à jour du mot de passe.
				$modele->mettreAJourMotDePasse(
					$validation['utilisateur_id'],
					password_hash($nouveauMotDePasse, PASSWORD_DEFAULT)
				);

				// Marquer le jeton comme utilisé.
				$modele->marquerTokenUtilise($validation['jeton_id']);

				flash('success', 'Votre mot de passe a été modifié avec succès. Vous pouvez maintenant vous connecter.');
				$this->app->redirect('/connexion');
				exit;
			} catch (Throwable $exception) {
				error_log('Impossible de mettre à jour le mot de passe : ' . $exception->getMessage());
				flash('error', 'Impossible de modifier le mot de passe pour le moment. Veuillez réessayer.');
				$this->rendre('auth/reset-mot-de-passe', [
					'jeton' => $jeton,
					'email' => $validation['email'],
					'utilisateur_id' => $validation['utilisateur_id'],
					'jeton_id' => $validation['jeton_id'],
				]);
				exit;
			}
		}

		$this->rendre('auth/reset-mot-de-passe', [
			'jeton' => $jeton,
			'email' => $validation['email'],
			'utilisateur_id' => $validation['utilisateur_id'],
			'jeton_id' => $validation['jeton_id'],
		]);
	}
}
