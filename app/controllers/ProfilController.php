<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\PreferenceModel;
use app\models\UtilisateurModel;
use PDOException;

class ProfilController extends BaseController
{
	public function index(): void
	{
		$compte = $this->compteCourant();
		$anciennes = anciennes_donnees();
		$modele = new UtilisateurModel($this->app->db());

		$preferencesModele = new PreferenceModel($this->app->db());
		$preferences = $preferencesModele->getForUser((int) $compte['id']);
		$_SESSION['preferences'] = $preferences + ['user_id' => (int) $compte['id']];

		$this->rendre('profil/index', [
			'compte' => $compte,
			'erreurs' => erreurs_formulaire(),
			'emailEnAttente' => $modele->emailEnAttente((int) $compte['id']),
			'preferences' => $preferences,
			'valeurs' => [
				'nom_complet' => ancienne_valeur($anciennes, 'nom_complet', (string) $compte['nom_complet']),
				'email' => ancienne_valeur($anciennes, 'email', (string) $compte['email']),
			],
		]);
	}

	public function mettreAJour(): void
	{
		$compte = $this->compteCourant();
		$identifiant = (int) $compte['id'];

		verifier_csrf('/profil');

		$nomComplet = champ_post('nom_complet');
		$email = champ_post('email');
		$motDePasseActuel = champ_post_brut('mot_de_passe_actuel_profil');

		$modele = new UtilisateurModel($this->app->db());
		$erreurs = [];

		if (longueur_valide($nomComplet, 2, 120) === false) {
			$erreurs['nom_complet'] = 'Le nom complet doit contenir entre 2 et 120 caractères.';
		}

		if (email_valide($email) === false) {
			$erreurs['email'] = 'Veuillez saisir une adresse e-mail valide.';
		} elseif ($modele->emailExiste($email, $identifiant)) {
			$erreurs['email'] = 'Cette adresse e-mail est déjà utilisée par un autre compte.';
		}

		$emailChange = strcasecmp($email, (string) $compte['email']) !== 0;

		if ($emailChange) {
			if ($motDePasseActuel === '') {
				$erreurs['mot_de_passe_actuel_profil'] = 'Le mot de passe actuel est obligatoire pour changer l’adresse e-mail.';
			} elseif (password_verify($motDePasseActuel, (string) $compte['mot_de_passe_hache']) === false) {
				$erreurs['mot_de_passe_actuel_profil'] = 'Le mot de passe actuel est incorrect.';
			}
		}

		$isAjax = strpos($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '', 'XMLHttpRequest') !== false;

		if ($erreurs !== []) {
			if ($isAjax) {
				http_response_code(400);
				echo json_encode(['errors' => $erreurs]);
				exit;
			}
			rediriger_avec_erreurs('/profil', $erreurs, [
				'nom_complet' => $nomComplet,
				'email' => $email,
			]);
		}

		try {
			$modele->mettreAJourNom($identifiant, $nomComplet);
		} catch (PDOException $exception) {
			error_log('Mise à jour du profil impossible : ' . $exception->getMessage());
			if ($isAjax) {
				http_response_code(500);
				echo json_encode(['error' => 'Impossible de mettre à jour le profil.']);
				exit;
			}
			flash('error', 'Impossible de mettre à jour le profil.');
			$this->app->redirect('/profil');
			exit;
		}

		$message = 'Vos informations ont été mises à jour.';

		if ($emailChange) {
			$jeton = $modele->genererTokenVerificationEmail($identifiant, $email);

			if ($jeton === null) {
				if ($isAjax) {
					http_response_code(429);
					echo json_encode(['error' => 'Trop de demandes de vérification. Réessayez dans quelques minutes.']);
					exit;
				}
				flash('error', 'Trop de demandes de vérification. Réessayez dans quelques minutes.');
				$this->app->redirect('/profil');
				exit;
			}

			$lien = '/verifier-email/' . $jeton;
			envoyer_mail(
				$email,
				'Vérifiez votre nouvelle adresse e-mail',
				"Une demande de changement d'adresse a été faite sur votre compte VetCare.\n"
				. "Pour confirmer la nouvelle adresse, ouvrez ce lien :\n" . $lien . "\n\n"
				. "L'ancienne adresse reste active jusqu'à la confirmation. Si vous n'êtes pas à l'origine de cette demande, ignorez cet e-mail."
			);

			journaliser(
				'modification',
				'utilisateurs',
				$identifiant,
				'Demande de changement d’adresse e-mail.'
			);

			$message = 'Un lien de vérification a été envoyé à la nouvelle adresse. L’ancienne adresse reste active jusqu’à confirmation.';
		} else {
			journaliser(
				'modification',
				'utilisateurs',
				$identifiant,
				'Mise à jour du profil.'
			);
		}

		$this->rafraichirSession($modele, $identifiant);

		if ($isAjax) {
			echo json_encode([
				'success' => true,
				'message' => $message,
				'redirect' => '/profil',
			]);
		} else {
			flash('success', $message);
			$this->app->redirect('/profil');
		}
		exit;
	}

