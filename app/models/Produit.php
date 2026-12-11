<?php

declare(strict_types=1);

namespace app\models;

use PDO;

/**
 * Accès aux produits et services.
 *
 * Les produits sont supprimés logiquement via date_suppression. Les services
 * ont toujours quantite_stock à NULL ; les produits ont un stock obligatoire.
 */
class Produit
{
	public const TYPES = ['produit', 'service'];

	/** Colonnes de tri autorisées (jamais construites depuis l'entrée utilisateur). */
	public const TRIS = [
		'nom' => 'p.nom COLLATE NOCASE',
		'type' => 'p.type',
		'categorie' => 'c.nom COLLATE NOCASE',
		'prix' => 'p.prix_unitaire',
		'stock' => 'p.quantite_stock',
		'statut' => 'p.est_actif',
		'date_creation' => 'p.date_creation',
		'date_modification' => 'p.date_modification',
	];

	public const PAR_PAGE = 10;

	private PDO $db;

	public function __construct(PDO $db)
	{
		$this->db = $db;
	}

	/**
	 * Liste paginée et filtrée des produits non supprimés.
	 *
	 * @param array{recherche?: string, categorie_id?: int|null, type?: string} $filtres
	 * @return array<int, array<string, mixed>>
	 */
	public function lister(
		array $filtres,
		string $tri,
		string $ordre,
		int $page,
		int $parPage = self::PAR_PAGE
	): array {
		[$conditions, $parametres] = $this->conditions($filtres);

		$colonneTri = self::TRIS[$tri] ?? self::TRIS['nom'];
		$sens = strtolower($ordre) === 'desc' ? 'DESC' : 'ASC';
		$offset = max(0, ($page - 1) * $parPage);

		$sql = 'SELECT p.id, p.categorie_id, p.nom, p.type, p.description,
		               p.prix_unitaire, p.quantite_stock, p.est_actif,
		               p.date_creation, p.date_modification,
		               c.nom AS categorie_nom
		        FROM produits p
		        LEFT JOIN categories c ON c.id = p.categorie_id
		        WHERE ' . implode(' AND ', $conditions) . '
		        ORDER BY ' . $colonneTri . ' ' . $sens . ', p.id ASC
		        LIMIT :limite OFFSET :offset';

		$requete = $this->db->prepare($sql);

		foreach ($parametres as $nom => $valeur) {
			$requete->bindValue($nom, $valeur, is_int($valeur) ? PDO::PARAM_INT : PDO::PARAM_STR);
		}

		$requete->bindValue(':limite', $parPage, PDO::PARAM_INT);
		$requete->bindValue(':offset', $offset, PDO::PARAM_INT);
		$requete->execute();

		return $requete->fetchAll();
	}

	/**
	 * @param array{recherche?: string, categorie_id?: int|null, type?: string} $filtres
	 */
	public function compter(array $filtres): int
	{
		[$conditions, $parametres] = $this->conditions($filtres);

		$sql = 'SELECT COUNT(*)
		        FROM produits p
		        WHERE ' . implode(' AND ', $conditions);

		$requete = $this->db->prepare($sql);

		foreach ($parametres as $nom => $valeur) {
			$requete->bindValue($nom, $valeur, is_int($valeur) ? PDO::PARAM_INT : PDO::PARAM_STR);
		}

		$requete->execute();

		return (int) $requete->fetchColumn();
	}

	/**
	 * @return array<string, mixed>|null
	 */
	public function trouverParId(int $id, bool $inclureSupprimes = false): ?array
	{
		$sql = 'SELECT p.id, p.categorie_id, p.nom, p.type, p.description,
		               p.prix_unitaire, p.quantite_stock, p.est_actif,
		               p.date_suppression, p.date_creation, p.date_modification,
		               c.nom AS categorie_nom
		        FROM produits p
		        LEFT JOIN categories c ON c.id = p.categorie_id
		        WHERE p.id = :id';

		if ($inclureSupprimes === false) {
			$sql .= ' AND p.date_suppression IS NULL';
		}

		$sql .= ' LIMIT 1';

		$requete = $this->db->prepare($sql);
		$requete->execute([':id' => $id]);

		$ligne = $requete->fetch();

		return $ligne === false ? null : $ligne;
	}

