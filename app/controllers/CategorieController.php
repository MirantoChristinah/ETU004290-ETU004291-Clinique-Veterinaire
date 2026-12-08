<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Categorie;
use app\models\Produit;
use PDOException;

class CategorieController extends BaseController
{
	public function index(): void
	{
		$modele = new Categorie($this->app->db());

		$this->rendre('categories/index', [
			'categories' => $modele->toutes(),
		]);
	}

	public function detail(string $id): void
	{
		$categorie = $this->charger($id);
		$produitModele = new Produit($this->app->db());
		$identifiant = (int) $categorie['id'];

		$this->rendre('categories/detail', [
			'categorie' => $categorie,
			'produits' => $produitModele->lister(
				['categorie_id' => $identifiant],
				'nom',
				'asc',
				1,
				10
			),
			'totalProduits' => $produitModele->compterParCategorie($identifiant),
		]);
	}

	public function creer(): void
	{
		$anciennes = anciennes_donnees();

		$this->rendre('categories/form', [
			'categorie' => null,
			'erreurs' => erreurs_formulaire(),
			'valeurs' => [
				'nom' => ancienne_valeur($anciennes, 'nom'),
				'description' => ancienne_valeur($anciennes, 'description'),
			],
		]);
	}

	public function enregistrer(): void
	{
		verifier_csrf('/categories/nouvelle');

		$nom = champ_post('nom');
		$description = champ_post('description');

		$modele = new Categorie($this->app->db());
		$erreurs = $this->valider($modele, $nom, $description, null);

		$isAjax = strpos($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '', 'XMLHttpRequest') !== false;

		if ($erreurs !== []) {
			if ($isAjax) {
				http_response_code(400);
				echo json_encode(['errors' => $erreurs]);
				exit;
			}
			rediriger_avec_erreurs('/categories/nouvelle', $erreurs, [
				'nom' => $nom,
				'description' => $description,
			]);
		}

		try {
			$id = $modele->creer($nom, $description === '' ? null : $description);
		} catch (PDOException $exception) {
			error_log('Création de catégorie impossible : ' . $exception->getMessage());
			if ($isAjax) {
				http_response_code(500);
				echo json_encode(['error' => 'Impossible de créer cette catégorie. Ce nom est peut-être déjà utilisé.']);
				exit;
			}
			flash('error', 'Impossible de créer cette catégorie. Ce nom est peut-être déjà utilisé.');
			$this->app->redirect('/categories/nouvelle');
			exit;
		}

		if ($isAjax) {
			echo json_encode([
				'success' => true,
				'message' => 'La catégorie a été créée.',
				'id' => $id,
				'redirect' => '/categories/' . $id,
			]);
		} else {
			journaliser('creation', 'categories', $id, 'Création de la catégorie ' . $nom . '.');

			flash('success', 'La catégorie a été créée.');
			$this->app->redirect('/categories');
		}
		exit;
	}

	public function modifier(string $id): void
	{
		$categorie = $this->charger($id);
		$anciennes = anciennes_donnees();

		$valeurs = $anciennes !== []
			? [
				'nom' => ancienne_valeur($anciennes, 'nom'),
				'description' => ancienne_valeur($anciennes, 'description'),
			]
			: [
				'nom' => (string) $categorie['nom'],
				'description' => (string) ($categorie['description'] ?? ''),
			];

		$this->rendre('categories/form', [
			'categorie' => $categorie,
			'erreurs' => erreurs_formulaire(),
			'valeurs' => $valeurs,
		]);
	}

	public function mettreAJour(string $id): void
	{
		$categorie = $this->charger($id);
		$identifiant = (int) $categorie['id'];

		verifier_csrf('/categories/' . $identifiant . '/modifier');

		$nom = champ_post('nom');
		$description = champ_post('description');

		$modele = new Categorie($this->app->db());
		$erreurs = $this->valider($modele, $nom, $description, $identifiant);

		$isAjax = strpos($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '', 'XMLHttpRequest') !== false;

		if ($erreurs !== []) {
			if ($isAjax) {
				http_response_code(400);
				echo json_encode(['errors' => $erreurs]);
				exit;
			}
			rediriger_avec_erreurs('/categories/' . $identifiant . '/modifier', $erreurs, [
				'nom' => $nom,
				'description' => $description,
			]);
		}

		try {
			$modele->mettreAJour(
				$identifiant,
				$nom,
				$description === '' ? null : $description
			);
		} catch (PDOException $exception) {
			error_log('Mise à jour de catégorie impossible : ' . $exception->getMessage());
			if ($isAjax) {
				http_response_code(500);
				echo json_encode(['error' => 'Impossible de mettre à jour cette catégorie. Ce nom est peut-être déjà utilisé.']);
				exit;
			}
			flash('error', 'Impossible de mettre à jour cette catégorie. Ce nom est peut-être déjà utilisé.');
			$this->app->redirect('/categories/' . $identifiant . '/modifier');
			exit;
		}

		if ($isAjax) {
			echo json_encode([
				'success' => true,
				'message' => 'La catégorie a été mise à jour.',
				'redirect' => '/categories/' . $identifiant,
			]);
		} else {
			journaliser(
				'modification',
				'categories',
				$identifiant,
				'Mise à jour de la catégorie ' . $nom . '.'
			);

			flash('success', 'La catégorie a été mise à jour.');
			$this->app->redirect('/categories');
		}
		exit;
	}

	public function supprimer(string $id): void
	{
		$categorie = $this->charger($id);
		$identifiant = (int) $categorie['id'];

		verifier_csrf('/categories');

		$modele = new Categorie($this->app->db());
		$nombreProduits = $modele->nombreProduits($identifiant);

		try {
			$modele->supprimer($identifiant);
		} catch (PDOException $exception) {
			error_log('Suppression de catégorie impossible : ' . $exception->getMessage());
			flash('error', 'Impossible de supprimer cette catégorie.');
			$this->app->redirect('/categories');
			exit;
		}

		journaliser(
			'suppression',
			'categories',
			$identifiant,
			'Suppression définitive de la catégorie ' . $categorie['nom'] . '.'
		);

		$message = 'La catégorie a été supprimée définitivement.';
		if ($nombreProduits > 0) {
			$message .= ' ' . $nombreProduits
				. ($nombreProduits > 1 ? ' produits sont désormais sans catégorie.' : ' produit est désormais sans catégorie.');
		}

		flash('success', $message);
		$this->app->redirect('/categories');
		exit;
	}

	/**
	 * @return array<string, mixed>
	 */
	private function charger(string $id): array
	{
		$identifiant = (int) $id;

		if ($identifiant <= 0) {
			$this->introuvable();
		}

		$modele = new Categorie($this->app->db());
		$categorie = $modele->trouverParId($identifiant);

		if ($categorie === null) {
			$this->introuvable();
		}

		return $categorie;
	}

	/**
	 * @return array<string, string>
	 */
	private function valider(
		Categorie $modele,
		string $nom,
		string $description,
		?int $exclureId
	): array {
		$erreurs = [];

		if (longueur_valide($nom, 2, 100) === false) {
			$erreurs['nom'] = 'Le nom doit contenir entre 2 et 100 caractères.';
		} elseif ($modele->nomExiste($nom, $exclureId)) {
			$erreurs['nom'] = 'Une catégorie porte déjà ce nom.';
		}

		if (mb_strlen($description) > 2000) {
			$erreurs['description'] = 'La description ne peut pas dépasser 2000 caractères.';
		}

		return $erreurs;
	}
}
