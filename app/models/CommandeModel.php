<?php

namespace app\models;

use PDO;
use Throwable;

class CommandeModel
{
	private PDO $db;

	public function __construct(PDO $db)
	{
		$this->db = $db;
	}

	public function listPage(string $search, string $status, string $sort, string $direction, int $page, int $perPage = 20): array
	{
		$sortColumns = ['date_commande' => 'o.date_commande', 'montant_total' => 'o.montant_total', 'statut' => 'o.statut'];
		$orderBy = $sortColumns[$sort] ?? 'o.date_commande';
		$orderDirection = strtolower($direction) === 'asc' ? 'ASC' : 'DESC';
		$term = '%' . $search . '%';
		$conditions = ['o.date_suppression IS NULL', 'c.date_suppression IS NULL'];
		$params = [];
		if ($search !== '') {
			$conditions[] = '(c.nom LIKE :search OR c.prenom LIKE :search OR CAST(o.id AS TEXT) LIKE :search)';
			$params['search'] = $term;
		}
		if (in_array($status, ['en_attente', 'payee', 'annulee'], true)) {
			$conditions[] = 'o.statut = :status';
			$params['status'] = $status;
		}
		$where = implode(' AND ', $conditions);
		$count = $this->db->prepare(
			"SELECT COUNT(*) FROM commandes o JOIN clients c ON c.id = o.client_id WHERE $where"
		);
		$count->execute($params);
		$total = (int) $count->fetchColumn();

		$stmt = $this->db->prepare(
			"SELECT o.id, o.date_commande, o.statut, o.montant_total,
				c.id AS client_id, c.prenom AS client_prenom, c.nom AS client_nom,
				a.nom AS animal_nom
			FROM commandes o JOIN clients c ON c.id = o.client_id
			LEFT JOIN animaux a ON a.id = o.animal_id
			WHERE $where ORDER BY $orderBy $orderDirection LIMIT :limit OFFSET :offset"
		);
		foreach ($params as $key => $value) {
			$stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
		}
		$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
		$stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
		$stmt->execute();
		return ['items' => $stmt->fetchAll(PDO::FETCH_ASSOC), 'total' => $total, 'perPage' => $perPage];
	}

	public function find(int $id): ?array
	{
		$stmt = $this->db->prepare(
			'SELECT o.*, c.prenom AS client_prenom, c.nom AS client_nom, a.nom AS animal_nom
			FROM commandes o JOIN clients c ON c.id = o.client_id
			LEFT JOIN animaux a ON a.id = o.animal_id
			WHERE o.id = :id AND o.date_suppression IS NULL'
		);
		$stmt->execute(['id' => $id]);
		$order = $stmt->fetch(PDO::FETCH_ASSOC);
		if (!$order) {
			return null;
		}
		$lines = $this->db->prepare(
			'SELECT l.produit_id, l.quantite, l.prix_unitaire, l.total_ligne, p.nom AS produit_nom
			FROM lignes_commande l JOIN produits p ON p.id = l.produit_id
			WHERE l.commande_id = :id ORDER BY l.id'
		);
		$lines->execute(['id' => $id]);
		$order['lignes'] = $lines->fetchAll(PDO::FETCH_ASSOC);
		return $order;
	}

