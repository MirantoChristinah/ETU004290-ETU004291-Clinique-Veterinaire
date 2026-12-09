<?php

namespace app\models;

use PDO;

class ClientModel
{
	private PDO $db;

	public function __construct(PDO $db)
	{
		$this->db = $db;
	}

	public function listPage(string $search, string $sort, string $direction, int $page, int $perPage = 20): array
	{
		$columns = [
			'nom' => 'nom',
			'prenom' => 'prenom',
			'email' => 'email',
			'date_creation' => 'date_creation',
		];
		$orderBy = $columns[$sort] ?? 'nom';
		$orderDirection = strtolower($direction) === 'desc' ? 'DESC' : 'ASC';
		$term = '%' . $search . '%';
		$filter = '(nom LIKE :search OR prenom LIKE :search OR email LIKE :search OR telephone LIKE :search)';

		$count = $this->db->prepare("SELECT COUNT(*) FROM clients WHERE date_suppression IS NULL AND $filter");
		$count->execute(['search' => $term]);
		$total = (int) $count->fetchColumn();

		$stmt = $this->db->prepare(
			"SELECT id, prenom, nom, telephone, email, adresse, date_creation
			FROM clients WHERE date_suppression IS NULL AND $filter
			ORDER BY $orderBy $orderDirection LIMIT :limit OFFSET :offset"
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
			'SELECT c.*,
				(SELECT COUNT(*) FROM animaux a WHERE a.client_id = c.id AND a.date_suppression IS NULL) AS nombre_animaux,
				(SELECT COUNT(*) FROM commandes o WHERE o.client_id = c.id AND o.date_suppression IS NULL) AS nombre_commandes
			FROM clients c WHERE c.id = :id AND c.date_suppression IS NULL'
		);
		$stmt->execute(['id' => $id]);
		$client = $stmt->fetch(PDO::FETCH_ASSOC);
		if (!$client) {
			return null;
		}

		$animals = $this->db->prepare(
			'SELECT a.id, a.nom, e.nom AS espece, r.nom AS race
			FROM animaux a
			JOIN espece e ON e.id_espece = a.id_espece
			LEFT JOIN race r ON r.id_race = a.id_race
			WHERE a.client_id = :id AND a.date_suppression IS NULL ORDER BY a.nom'
		);
		$animals->execute(['id' => $id]);
		$client['animaux'] = $animals->fetchAll(PDO::FETCH_ASSOC);

		return $client;
	}

	public function emailAvailable(string $email, ?int $id = null): bool
	{
		if ($email === '') {
			return true;
		}
		$sql = 'SELECT 1 FROM clients WHERE email = :email AND date_suppression IS NULL';
		$params = ['email' => $email];
		if ($id !== null) {
			$sql .= ' AND id != :id';
			$params['id'] = $id;
		}
		$stmt = $this->db->prepare($sql . ' LIMIT 1');
		$stmt->execute($params);
		return !$stmt->fetchColumn();
	}

	public function save(array $data, ?int $id = null): int
	{
		$fields = [
			'prenom' => trim($data['prenom']),
			'nom' => trim($data['nom']),
			'telephone' => trim($data['telephone']) ?: null,
			'email' => trim($data['email']) ?: null,
			'adresse' => trim($data['adresse']) ?: null,
		];

		if ($id === null) {
			$stmt = $this->db->prepare(
				'INSERT INTO clients (prenom, nom, telephone, email, adresse)
				VALUES (:prenom, :nom, :telephone, :email, :adresse)'
			);
			$stmt->execute($fields);
			return (int) $this->db->lastInsertId();
		}

		$fields['id'] = $id;
		$stmt = $this->db->prepare(
			'UPDATE clients SET prenom = :prenom, nom = :nom, telephone = :telephone,
				email = :email, adresse = :adresse, date_modification = datetime("now")
			WHERE id = :id AND date_suppression IS NULL'
		);
		$stmt->execute($fields);
		return $id;
	}

	public function softDelete(int $id): bool
	{
		$relations = $this->db->prepare(
			'SELECT
				(SELECT COUNT(*) FROM animaux WHERE client_id = :id AND date_suppression IS NULL) +
				(SELECT COUNT(*) FROM commandes WHERE client_id = :id AND date_suppression IS NULL)'
		);
		$relations->execute(['id' => $id]);
		if ((int) $relations->fetchColumn() > 0) {
			throw new \DomainException('Archivez d’abord les animaux et commandes actifs associés à ce client.');
		}

		$stmt = $this->db->prepare(
			'UPDATE clients SET date_suppression = datetime("now"), date_modification = datetime("now")
			WHERE id = :id AND date_suppression IS NULL'
		);
		$stmt->execute(['id' => $id]);
		return $stmt->rowCount() === 1;
	}
}