	/**
	 * @param array<string, mixed> $donnees
	 */
	public function creer(array $donnees): int
	{
		$requete = $this->db->prepare(
			'INSERT INTO produits
			 (categorie_id, nom, type, description, prix_unitaire, quantite_stock,
			  est_actif, date_creation, date_modification)
			 VALUES
			 (:categorie_id, :nom, :type, :description, :prix_unitaire, :quantite_stock,
			  :est_actif, datetime(\'now\'), datetime(\'now\'))'
		);
		$requete->execute([
			':categorie_id' => $donnees['categorie_id'],
			':nom' => $donnees['nom'],
			':type' => $donnees['type'],
			':description' => $donnees['description'],
			':prix_unitaire' => $donnees['prix_unitaire'],
			':quantite_stock' => $donnees['quantite_stock'],
			':est_actif' => $donnees['est_actif'],
		]);

		return (int) $this->db->lastInsertId();
	}

	/**
	 * @param array<string, mixed> $donnees
	 */
	public function mettreAJour(int $id, array $donnees): void
	{
		$requete = $this->db->prepare(
			'UPDATE produits
			 SET categorie_id = :categorie_id,
			     nom = :nom,
			     type = :type,
			     description = :description,
			     prix_unitaire = :prix_unitaire,
			     quantite_stock = :quantite_stock,
			     est_actif = :est_actif,
			     date_modification = datetime(\'now\')
			 WHERE id = :id
			   AND date_suppression IS NULL'
		);
		$requete->execute([
			':categorie_id' => $donnees['categorie_id'],
			':nom' => $donnees['nom'],
			':type' => $donnees['type'],
			':description' => $donnees['description'],
			':prix_unitaire' => $donnees['prix_unitaire'],
			':quantite_stock' => $donnees['quantite_stock'],
			':est_actif' => $donnees['est_actif'],
			':id' => $id,
		]);
	}

	/**
	 * Suppression logique : le produit reste en base mais n'apparaît plus.
	 */
	public function supprimerLogiquement(int $id): void
	{
		$requete = $this->db->prepare(
			'UPDATE produits
			 SET date_suppression = datetime(\'now\'),
			     date_modification = datetime(\'now\')
			 WHERE id = :id
			   AND date_suppression IS NULL'
		);
		$requete->execute([':id' => $id]);
	}

	public function compterParCategorie(int $categorieId): int
	{
		return $this->compter(['categorie_id' => $categorieId]);
	}

	/**
	 * Construit les conditions SQL communes à la liste et au comptage.
	 *
	 * @param array{recherche?: string, categorie_id?: int|null, type?: string} $filtres
	 * @return array{0: array<int, string>, 1: array<string, int|string>}
	 */
	private function conditions(array $filtres): array
	{
		$conditions = ['p.date_suppression IS NULL'];
		$parametres = [];

		$recherche = isset($filtres['recherche']) && is_string($filtres['recherche'])
			? trim($filtres['recherche'])
			: '';

		if ($recherche !== '') {
			$recherche = str_replace(
				['\\', '%', '_'],
				['\\\\', '\\%', '\\_'],
				$recherche
			);
			$conditions[] = "(p.nom LIKE :recherche ESCAPE '\\' OR p.description LIKE :recherche ESCAPE '\\')";
			$parametres[':recherche'] = '%' . $recherche . '%';
		}

		if (array_key_exists('categorie_id', $filtres) && $filtres['categorie_id'] !== null) {
			if ((int) $filtres['categorie_id'] === 0) {
				$conditions[] = 'p.categorie_id IS NULL';
			} else {
				$conditions[] = 'p.categorie_id = :categorie_id';
				$parametres[':categorie_id'] = (int) $filtres['categorie_id'];
			}
		}

		$type = isset($filtres['type']) && is_string($filtres['type'])
			? $filtres['type']
			: '';

		if (in_array($type, self::TYPES, true)) {
			$conditions[] = 'p.type = :type';
			$parametres[':type'] = $type;
		}

		$stock = isset($filtres['stock']) && is_string($filtres['stock']) ? $filtres['stock'] : '';
		if ($stock === 'bas') {
			$conditions[] = "p.type = 'produit' AND p.quantite_stock <= 5";
		}

		return [$conditions, $parametres];
	}
}
