<?php

namespace app\controllers;

use app\models\ProduitModel;
use app\models\UtilisateurModel;

use Flight;
use flight\Engine;

/**
 * Contrôleur de démonstration conservé depuis le squelette FlightPHP.
 * Les routes /api/produits, /api/users et /produit/@id restent disponibles.
 */
class ApiExampleController
{
	protected Engine $app;

	public function __construct($app)
	{
		$this->app = $app;
	}

	public function getAll()
	{
		$produitModel = new ProduitModel(Flight::db());
		$produits = $produitModel->getAll();

		$data = [];
		foreach ($produits as $produit) {
			$data[] = [
				'id' => $produit['id'],
				'nom' => $produit['nom'],
				'prix' => $produit['prix'],
				'images' => $produit['images'],
			];
		}

		$this->app->json($data);
	}

	public function getById($id)
	{
		$produitModel = new ProduitModel(Flight::db());

		return $produitModel->getById($id);
	}

	/**
	 * Liste JSON des comptes (rôle administrateur requis par la route).
	 */
	public function getUsers()
	{
		$modele = new UtilisateurModel(Flight::db());
		$comptes = $modele->listerAvecRole();

		$data = array_map(static function (array $compte): array {
			return [
				'id' => (int) $compte['id'],
				'nom_complet' => $compte['nom_complet'],
				'email' => $compte['email'],
				'role' => $compte['role_nom'],
				'est_actif' => (int) $compte['est_actif'],
			];
		}, $comptes);

		$this->app->json($data);
	}

	/**
	 * Détail JSON d'un compte (rôle administrateur requis par la route).
	 */
	public function getUser($id)
	{
		$modele = new UtilisateurModel(Flight::db());
		$compte = $modele->trouverParId((int) $id);

		if ($compte === null) {
			$this->app->json(['success' => false, 'message' => 'Compte introuvable.'], 404);
			return;
		}

		$this->app->json([
			'id' => (int) $compte['id'],
			'nom_complet' => $compte['nom_complet'],
			'email' => $compte['email'],
			'role' => $compte['role_nom'],
			'est_actif' => (int) $compte['est_actif'],
		]);
	}

	/**
	 * Endpoint de démonstration conservé. Il ne modifie pas la base :
	 * il renvoie simplement les données reçues, comme dans le squelette.
	 */
	public function updateUser($id)
	{
		$jeton = $_POST['_csrf'] ?? '';

		if (!is_string($jeton) || !hash_equals(csrf_token(), $jeton)) {
			$this->app->json(
				['success' => false, 'message' => 'Jeton CSRF invalide.'],
				403
			);
			return;
		}

		$email = isset($_POST['email']) && is_string($_POST['email'])
			? trim($_POST['email'])
			: null;

		$this->app->json(
			[
				'success' => true,
				'id' => (int) $id,
				'email' => $email,
			],
			200,
			true,
			'utf-8',
			JSON_PRETTY_PRINT
		);
	}
}
