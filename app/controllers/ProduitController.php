<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Categorie;
use app\models\Produit;
use PDOException;

class ProduitController extends BaseController
{
	public function index(): void
	{
		$modele = new Produit($this->app->db());
		$categorieModele = new Categorie($this->app->db());

		$recherche = champ_get('q');

		$categorieBrute = champ_get('categorie');
		$categorieId = null;
		if ($categorieBrute !== '' && ctype_digit($categorieBrute)) {
			$categorieId = (int) $categorieBrute;
		}

		$type = champ_get('type');
		if (in_array($type, Produit::TYPES, true) === false) {
			$type = '';
		}

		$stock = champ_get('stock');
		if ($stock !== 'bas') {
			$stock = '';
		}

		$tri = champ_get('tri', 'nom');
		if (array_key_exists($tri, Produit::TRIS) === false) {
			$tri = 'nom';
		}

		$ordre = strtolower(champ_get('ordre', 'asc'));
		if ($ordre !== 'desc') {
			$ordre = 'asc';
		}

		$page = filter_var(champ_get('page', '1'), FILTER_VALIDATE_INT);
		if ($page === false || $page < 1) {
			$page = 1;
		}

		$filtres = [
			'recherche' => $recherche,
			'categorie_id' => $categorieId,
			'type' => $type,
			'stock' => $stock,
		];

		$total = $modele->compter($filtres);
		$pages = max(1, (int) ceil($total / Produit::PAR_PAGE));

		if ($page > $pages) {
			$page = $pages;
		}

		$this->rendre('produits/index', [
			'produits' => $modele->lister($filtres, $tri, $ordre, $page),
			'categories' => $categorieModele->toutes(),
			'filtres' => [
				'recherche' => $recherche,
				'categorie_id' => $categorieId,
				'type' => $type,
				'stock' => $stock,
			],
			'tri' => $tri,
			'ordre' => $ordre,
			'page' => $page,
			'pages' => $pages,
			'total' => $total,
			'parPage' => Produit::PAR_PAGE,
		]);
	}

	public function detail(string $id): void
	{
		$this->rendre('produits/detail', [
			'produit' => $this->charger($id),
		]);
	}

	public function creer(): void
	{
		$categorieModele = new Categorie($this->app->db());
		$anciennes = anciennes_donnees();

		$this->rendre('produits/form', [
			'produit' => null,
			'categories' => $categorieModele->toutes(),
			'erreurs' => erreurs_formulaire(),
			'valeurs' => [
				'nom' => ancienne_valeur($anciennes, 'nom'),
				'type' => ancienne_valeur($anciennes, 'type', 'produit'),
				'categorie_id' => ancienne_valeur($anciennes, 'categorie_id'),
				'description' => ancienne_valeur($anciennes, 'description'),
				'prix_unitaire' => ancienne_valeur($anciennes, 'prix_unitaire'),
				'quantite_stock' => ancienne_valeur($anciennes, 'quantite_stock'),
				'est_actif' => ancienne_valeur($anciennes, 'est_actif', '1'),
			],
		]);
	}

	public function enregistrer(): void
	{
		verifier_csrf('/produits/nouveau');

		$brut = $this->lireFormulaire();
		$categorieModele = new Categorie($this->app->db());
		[$donnees, $erreurs] = $this->valider($brut, $categorieModele);

		$isAjax = strpos($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '', 'XMLHttpRequest') !== false;

		if ($erreurs !== []) {
			if ($isAjax) {
				http_response_code(400);
				echo json_encode(['errors' => $erreurs]);
				exit;
			}
			rediriger_avec_erreurs('/produits/nouveau', $erreurs, $this->valeursFormulaire($brut));
		}

		$modele = new Produit($this->app->db());

		try {
			$id = $modele->creer($donnees);
		} catch (PDOException $exception) {
			error_log('Création de produit impossible : ' . $exception->getMessage());
			if ($isAjax) {
				http_response_code(500);
				echo json_encode(['error' => 'Impossible de créer ce produit ou service.']);
				exit;
			}
			flash('error', 'Impossible de créer ce produit ou service.');
			$this->app->redirect('/produits/nouveau');
			exit;
		}

		if ($isAjax) {
			echo json_encode(['success' => true, 'message' => 'Le produit ou service a été créé.', 'id' => $id]);
		} else {
			journaliser(
				'creation',
				'produits',
				$id,
				'Création de « ' . $donnees['nom'] . ' » (' . $donnees['type'] . ').'
			);

			flash('success', 'Le produit ou service a été créé.');
			$this->app->redirect('/produits/' . $id);
		}
		exit;
	}

