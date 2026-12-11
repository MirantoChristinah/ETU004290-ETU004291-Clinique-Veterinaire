<?php

namespace app\models;

use PDO;

class CorbeilleModel
{
	private PDO $db;

	public function __construct(PDO $db)
	{
		$this->db = $db;
	}

	public function listPage(int $page, int $perPage = 20): array
	{
		$union = "SELECT id, 'client' AS type, prenom || ' ' || nom AS libelle, date_suppression
				FROM clients WHERE date_suppression IS NOT NULL
			UNION ALL
			SELECT a.id, 'animal', a.nom || ' (' || e.nom || ')', a.date_suppression
				FROM animaux a
				JOIN espece e ON e.id_espece = a.id_espece
				WHERE a.date_suppression IS NOT NULL
			UNION ALL
			SELECT id, 'commande', 'Commande #' || id, date_suppression
				FROM commandes WHERE date_suppression IS NOT NULL";
		$total = (int) $this->db->query("SELECT COUNT(*) FROM ($union)")->fetchColumn();
		$stmt = $this->db->prepare(
			"SELECT * FROM ($union) ORDER BY date_suppression DESC LIMIT :limit OFFSET :offset"
		);
		$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
		$stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
		$stmt->execute();
		return ['items' => $stmt->fetchAll(PDO::FETCH_ASSOC), 'total' => $total, 'perPage' => $perPage];
	}

	public function restore(string $type, int $id): bool
	{
		$table = $this->table($type);
		$this->assertRestorable($type, $id);
		$stmt = $this->db->prepare(
			"UPDATE $table SET date_suppression = NULL, date_modification = datetime('now')
			WHERE id = :id AND date_suppression IS NOT NULL"
		);
		$stmt->execute(['id' => $id]);
		return $stmt->rowCount() === 1;
	}

	/**
	 * Vérifie que les données liées nécessaires sont encore actives.
	 * Règle : on ne restaure pas un élément dont le parent est encore dans la corbeille.
	 * - client : aucune donnée liée n'a été supprimée en cascade, restauration directe.
	 * - animal : le client propriétaire doit être actif.
	 * - commande : le client doit être actif ; l'animal lié (s'il existe) doit être actif.
	 */
	private function assertRestorable(string $type, int $id): void
	{
		if ($type === 'animal') {
			$stmt = $this->db->prepare(
				"SELECT c.date_suppression AS client_supprime
				 FROM animaux a JOIN clients c ON c.id = a.client_id
				 WHERE a.id = :id AND a.date_suppression IS NOT NULL"
			);
			$stmt->execute(['id' => $id]);
			$row = $stmt->fetch(PDO::FETCH_ASSOC);
			if ($row && $row['client_supprime'] !== null) {
				throw new \DomainException('Restaurez d’abord le client propriétaire de cet animal.');
			}
			return;
		}

		if ($type === 'commande') {
			$stmt = $this->db->prepare(
				"SELECT c.date_suppression AS client_supprime, a.date_suppression AS animal_supprime
				 FROM commandes o
				 JOIN clients c ON c.id = o.client_id
				 LEFT JOIN animaux a ON a.id = o.animal_id
				 WHERE o.id = :id AND o.date_suppression IS NOT NULL"
			);
			$stmt->execute(['id' => $id]);
			$row = $stmt->fetch(PDO::FETCH_ASSOC);
			if (!$row) {
				return;
			}
			if ($row['client_supprime'] !== null) {
				throw new \DomainException('Restaurez d’abord le client lié à cette commande.');
			}
			if ($row['animal_supprime'] !== null) {
				throw new \DomainException('Restaurez d’abord l’animal lié à cette commande.');
			}
		}
	}

	public function deletePermanently(string $type, int $id): bool
	{
		$table = $this->table($type);
		$stmt = $this->db->prepare("DELETE FROM $table WHERE id = :id AND date_suppression IS NOT NULL");
		$stmt->execute(['id' => $id]);
		return $stmt->rowCount() === 1;
	}

	private function table(string $type): string
	{
		$tables = ['client' => 'clients', 'animal' => 'animaux', 'commande' => 'commandes'];
		if (!isset($tables[$type])) {
			throw new \InvalidArgumentException('Type de corbeille invalide.');
		}
		return $tables[$type];
	}
}
