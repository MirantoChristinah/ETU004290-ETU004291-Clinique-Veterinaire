<?php

declare(strict_types=1);

namespace app\controllers\admin;

use app\controllers\BaseController;
use app\models\JournalModel;
use app\models\RoleModel;
use app\models\UtilisateurModel;
use PDOException;
use Throwable;

class CompteController extends BaseController
{
	public function index(): void
	{
		$db = $this->app->db();
		$modele = new UtilisateurModel($db);
		$roleModele = new RoleModel($db);
		$journalModele = new JournalModel($db);

		$this->rendre('admin/comptes/index', [
			'comptes' => $modele->listerAvecRole(),
			'roles' => $roleModele->tousAvecNombreUtilisateurs(),
			'journaux' => $journalModele->lister(4),
		]);
	}

	public function creer(): void
	{
		$roleModele = new RoleModel($this->app->db());
		$roles = $roleModele->tous();

		$roleDefaut = '0';
		foreach ($roles as $role) {
			if ($role['nom'] === 'utilisateur') {
				$roleDefaut = (string) $role['id'];
				break;
			}
		}

		$anciennes = anciennes_donnees();

		$this->rendre('admin/comptes/form', [
			'compte' => null,
			'roles' => $roles,
			'erreurs' => erreurs_formulaire(),
			'valeurs' => [
				'nom_complet' => ancienne_valeur($anciennes, 'nom_complet'),
				'email' => ancienne_valeur($anciennes, 'email'),
				'role_id' => ancienne_valeur($anciennes, 'role_id', $roleDefaut),
				'est_actif' => ancienne_valeur($anciennes, 'est_actif', '1'),
			],
		]);
	}

	public function enregistrer(): void
	{
		verifier_csrf('/admin/comptes/nouveau');

		$nomComplet = champ_post('nom_complet');
		$email = champ_post('email');
		$roleId = (int) champ_post('role_id', '0');
		$estActif = champ_coche('est_actif');
		$motDePasse = champ_post_brut('mot_de_passe');
		$confirmation = champ_post_brut('confirmation');

		$modele = new UtilisateurModel($this->app->db());
		$roleModele = new RoleModel($this->app->db());

		$erreurs = $this->valider(
			$modele,
			$roleModele,
			$nomComplet,
			$email,
			$roleId,
			$motDePasse,
			$confirmation,
			null,
			true
		);

		if ($erreurs !== []) {
			rediriger_avec_erreurs('/admin/comptes/nouveau', $erreurs, [
				'nom_complet' => $nomComplet,
				'email' => $email,
				'role_id' => (string) $roleId,
				'est_actif' => (string) $estActif,
			]);
		}

		$role = $roleModele->trouverParId($roleId);

		try {
			$id = $modele->creer(
				$nomComplet,
				$email,
				password_hash($motDePasse, PASSWORD_DEFAULT),
				$roleId,
				$estActif
			);
		} catch (PDOException $exception) {
			error_log('Création de compte impossible : ' . $exception->getMessage());
			flash('error', 'Impossible de créer ce compte. L’adresse e-mail est peut-être déjà utilisée.');
			$this->app->redirect('/admin/comptes/nouveau');
			exit;
		}

		journaliser(
			'creation',
			'utilisateurs',
			$id,
			'Création du compte ' . $email . ' avec le rôle ' . ($role['nom'] ?? 'inconnu') . '.'
		);

		flash('success', 'Le compte a été créé.');
		$this->app->redirect('/admin/comptes');
		exit;
	}

	public function modifier(string $id): void
	{
		$compte = $this->chargerCompte($id);
		$roleModele = new RoleModel($this->app->db());
		$roles = $roleModele->tous();

		$anciennes = anciennes_donnees();

		$valeurs = $anciennes !== []
			? [
				'nom_complet' => ancienne_valeur($anciennes, 'nom_complet'),
				'email' => ancienne_valeur($anciennes, 'email'),
				'role_id' => ancienne_valeur($anciennes, 'role_id'),
				'est_actif' => ancienne_valeur($anciennes, 'est_actif', '1'),
			]
			: [
				'nom_complet' => (string) $compte['nom_complet'],
				'email' => (string) $compte['email'],
				'role_id' => (string) $compte['role_id'],
				'est_actif' => (string) $compte['est_actif'],
			];

		$this->rendre('admin/comptes/form', [
			'compte' => $compte,
			'roles' => $roles,
			'erreurs' => erreurs_formulaire(),
			'valeurs' => $valeurs,
		]);
	}