	public function modifier(string $id): void
	{
		$produit = $this->charger($id);
		$categorieModele = new Categorie($this->app->db());
		$anciennes = anciennes_donnees();

		$valeurs = $anciennes !== []
			? [
				'nom' => ancienne_valeur($anciennes, 'nom'),
				'type' => ancienne_valeur($anciennes, 'type', 'produit'),
				'categorie_id' => ancienne_valeur($anciennes, 'categorie_id'),
				'description' => ancienne_valeur($anciennes, 'description'),
				'prix_unitaire' => ancienne_valeur($anciennes, 'prix_unitaire'),
				'quantite_stock' => ancienne_valeur($anciennes, 'quantite_stock'),
				'est_actif' => ancienne_valeur($anciennes, 'est_actif', '1'),
			]
			: [
				'nom' => (string) $produit['nom'],
				'type' => (string) $produit['type'],
				'categorie_id' => $produit['categorie_id'] === null ? '' : (string) $produit['categorie_id'],
				'description' => (string) ($produit['description'] ?? ''),
				'prix_unitaire' => (string) $produit['prix_unitaire'],
				'quantite_stock' => $produit['quantite_stock'] === null ? '' : (string) $produit['quantite_stock'],
				'est_actif' => (string) $produit['est_actif'],
			];

		$this->rendre('produits/form', [
			'produit' => $produit,
			'categories' => $categorieModele->toutes(),
			'erreurs' => erreurs_formulaire(),
			'valeurs' => $valeurs,
		]);
	}

	public function mettreAJour(string $id): void
	{
		$produit = $this->charger($id);
		$identifiant = (int) $produit['id'];

		verifier_csrf('/produits/' . $identifiant . '/modifier');

		$brut = $this->lireFormulaire();
		$categorieModele = new Categorie($this->app->db());
		[$donnees, $erreurs] = $this->valider($brut, $categorieModele);

		$isAjax = strpos($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '', 'XMLHttpRequest') !== false;

		if ($erreurs !== []) {
			if ($isAjax) {
				http_response_code(400);
				echo json_encode(['errors' => $erreurs]);
				exit;
			}
			rediriger_avec_erreurs(
				'/produits/' . $identifiant . '/modifier',
				$erreurs,
				$this->valeursFormulaire($brut)
			);
		}

		$modele = new Produit($this->app->db());

		try {
			$modele->mettreAJour($identifiant, $donnees);
		} catch (PDOException $exception) {
			error_log('Mise à jour de produit impossible : ' . $exception->getMessage());
			if ($isAjax) {
				http_response_code(500);
				echo json_encode(['error' => 'Impossible de mettre à jour ce produit ou service.']);
				exit;
			}
			flash('error', 'Impossible de mettre à jour ce produit ou service.');
			$this->app->redirect('/produits/' . $identifiant . '/modifier');
			exit;
		}

		if ($isAjax) {
			echo json_encode(['success' => true, 'message' => 'Le produit ou service a été mis à jour.']);
		} else {
			journaliser(
				'modification',
				'produits',
				$identifiant,
				'Mise à jour de « ' . $donnees['nom'] . ' » (' . $donnees['type'] . ').'
			);

			flash('success', 'Le produit ou service a été mis à jour.');
			$this->app->redirect('/produits/' . $identifiant);
		}
		exit;
	}

