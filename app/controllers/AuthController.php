<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\RoleModel;
use app\models\UtilisateurModel;
use PDOException;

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
}
