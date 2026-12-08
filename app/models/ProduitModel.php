<?php

namespace app\models;

use PDO;

/**
 * Modèle de démonstration conservé depuis le squelette FlightPHP.
 * Il utilise désormais la table « produits » du schéma de la clinique.
 */
class ProduitModel
{
	private PDO $db;

	public function __construct(PDO $db)
	{
		$this->db = $db;
	}

	/**
	 * @return array<int, array<string, mixed>>
	 */
	public function getAll(): array
	{
		$requete = $this->db->prepare(
			'SELECT id, nom, type, description, prix_unitaire, quantite_stock, categorie_id
			 FROM produits
			 WHERE est_actif = 1 AND date_suppression IS NULL
			 ORDER BY nom COLLATE NOCASE ASC'
		);
		$requete->execute();

		$produits = [];
		foreach ($requete->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
			$produits[] = $this->mapper($ligne);
		}

		return $produits;
	}

	/**
	 * @return array<string, mixed>|null
	 */
	public function getById($id): ?array
	{
		$requete = $this->db->prepare(
			'SELECT id, nom, type, description, prix_unitaire, quantite_stock, categorie_id
			 FROM produits
			 WHERE id = :id AND est_actif = 1 AND date_suppression IS NULL
			 LIMIT 1'
		);
		$requete->execute([':id' => (int) $id]);

		$ligne = $requete->fetch(PDO::FETCH_ASSOC);

		return $ligne === false ? null : $this->mapper($ligne);
	}

	/**
	 * Conserve la forme de sortie attendue par l'API d'exemple
	 * (id, nom, prix, images) tout en utilisant le vrai schéma.
	 *
	 * @param array<string, mixed> $ligne
	 * @return array<string, mixed>
	 */
	private function mapper(array $ligne): array
	{
		return [
			'id' => (int) $ligne['id'],
			'nom' => (string) $ligne['nom'],
			'type' => (string) $ligne['type'],
			'description' => $ligne['description'],
			'prix' => (float) $ligne['prix_unitaire'],
			'quantite_stock' => $ligne['quantite_stock'] !== null
				? (int) $ligne['quantite_stock']
				: null,
			'categorie_id' => $ligne['categorie_id'] !== null
				? (int) $ligne['categorie_id']
				: null,
			// Le schéma de la clinique ne prévoit pas d'image : champ conservé
			// à null pour ne pas casser le contrat de l'API d'exemple.
			'images' => null,
		];
	}
}
