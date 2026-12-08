<?php

declare(strict_types=1);

namespace app\models;

use PDO;

/**
 * Accès aux catégories de produits et services.
 *
 * Une catégorie est supprimée définitivement. La clé étrangère de la table
 * produits utilise ON DELETE SET NULL : les produits concernés deviennent
 * simplement « sans catégorie ».
 */
class Categorie
{
	private PDO $db;

	public function __construct(PDO $db)
	{
		$this->db = $db;
	}

	/**
	 * @return array<int, array<string, mixed>>
	 */
	public function toutes(): array
	{
		$requete = $this->db->prepare(
			'SELECT c.id, c.nom, c.description, c.date_creation,
			        COUNT(p.id) AS nb_produits
			 FROM categories c
			 LEFT JOIN produits p
			        ON p.categorie_id = c.id
			       AND p.date_suppression IS NULL
			 GROUP BY c.id, c.nom, c.description, c.date_creation
			 ORDER BY c.nom COLLATE NOCASE ASC'
		);
		$requete->execute();

		return $requete->fetchAll();
	}

	/**
	 * @return array<string, mixed>|null
	 */
	public function trouverParId(int $id): ?array
	{
		$requete = $this->db->prepare(
			'SELECT id, nom, description, date_creation
			 FROM categories
			 WHERE id = :id
			 LIMIT 1'
		);
		$requete->execute([':id' => $id]);

		$ligne = $requete->fetch();

		return $ligne === false ? null : $ligne;
	}

	public function nomExiste(string $nom, ?int $exclureId = null): bool
	{
		$sql = 'SELECT COUNT(*) FROM categories WHERE nom = :nom';
		$parametres = [':nom' => $nom];

		if ($exclureId !== null) {
			$sql .= ' AND id <> :id';
			$parametres[':id'] = $exclureId;
		}

		$requete = $this->db->prepare($sql);
		$requete->execute($parametres);

		return (int) $requete->fetchColumn() > 0;
	}

	public function creer(string $nom, ?string $description): int
	{
		$requete = $this->db->prepare(
			'INSERT INTO categories (nom, description, date_creation)
			 VALUES (:nom, :description, datetime(\'now\'))'
		);
		$requete->execute([
			':nom' => $nom,
			':description' => $description,
		]);

		return (int) $this->db->lastInsertId();
	}

	public function mettreAJour(int $id, string $nom, ?string $description): void
	{
		$requete = $this->db->prepare(
			'UPDATE categories
			 SET nom = :nom,
			     description = :description
			 WHERE id = :id'
		);
		$requete->execute([
			':nom' => $nom,
			':description' => $description,
			':id' => $id,
		]);
	}

	public function supprimer(int $id): void
	{
		$requete = $this->db->prepare('DELETE FROM categories WHERE id = :id');
		$requete->execute([':id' => $id]);
	}

	public function nombreProduits(int $id): int
	{
		$requete = $this->db->prepare(
			'SELECT COUNT(*)
			 FROM produits
			 WHERE categorie_id = :id
			   AND date_suppression IS NULL'
		);
		$requete->execute([':id' => $id]);

		return (int) $requete->fetchColumn();
	}
}
