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

	public function listPage(string $search, int $page, int $perPage = 20): array
	{
		$term = '%' . $search . '%';
		$filter = '(a.nom LIKE :search OR a.espece LIKE :search OR c.nom LIKE :search OR c.prenom LIKE :search)';
		$count = $this->db->prepare(
			"SELECT COUNT(*) FROM animaux a JOIN clients c ON c.id = a.client_id
			WHERE a.date_suppression IS NULL AND c.date_suppression IS NULL AND $filter"
		);
		$count->execute(['search' => $term]);
		$total = (int) $count->fetchColumn();

		$stmt = $this->db->prepare(
			"SELECT a.id, a.nom, a.espece, a.race, a.date_naissance, a.sexe,
				c.id AS client_id, c.prenom AS client_prenom, c.nom AS client_nom
			FROM animaux a JOIN clients c ON c.id = a.client_id
			WHERE a.date_suppression IS NULL AND c.date_suppression IS NULL AND $filter
			ORDER BY a.nom LIMIT :limit OFFSET :offset"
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
			'SELECT a.*, c.prenom AS client_prenom, c.nom AS client_nom
			FROM animaux a JOIN clients c ON c.id = a.client_id
			WHERE a.id = :id AND a.date_suppression IS NULL AND c.date_suppression IS NULL'
		);
		$stmt->execute(['id' => $id]);
		$animal = $stmt->fetch(PDO::FETCH_ASSOC);
		return $animal ?: null;
	}

	public function save(array $data, ?int $id = null): int
	{
		$fields = [
			'client_id' => (int) $data['client_id'],
			'nom' => trim($data['nom']),
			'espece' => trim($data['espece']),
			'race' => trim($data['race']) ?: null,
			'date_naissance' => trim($data['date_naissance']) ?: null,
			'sexe' => $data['sexe'],
			'poids_kg' => $data['poids_kg'] === '' ? null : (float) $data['poids_kg'],
			'notes' => trim($data['notes']) ?: null,
		];

		if ($id === null) {
			$stmt = $this->db->prepare(
				'INSERT INTO animaux (client_id, nom, espece, race, date_naissance, sexe, poids_kg, notes)
				VALUES (:client_id, :nom, :espece, :race, :date_naissance, :sexe, :poids_kg, :notes)'
			);
			$stmt->execute($fields);
			return (int) $this->db->lastInsertId();
		}

		$fields['id'] = $id;
		$stmt = $this->db->prepare(
			'UPDATE animaux SET client_id = :client_id, nom = :nom, espece = :espece,
				race = :race, date_naissance = :date_naissance, sexe = :sexe,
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
}