	public function create(array $data, int $userId): int
	{
		$this->db->beginTransaction();
		try {
			$create = $this->db->prepare(
				'INSERT INTO commandes (client_id, animal_id, utilisateur_id, statut, notes)
				VALUES (:client_id, :animal_id, :utilisateur_id, :statut, :notes)'
			);
			$create->execute([
				'client_id' => (int) $data['client_id'],
				'animal_id' => $data['animal_id'] === '' ? null : (int) $data['animal_id'],
				'utilisateur_id' => $userId,
				'statut' => $data['statut'],
				'notes' => trim($data['notes']) ?: null,
			]);
			$orderId = (int) $this->db->lastInsertId();
			$line = $this->db->prepare(
				'INSERT INTO lignes_commande (commande_id, produit_id, quantite, prix_unitaire)
				SELECT :commande_id, id, :quantite, prix_unitaire
				FROM produits WHERE id = :produit_id AND date_suppression IS NULL AND est_actif = 1'
			);
			foreach ($data['lignes'] as $entry) {
				$line->execute([
					'commande_id' => $orderId,
					'produit_id' => (int) $entry['produit_id'],
					'quantite' => (int) $entry['quantite'],
				]);
				if ($line->rowCount() !== 1) {
					throw new \DomainException('Un produit sélectionné est indisponible.');
				}
			}
			$total = $this->db->prepare(
				'UPDATE commandes SET montant_total =
					(SELECT COALESCE(SUM(total_ligne), 0) FROM lignes_commande WHERE commande_id = :id)
				WHERE id = :id'
			);
			$total->execute(['id' => $orderId]);
			$this->db->commit();
			return $orderId;
		} catch (Throwable $error) {
			$this->db->rollBack();
			throw $error;
		}
	}

	public function update(int $id, array $data): void
	{
		$this->db->beginTransaction();
		try {
			$exists = $this->db->prepare(
				'SELECT 1 FROM commandes WHERE id = :id AND date_suppression IS NULL'
			);
			$exists->execute(['id' => $id]);
			if (!$exists->fetchColumn()) {
				throw new \DomainException('Commande introuvable ou déjà supprimée.');
			}

			$update = $this->db->prepare(
				'UPDATE commandes SET client_id = :client_id, animal_id = :animal_id,
					statut = :statut, notes = :notes, date_modification = datetime("now")
				WHERE id = :id'
			);
			$update->execute([
				'client_id' => (int) $data['client_id'],
				'animal_id' => $data['animal_id'] === '' ? null : (int) $data['animal_id'],
				'statut' => $data['statut'],
				'notes' => trim($data['notes']) ?: null,
				'id' => $id,
			]);

			$delete = $this->db->prepare('DELETE FROM lignes_commande WHERE commande_id = :id');
			$delete->execute(['id' => $id]);

			$line = $this->db->prepare(
				'INSERT INTO lignes_commande (commande_id, produit_id, quantite, prix_unitaire)
				SELECT :commande_id, id, :quantite, prix_unitaire
				FROM produits WHERE id = :produit_id AND date_suppression IS NULL AND est_actif = 1'
			);
			foreach ($data['lignes'] as $entry) {
				$line->execute([
					'commande_id' => $id,
					'produit_id' => (int) $entry['produit_id'],
					'quantite' => (int) $entry['quantite'],
				]);
				if ($line->rowCount() !== 1) {
					throw new \DomainException('Un produit sélectionné est indisponible.');
				}
			}

			$total = $this->db->prepare(
				'UPDATE commandes SET montant_total =
					(SELECT COALESCE(SUM(total_ligne), 0) FROM lignes_commande WHERE commande_id = :id)
				WHERE id = :id'
			);
			$total->execute(['id' => $id]);
			$this->db->commit();
		} catch (Throwable $error) {
			$this->db->rollBack();
			throw $error;
		}
	}

	public function softDelete(int $id): bool
	{
		$stmt = $this->db->prepare(
			'UPDATE commandes SET date_suppression = datetime("now"), date_modification = datetime("now")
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

	public function activeAnimals(): array
	{
		return $this->db->query(
			'SELECT id, client_id, nom FROM animaux WHERE date_suppression IS NULL ORDER BY nom'
		)->fetchAll(PDO::FETCH_ASSOC);
	}

	public function animalBelongsToClient(int $animalId, int $clientId): bool
	{
		$stmt = $this->db->prepare(
			'SELECT 1 FROM animaux WHERE id = :animal_id AND client_id = :client_id AND date_suppression IS NULL'
		);
		$stmt->execute(['animal_id' => $animalId, 'client_id' => $clientId]);
		return (bool) $stmt->fetchColumn();
	}

	public function activeProducts(): array
	{
		return $this->db->query(
			'SELECT id, nom, prix_unitaire FROM produits
			WHERE date_suppression IS NULL AND est_actif = 1 ORDER BY nom'
		)->fetchAll(PDO::FETCH_ASSOC);
	}
}
