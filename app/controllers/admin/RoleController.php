<?php

declare(strict_types=1);

namespace app\controllers\admin;

use app\controllers\BaseController;
use app\models\RoleModel;
use PDOException;

class RoleController extends BaseController
{
	public function index(): void
	{
		$modele = new RoleModel($this->app->db());

		$this->rendre('admin/roles/index', [
			'roles' => $modele->tousAvecNombreUtilisateurs(),
		]);
	}

	public function creer(): void
	{
		$anciennes = anciennes_donnees();

		$this->rendre('admin/roles/form', [
			'role' => null,
			'erreurs' => erreurs_formulaire(),
			'valeurs' => [
				'nom' => ancienne_valeur($anciennes, 'nom'),
				'descri' => ancienne_valeur($anciennes, 'descri'),
			],
		]);
	}

	public function enregistrer(): void
	{
		verifier_csrf('/admin/roles/nouveau');

		$nom = mb_strtolower(champ_post('nom'));
		$description = champ_post('descri');

		$modele = new RoleModel($this->app->db());
		$erreurs = $this->valider($modele, $nom, $description, null);

		if ($erreurs !== []) {
			rediriger_avec_erreurs('/admin/roles/nouveau', $erreurs, [
				'nom' => $nom,
				'descri' => $description,
			]);
		}

		try {
			$id = $modele->creer($nom, $description === '' ? null : $description);
		} catch (PDOException $exception) {
			error_log('Création de rôle impossible : ' . $exception->getMessage());
			flash('error', 'Impossible de créer ce rôle. Ce nom est peut-être déjà utilisé.');
			$this->app->redirect('/admin/roles/nouveau');
			exit;
		}

		journaliser('creation', 'roles', $id, 'Création du rôle ' . $nom . '.');

		flash('success', 'Le rôle a été créé.');
		$this->app->redirect('/admin/roles');
		exit;
	}

	public function modifier(string $id): void
	{
		$role = $this->chargerRole($id);
		$anciennes = anciennes_donnees();

		$valeurs = $anciennes !== []
			? [
				'nom' => ancienne_valeur($anciennes, 'nom'),
				'descri' => ancienne_valeur($anciennes, 'descri'),
			]
			: [
				'nom' => (string) $role['nom'],
				'descri' => (string) ($role['descri'] ?? ''),
			];

		$this->rendre('admin/roles/form', [
			'role' => $role,
			'erreurs' => erreurs_formulaire(),
			'valeurs' => $valeurs,
		]);
	}

	public function mettreAJour(string $id): void
	{
		$role = $this->chargerRole($id);
		$identifiant = (int) $role['id'];

		verifier_csrf('/admin/roles/' . $identifiant . '/modifier');

		$nom = mb_strtolower(champ_post('nom'));
		$description = champ_post('descri');

		$modele = new RoleModel($this->app->db());
		$erreurs = $this->valider($modele, $nom, $description, $identifiant);

		if ($modele->estSysteme((string) $role['nom']) && $nom !== $role['nom']) {
			$erreurs['nom'] = 'Le nom d’un rôle système ne peut pas être modifié.';
		}

		if ($erreurs !== []) {
			rediriger_avec_erreurs('/admin/roles/' . $identifiant . '/modifier', $erreurs, [
				'nom' => $nom,
				'descri' => $description,
			]);
		}

		try {
			$modele->mettreAJour($identifiant, $nom, $description === '' ? null : $description);
		} catch (PDOException $exception) {
			error_log('Mise à jour de rôle impossible : ' . $exception->getMessage());
			flash('error', 'Impossible de mettre à jour ce rôle. Ce nom est peut-être déjà utilisé.');
			$this->app->redirect('/admin/roles/' . $identifiant . '/modifier');
			exit;
		}

		journaliser(
			'modification',
			'roles',
			$identifiant,
			'Mise à jour du rôle ' . $nom . '.'
		);

		flash('success', 'Le rôle a été mis à jour.');
		$this->app->redirect('/admin/roles');
		exit;
	}

	public function supprimer(string $id): void
	{
		$role = $this->chargerRole($id);
		$identifiant = (int) $role['id'];

		verifier_csrf('/admin/roles');

		$modele = new RoleModel($this->app->db());

		if ($modele->estSysteme((string) $role['nom'])) {
			flash('error', 'Un rôle système ne peut pas être supprimé.');
			$this->app->redirect('/admin/roles');
			exit;
		}

		if ($modele->nombreUtilisateurs($identifiant) > 0) {
			flash('error', 'Ce rôle est encore attribué à un ou plusieurs comptes.');
			$this->app->redirect('/admin/roles');
			exit;
		}

		try {
			$modele->supprimer($identifiant);
		} catch (PDOException $exception) {
			error_log('Suppression de rôle impossible : ' . $exception->getMessage());
			flash('error', 'Impossible de supprimer ce rôle.');
			$this->app->redirect('/admin/roles');
			exit;
		}

		journaliser('suppression', 'roles', $identifiant, 'Suppression du rôle ' . $role['nom'] . '.');

		flash('success', 'Le rôle a été supprimé.');
		$this->app->redirect('/admin/roles');
		exit;
	}

	/**
	 * @return array<string, mixed>
	 */
	private function chargerRole(string $id): array
	{
		$identifiant = (int) $id;

		if ($identifiant <= 0) {
			$this->introuvable();
		}

		$modele = new RoleModel($this->app->db());
		$role = $modele->trouverParId($identifiant);

		if ($role === null) {
			$this->introuvable();
		}

		return $role;
	}

	/**
	 * @return array<string, string>
	 */
	private function valider(RoleModel $modele, string $nom, string $description, ?int $exclureId): array
	{
		$erreurs = [];

		if (preg_match('/^[a-z0-9][a-z0-9_-]{2,49}$/', $nom) !== 1) {
			$erreurs['nom'] = 'Le nom doit contenir 3 à 50 caractères : minuscules, chiffres, tirets ou underscores.';
		} elseif ($modele->nomExiste($nom, $exclureId)) {
			$erreurs['nom'] = 'Ce nom de rôle est déjà utilisé.';
		}

		if (mb_strlen($description) > 255) {
			$erreurs['descri'] = 'La description ne peut pas dépasser 255 caractères.';
		}

		return $erreurs;
	}
}