	public function supprimer(string $id): void
	{
		$produit = $this->charger($id);
		$identifiant = (int) $produit['id'];

		verifier_csrf('/produits');

		$isAjax = strpos($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '', 'XMLHttpRequest') !== false;

		$modele = new Produit($this->app->db());

		try {
			$modele->supprimerLogiquement($identifiant);
		} catch (PDOException $exception) {
			error_log('Suppression de produit impossible : ' . $exception->getMessage());
			if ($isAjax) {
				http_response_code(500);
				echo json_encode(['error' => 'Impossible de supprimer ce produit ou service.']);
				exit;
			}
			flash('error', 'Impossible de supprimer ce produit ou service.');
			$this->app->redirect('/produits');
			exit;
		}

		if ($isAjax) {
			echo json_encode(['success' => true, 'message' => 'Le produit ou service a été supprimé.']);
		} else {
			journaliser(
				'suppression',
				'produits',
				$identifiant,
				'Suppression logique de « ' . $produit['nom'] . ' ».'
			);

			flash('success', 'Le produit ou service a été placé dans la corbeille.');
			$this->app->redirect('/produits');
		}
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

		$modele = new Produit($this->app->db());
		$produit = $modele->trouverParId($identifiant);

		if ($produit === null) {
			$this->introuvable();
		}

		return $produit;
	}

	/**
	 * @return array<string, string|int>
	 */
	private function lireFormulaire(): array
	{
		return [
			'nom' => champ_post('nom'),
			'type' => champ_post('type'),
			'categorie_id' => champ_post('categorie_id'),
			'description' => champ_post('description'),
			'prix_unitaire' => champ_post('prix_unitaire'),
			'quantite_stock' => champ_post('quantite_stock'),
			'est_actif' => champ_coche('est_actif'),
		];
	}

	/**
	 * @param array<string, string|int> $brut
	 * @return array{0: array<string, mixed>, 1: array<string, string>}
	 */
	private function valider(array $brut, Categorie $categorieModele): array
	{
		$erreurs = [];

		$nom = trim((string) $brut['nom']);
		$type = (string) $brut['type'];
		$description = trim((string) $brut['description']);

		if (longueur_valide($nom, 2, 150) === false) {
			$erreurs['nom'] = 'Le nom doit contenir entre 2 et 150 caractères.';
		}

		if (in_array($type, Produit::TYPES, true) === false) {
			$erreurs['type'] = 'Veuillez choisir le type produit ou service.';
		}

		if (mb_strlen($description) > 2000) {
			$erreurs['description'] = 'La description ne peut pas dépasser 2000 caractères.';
		}

		$prix = null;
		$prixValide = filter_var(
			(string) $brut['prix_unitaire'],
			FILTER_VALIDATE_INT,
			['options' => ['min_range' => 0, 'max_range' => 2000000000]]
		);
		if ($prixValide === false) {
			$erreurs['prix_unitaire'] = 'Le prix doit être un entier positif en Ariary (maximum 2 000 000 000).';
		} else {
			$prix = (int) $prixValide;
		}

		$stock = null;
		if ($type === 'produit') {
			$stockValide = filter_var(
				(string) $brut['quantite_stock'],
				FILTER_VALIDATE_INT,
				['options' => ['min_range' => 0, 'max_range' => 1000000000]]
			);
			if ($stockValide === false) {
				$erreurs['quantite_stock'] = 'Le stock est obligatoire pour un produit et doit être un entier positif.';
			} else {
				$stock = (int) $stockValide;
			}
		}

		$categorieId = null;
		$categorieBrute = (string) $brut['categorie_id'];

		if ($categorieBrute !== '') {
			if (ctype_digit($categorieBrute) === false || (int) $categorieBrute <= 0) {
				$erreurs['categorie_id'] = 'Veuillez choisir une catégorie valide.';
			} elseif ($categorieModele->trouverParId((int) $categorieBrute) === null) {
				$erreurs['categorie_id'] = 'La catégorie choisie n’existe pas.';
			} else {
				$categorieId = (int) $categorieBrute;
			}
		}

		return [
			[
				'categorie_id' => $categorieId,
				'nom' => $nom,
				'type' => $type,
				'description' => $description === '' ? null : $description,
				'prix_unitaire' => $prix,
				'quantite_stock' => $stock,
				'est_actif' => (int) $brut['est_actif'],
			],
			$erreurs,
		];
	}

	/**
	 * @param array<string, string|int> $brut
	 * @return array<string, string>
	 */
	private function valeursFormulaire(array $brut): array
	{
		return [
			'nom' => (string) $brut['nom'],
			'type' => (string) $brut['type'],
			'categorie_id' => (string) $brut['categorie_id'],
			'description' => (string) $brut['description'],
			'prix_unitaire' => (string) $brut['prix_unitaire'],
			'quantite_stock' => (string) $brut['quantite_stock'],
			'est_actif' => (string) $brut['est_actif'],
		];
	}
}
