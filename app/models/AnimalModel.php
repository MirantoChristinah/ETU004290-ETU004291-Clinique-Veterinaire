<?php

namespace app\models;

use PDO;

class AnimalModel
{
	private PDO $db;

	public function __construct(PDO $db)
	{
		$this->db = $db;
	}

	public function listPage(string $search, int $page, string $sort = 'nom', string $direction = 'asc', int $perPage = 20): array
	{
		$term = '%' . $search . '%';
		$filter = '(a.nom LIKE :search OR e.nom LIKE :search OR r.nom LIKE :search OR c.nom LIKE :search OR c.prenom LIKE :search)';
		$sortColumns = [
			'nom' => 'a.nom COLLATE NOCASE',
			'espece' => 'e.nom COLLATE NOCASE',
			'race' => 'r.nom COLLATE NOCASE',
			'client' => 'c.nom COLLATE NOCASE',
			'naissance' => 'a.date_naissance',
		];
		$orderBy = $sortColumns[$sort] ?? $sortColumns['nom'];
		$orderDirection = strtolower($direction) === 'desc' ? 'DESC' : 'ASC';
		$count = $this->db->prepare(
			"SELECT COUNT(*) FROM animaux a
			JOIN clients c ON c.id = a.client_id
			JOIN espece e ON e.id_espece = a.id_espece
			LEFT JOIN race r ON r.id_race = a.id_race
			WHERE a.date_suppression IS NULL AND c.date_suppression IS NULL AND $filter"
		);
		$count->execute(['search' => $term]);
		$total = (int) $count->fetchColumn();

		$stmt = $this->db->prepare(
			"SELECT a.id, a.nom, a.id_espece, a.id_race,
				e.nom AS espece, r.nom AS race,
				a.date_naissance, a.sexe,
				c.id AS client_id, c.prenom AS client_prenom, c.nom AS client_nom
			FROM animaux a
			JOIN clients c ON c.id = a.client_id
			JOIN espece e ON e.id_espece = a.id_espece
			LEFT JOIN race r ON r.id_race = a.id_race
			WHERE a.date_suppression IS NULL AND c.date_suppression IS NULL AND $filter
			ORDER BY $orderBy $orderDirection, a.id DESC LIMIT :limit OFFSET :offset"
		);
		$stmt->bindValue(':search', $term, PDO::PARAM_STR);
		$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
		$stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
		$stmt->execute();
		return ['items' => $stmt->fetchAll(PDO::FETCH_ASSOC), 'total' => $total, 'perPage' => $perPage];
	}

	public function find(int $id): ?array
	{
		$stmt = $this->db->prepare(
			'SELECT a.*, e.nom AS espece, r.nom AS race,
				c.prenom AS client_prenom, c.nom AS client_nom
			FROM animaux a
			JOIN clients c ON c.id = a.client_id
			JOIN espece e ON e.id_espece = a.id_espece
			LEFT JOIN race r ON r.id_race = a.id_race
			WHERE a.id = :id AND a.date_suppression IS NULL AND c.date_suppression IS NULL'
		);
		$stmt->execute(['id' => $id]);
		$animal = $stmt->fetch(PDO::FETCH_ASSOC);
		return $animal ?: null;
	}

	public function save(array $data, ?int $id = null): int
	{
		$raceId = trim((string) ($data['id_race'] ?? ''));
		$fields = [
			'client_id' => (int) $data['client_id'],
			'nom' => trim((string) $data['nom']),
			'id_espece' => (int) $data['id_espece'],
			'id_race' => $raceId === '' ? null : (int) $raceId,
			'date_naissance' => trim((string) ($data['date_naissance'] ?? '')) ?: null,
			'sexe' => $data['sexe'],
			'poids_kg' => ($data['poids_kg'] ?? '') === '' ? null : (float) $data['poids_kg'],
			'notes' => trim((string) ($data['notes'] ?? '')) ?: null,
		];

		if ($id === null) {
			$stmt = $this->db->prepare(
				'INSERT INTO animaux (client_id, nom, id_espece, id_race, date_naissance, sexe, poids_kg, notes)
				VALUES (:client_id, :nom, :id_espece, :id_race, :date_naissance, :sexe, :poids_kg, :notes)'
			);
			$stmt->execute($fields);
			return (int) $this->db->lastInsertId();
		}

		$fields['id'] = $id;
		$stmt = $this->db->prepare(
			'UPDATE animaux SET client_id = :client_id, nom = :nom, id_espece = :id_espece,
				id_race = :id_race, date_naissance = :date_naissance, sexe = :sexe,
				poids_kg = :poids_kg, notes = :notes, date_modification = datetime("now")
			WHERE id = :id AND date_suppression IS NULL'
		);
		$stmt->execute($fields);
		return $id;
	}

	public function softDelete(int $id): bool
	{
		$stmt = $this->db->prepare(
			'UPDATE animaux SET date_suppression = datetime("now"), date_modification = datetime("now")
			WHERE id = :id AND date_suppression IS NULL'
		);
		$stmt->execute(['id' => $id]);
		return $stmt->rowCount() === 1;
	}

	public function activeClients(): array
	{
		return $this->db->query(
			'SELECT id, prenom, nom FROM clients WHERE date_suppression IS NULL ORDER BY nom, prenom'
		)->fetchAll(PDO::FETCH_ASSOC);
	}

	public function especes(): array
	{
		return $this->db->query(
			'SELECT id_espece, nom FROM espece ORDER BY nom COLLATE NOCASE'
		)->fetchAll(PDO::FETCH_ASSOC);
	}

	public function races(): array
	{
		return $this->db->query(
			'SELECT r.id_race, r.id_espece, r.nom, e.nom AS espece_nom
			FROM race r JOIN espece e ON e.id_espece = r.id_espece
			ORDER BY e.nom COLLATE NOCASE, r.nom COLLATE NOCASE'
		)->fetchAll(PDO::FETCH_ASSOC);
	}

	public function especeExists(int $id): bool
	{
		$stmt = $this->db->prepare('SELECT 1 FROM espece WHERE id_espece = :id');
		$stmt->execute(['id' => $id]);
		return (bool) $stmt->fetchColumn();
	}

	public function raceBelongsToEspece(int $raceId, int $especeId): bool
	{
		$stmt = $this->db->prepare(
			'SELECT 1 FROM race WHERE id_race = :race_id AND id_espece = :espece_id'
		);
		$stmt->execute(['race_id' => $raceId, 'espece_id' => $especeId]);
		return (bool) $stmt->fetchColumn();
	}
}