	public function mettreAJour(string $id): void
	{
		$compte = $this->chargerCompte($id);
		$identifiant = (int) $compte['id'];

		verifier_csrf('/admin/comptes/' . $identifiant . '/modifier');

		$nomComplet = champ_post('nom_complet');
		$email = champ_post('email');
		$roleId = (int) champ_post('role_id', '0');
		$estActif = champ_coche('est_actif');
		$motDePasse = champ_post_brut('mot_de_passe');
		$confirmation = champ_post_brut('confirmation');

		$modele = new UtilisateurModel($this->app->db());
		$roleModele = new RoleModel($this->app->db());

		$erreurs = $this->valider(
			$modele,
			$roleModele,
			$nomComplet,
			$email,
			$roleId,
			$motDePasse,
			$confirmation,
			$identifiant,
			false
		);

		$roleNouveau = $roleModele->trouverParId($roleId);
		$moi = utilisateur_connecte();

		if ($moi !== null && $identifiant === (int) $moi['id']) {
			if ($estActif !== 1) {
				$erreurs['est_actif'] = 'Vous ne pouvez pas désactiver votre propre compte.';
			}

			if ($roleNouveau !== null && $roleNouveau['nom'] !== 'administrateur') {
				$erreurs['role_id'] = 'Vous ne pouvez pas retirer votre propre rôle administrateur.';
			}
		}

		$etaitAdminActif = $compte['role'] === 'administrateur'
			&& (int) $compte['est_actif'] === 1;
		$seraAdminActif = $roleNouveau !== null
			&& $roleNouveau['nom'] === 'administrateur'
			&& $estActif === 1;

		if (
			$etaitAdminActif
			&& $seraAdminActif === false
			&& $modele->compterAdministrateursActifs($identifiant) === 0
		) {
			$erreurs['role_id'] = 'Impossible : il doit rester au moins un administrateur actif.';
		}

		if ($erreurs !== []) {
			rediriger_avec_erreurs('/admin/comptes/' . $identifiant . '/modifier', $erreurs, [
				'nom_complet' => $nomComplet,
				'email' => $email,
				'role_id' => (string) $roleId,
				'est_actif' => (string) $estActif,
			]);
		}

		$pdo = $this->app->db();

		try {
			$pdo->beginTransaction();
			$modele->mettreAJour($identifiant, $nomComplet, $email, $roleId, $estActif);

			if ($motDePasse !== '') {
				$modele->mettreAJourMotDePasse(
					$identifiant,
					password_hash($motDePasse, PASSWORD_DEFAULT)
				);
			}

			$pdo->commit();
		} catch (Throwable $exception) {
			if ($pdo->inTransaction()) {
				$pdo->rollBack();
			}

			error_log('Mise à jour de compte impossible : ' . $exception->getMessage());
			flash('error', 'Impossible de mettre à jour ce compte. L’adresse e-mail est peut-être déjà utilisée.');
			$this->app->redirect('/admin/comptes/' . $identifiant . '/modifier');
			exit;
		}

		journaliser(
			'modification',
			'utilisateurs',
			$identifiant,
			'Mise à jour du compte ' . $email . '.'
		);

		flash('success', 'Le compte a été mis à jour.');
		$this->app->redirect('/admin/comptes');
		exit;
	}