	public function changerMotDePasse(): void
	{
		$compte = $this->compteCourant();
		$identifiant = (int) $compte['id'];

		verifier_csrf('/profil');

		$motDePasseActuel = champ_post_brut('mot_de_passe_actuel');
		$nouveauMotDePasse = champ_post_brut('nouveau_mot_de_passe');
		$confirmation = champ_post_brut('confirmation');

		$erreurs = [];

		if ($motDePasseActuel === '') {
			$erreurs['mot_de_passe_actuel'] = 'Le mot de passe actuel est obligatoire.';
		} elseif (password_verify($motDePasseActuel, (string) $compte['mot_de_passe_hache']) === false) {
			$erreurs['mot_de_passe_actuel'] = 'Le mot de passe actuel est incorrect.';
		}

		$erreurMotDePasse = erreur_mot_de_passe($nouveauMotDePasse);
		if ($erreurMotDePasse !== null) {
			$erreurs['nouveau_mot_de_passe'] = $erreurMotDePasse;
		} elseif (confirmation_valide($nouveauMotDePasse, $confirmation) === false) {
			$erreurs['confirmation'] = 'La confirmation ne correspond pas au nouveau mot de passe.';
		}

		$isAjax = strpos($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '', 'XMLHttpRequest') !== false;

		if ($erreurs !== []) {
			if ($isAjax) {
				http_response_code(400);
				echo json_encode(['errors' => $erreurs]);
				exit;
			}
			rediriger_avec_erreurs('/profil', $erreurs);
		}

		$modele = new UtilisateurModel($this->app->db());

		try {
			$modele->mettreAJourMotDePasse(
				$identifiant,
				password_hash($nouveauMotDePasse, PASSWORD_DEFAULT)
			);
		} catch (PDOException $exception) {
			error_log('Changement de mot de passe impossible : ' . $exception->getMessage());
			if ($isAjax) {
				http_response_code(500);
				echo json_encode(['error' => 'Impossible de changer le mot de passe pour le moment.']);
				exit;
			}
			flash('error', 'Impossible de changer le mot de passe pour le moment.');
			$this->app->redirect('/profil');
			exit;
		}

		journaliser(
			'modification',
			'utilisateurs',
			$identifiant,
			'Changement du mot de passe.'
		);

		session_regenerate_id(true);
		$this->rafraichirSession($modele, $identifiant);

		if ($isAjax) {
			echo json_encode([
				'success' => true,
				'message' => 'Votre mot de passe a été modifié.',
				'redirect' => '/profil',
			]);
		} else {
			flash('success', 'Votre mot de passe a été modifié.');
			$this->app->redirect('/profil');
		}
		exit;
	}

	public function enregistrerPreferences(): void
	{
		$compte = $this->compteCourant();
		$identifiant = (int) $compte['id'];
		verifier_csrf('/profil');

		$langue = champ_post('langue', 'fr');
		$notifications = champ_post('notifications_activees', '0') === '1';

		$modele = new PreferenceModel($this->app->db());
		$modele->saveForUser($identifiant, $langue, $notifications);
		$_SESSION['preferences'] = $modele->getForUser($identifiant) + ['user_id' => $identifiant];

		journaliser('modification', 'preferences_utilisateur', $identifiant, 'Mise à jour des préférences (langue/notifications).');

		$isAjax = strpos($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '', 'XMLHttpRequest') !== false;
		$message = t('prefs.saved');
		if ($isAjax) {
			header('Content-Type: application/json; charset=utf-8');
			echo json_encode(['success' => true, 'message' => $message, 'redirect' => '/profil']);
			exit;
		}
		flash('success', $message);
		$this->app->redirect('/profil');
		exit;
	}

	/**
	 * @return array<string, mixed>
	 */
	private function compteCourant(): array
	{
		$utilisateur = utilisateur_connecte();
		$identifiant = $utilisateur === null ? 0 : (int) $utilisateur['id'];

		if ($identifiant <= 0) {
			vider_session_utilisateur();
			flash('error', 'Veuillez vous reconnecter.');
			$this->app->redirect('/connexion');
			exit;
		}

		$modele = new UtilisateurModel($this->app->db());
		$compte = $modele->trouverParId($identifiant);

		if ($compte === null || (int) $compte['est_actif'] !== 1) {
			vider_session_utilisateur();
			flash('error', 'Votre compte n’est plus actif. Veuillez contacter un administrateur.');
			$this->app->redirect('/connexion');
			exit;
		}

		return $compte;
	}

	private function rafraichirSession(UtilisateurModel $modele, int $identifiant): void
	{
		$compte = $modele->trouverParId($identifiant);

		if ($compte !== null) {
			$_SESSION['utilisateur'] = session_utilisateur_depuis_ligne($compte);
		}
	}
}