	public function basculerActivation(string $id): void
	{
		$compte = $this->chargerCompte($id);
		$identifiant = (int) $compte['id'];

		verifier_csrf('/admin/comptes');

		$moi = utilisateur_connecte();

		if ($moi !== null && $identifiant === (int) $moi['id']) {
			flash('error', 'Vous ne pouvez pas désactiver votre propre compte.');
			$this->app->redirect('/admin/comptes');
			exit;
		}

		$estActif = (int) $compte['est_actif'];
		$nouvelEtat = $estActif === 1 ? 0 : 1;

		if (
			$estActif === 1
			&& $compte['role'] === 'administrateur'
		) {
			$modeleVerification = new UtilisateurModel($this->app->db());

			if ($modeleVerification->compterAdministrateursActifs($identifiant) === 0) {
				flash('error', 'Impossible : il doit rester au moins un administrateur actif.');
				$this->app->redirect('/admin/comptes');
				exit;
			}
		}

		$modele = new UtilisateurModel($this->app->db());

		try {
			$modele->mettreAJour(
				$identifiant,
				(string) $compte['nom_complet'],
				(string) $compte['email'],
				(int) $compte['role_id'],
				$nouvelEtat
			);
		} catch (PDOException $exception) {
			error_log('Changement d’état de compte impossible : ' . $exception->getMessage());
			flash('error', 'Impossible de modifier l’état de ce compte.');
			$this->app->redirect('/admin/comptes');
			exit;
		}

		$action = $nouvelEtat === 1 ? 'activation' : 'desactivation';
		journaliser(
			$action,
			'utilisateurs',
			$identifiant,
			($nouvelEtat === 1 ? 'Activation' : 'Désactivation') . ' du compte ' . $compte['email'] . '.'
		);

		flash('success', $nouvelEtat === 1 ? 'Le compte a été activé.' : 'Le compte a été désactivé.');
		$this->app->redirect('/admin/comptes');
		exit;
	}

	public function supprimer(string $id): void
	{
		$compte = $this->chargerCompte($id);
		$identifiant = (int) $compte['id'];

		verifier_csrf('/admin/comptes');

		$moi = utilisateur_connecte();

		if ($moi !== null && $identifiant === (int) $moi['id']) {
			flash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
			$this->app->redirect('/admin/comptes');
			exit;
		}

		if ((int) $compte['est_actif'] === 1 && $compte['role'] === 'administrateur') {
			$modeleVerification = new UtilisateurModel($this->app->db());

			if ($modeleVerification->compterAdministrateursActifs($identifiant) === 0) {
				flash('error', 'Impossible : il doit rester au moins un administrateur actif.');
				$this->app->redirect('/admin/comptes');
				exit;
			}
		}

		$modele = new UtilisateurModel($this->app->db());

		try {
			$modele->supprimer($identifiant);
		} catch (PDOException $exception) {
			error_log('Suppression de compte impossible : ' . $exception->getMessage());
			flash('error', 'Impossible de supprimer ce compte : des données liées doivent être conservées. Désactivez-le plutôt.');
			$this->app->redirect('/admin/comptes');
			exit;
		}

		journaliser(
			'suppression',
			'utilisateurs',
			$identifiant,
			'Suppression définitive du compte ' . $compte['email'] . '.'
		);

		flash('success', 'Le compte a été supprimé.');
		$this->app->redirect('/admin/comptes');
		exit;
	}

	/**
	 * @return array<string, mixed>
	 */
	private function chargerCompte(string $id): array
	{
		$identifiant = (int) $id;

		if ($identifiant <= 0) {
			$this->introuvable();
		}

		$modele = new UtilisateurModel($this->app->db());
		$compte = $modele->trouverParId($identifiant);

		if ($compte === null) {
			$this->introuvable();
		}

		return $compte;
	}

	/**
	 * @return array<string, string>
	 */
	private function valider(
		UtilisateurModel $modele,
		RoleModel $roleModele,
		string $nomComplet,
		string $email,
		int $roleId,
		string $motDePasse,
		string $confirmation,
		?int $exclureId,
		bool $motDePasseObligatoire
	): array {
		$erreurs = [];

		if (longueur_valide($nomComplet, 2, 120) === false) {
			$erreurs['nom_complet'] = 'Le nom complet doit contenir entre 2 et 120 caractères.';
		}

		if (email_valide($email) === false || longueur_valide($email, 3, 190) === false) {
			$erreurs['email'] = 'Veuillez saisir une adresse e-mail valide.';
		} elseif ($modele->emailExiste($email, $exclureId)) {
			$erreurs['email'] = 'Cette adresse e-mail est déjà utilisée.';
		}

		if ($roleModele->trouverParId($roleId) === null) {
			$erreurs['role_id'] = 'Veuillez choisir un rôle valide.';
		}

		if ($motDePasseObligatoire || $motDePasse !== '') {
			$erreurMotDePasse = erreur_mot_de_passe($motDePasse);

			if ($erreurMotDePasse !== null) {
				$erreurs['mot_de_passe'] = $erreurMotDePasse;
			} elseif (confirmation_valide($motDePasse, $confirmation) === false) {
				$erreurs['confirmation'] = 'Les deux mots de passe ne correspondent pas.';
			}
		}

		return $erreurs;
	}
}
