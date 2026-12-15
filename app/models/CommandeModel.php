<?php

namespace app\models;

use Flight;
use PDO;
use Throwable;

/**
 * === Méthodes documentées ===
 *
 * Pour référence interface — les implémentations complètes existent
 * plus bas dans la classe CommandeModel.
 *
 * public static function lister(): array
 * public static function trouver(int $id): ?array
 * public static function creer(array $data): int
 * public static function modifier(int $id, array $data): bool
 * public static function supprimer(int $id): bool
 */

/**
 * Statuts officiels d'une commande.
 */

class CommandeModel
{
	/** Statuts officiels d'une commande. */
	public const STATUTS = [
		'draft' => 'Brouillon',
		'validated' => 'Validée',
		'delivered' => 'Livrée',
		'cancelled' => 'Annulée',
	];

	/** Transitions autorisées entre deux statuts. */
	private const TRANSITIONS = [
		'draft' => ['validated', 'cancelled'],
		'validated' => ['delivered', 'cancelled'],
		'delivered' => [],
		'cancelled' => [],
	];

	private PDO $db;

	public function __construct(PDO $db)
	{
		$this->db = $db;
	}

	public function listPage(
		string $search,
		string $status,
		string $sort,
		string $direction,
		int $page,
		string $dateDebut = '',
		string $dateFin = '',
		int $perPage = 20,
		bool $enRetard = false
	): array
	{
		$sortColumns = [
			'date_commande' => 'o.date_commande',
			'montant_total' => 'o.montant_total',
			'statut' => 'o.statut',
			'client' => 'c.nom',
			'animal' => 'a.nom',
		];
		$orderBy = $sortColumns[$sort] ?? 'o.date_commande';
		$orderDirection = strtolower($direction) === 'asc' ? 'ASC' : 'DESC';
		$term = '%' . $search . '%';
		$conditions = ['o.date_suppression IS NULL', 'c.date_suppression IS NULL'];
		$params = [];
		if ($search !== '') {
			$conditions[] = '(c.nom LIKE :search OR c.prenom LIKE :search OR CAST(o.id AS TEXT) LIKE :search)';
			$params['search'] = $term;
		}
		if (array_key_exists($status, self::STATUTS)) {
			$conditions[] = 'o.statut = :status';
			$params['status'] = $status;
		}
		if ($dateDebut !== '') {
			$conditions[] = 'date(o.date_commande) >= date(:date_debut)';
			$params['date_debut'] = $dateDebut;
		}
		if ($dateFin !== '') {
			$conditions[] = 'date(o.date_commande) <= date(:date_fin)';
			$params['date_fin'] = $dateFin;
		}
		if ($enRetard) {
			$conditions[] = "o.statut IN ('draft', 'validated') AND date(o.date_commande) <= date('now', '-7 days')";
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
			$this->enregistrerHistorique($orderId, null, (string) $data['statut'], $userId);
			$this->db->commit();
			return $orderId;
		} catch (Throwable $error) {
			$this->db->rollBack();
			throw $error;
		}
	}

	/**
	 * Modifie une commande et remplace ses lignes.
	 * Le prix unitaire d'un produit déjà présent est conservé.
	 */
	public function update(int $id, array $data, ?int $userId = null): void
	{
		$ancienne = $this->find($id);
		if ($ancienne === null) {
			throw new \DomainException('Commande introuvable.');
		}

		$anciensPrix = [];
		foreach ($ancienne['lignes'] as $ligne) {
			$anciensPrix[(int) $ligne['produit_id']] = (int) $ligne['prix_unitaire'];
		}

		$this->db->beginTransaction();
		try {
			$update = $this->db->prepare(
				'UPDATE commandes
				 SET client_id = :client_id,
				     animal_id = :animal_id,
				     statut = :statut,
				     notes = :notes,
				     date_modification = datetime("now")
				 WHERE id = :id AND date_suppression IS NULL'
			);
			$update->execute([
				'client_id' => (int) $data['client_id'],
				'animal_id' => $data['animal_id'] === '' ? null : (int) $data['animal_id'],
				'statut' => $data['statut'],
				'notes' => trim($data['notes']) ?: null,
				'id' => $id,
			]);
			if ($update->rowCount() !== 1) {
				throw new \DomainException('Commande introuvable.');
			}

			$delete = $this->db->prepare('DELETE FROM lignes_commande WHERE commande_id = :id');
			$delete->execute(['id' => $id]);

			$line = $this->db->prepare(
				'INSERT INTO lignes_commande (commande_id, produit_id, quantite, prix_unitaire)
				 SELECT :commande_id, id, :quantite, COALESCE(:prix_unitaire, prix_unitaire)
				 FROM produits
				 WHERE id = :produit_id AND date_suppression IS NULL AND est_actif = 1'
			);
			foreach ($data['lignes'] as $entry) {
				$produitId = (int) $entry['produit_id'];
				$line->execute([
					'commande_id' => $id,
					'produit_id' => $produitId,
					'quantite' => (int) $entry['quantite'],
					'prix_unitaire' => $anciensPrix[$produitId] ?? null,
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
			if ((string) $ancienne['statut'] !== (string) $data['statut']) {
				$this->enregistrerHistorique($id, (string) $ancienne['statut'], (string) $data['statut'], $userId);
			}
			$this->db->commit();
		} catch (\Throwable $error) {
			$this->db->rollBack();
			throw $error;
		}
	}

	/**
	 * Change uniquement le statut d'une commande et conserve l'historique.
	 */
	public function changerStatut(int $id, string $statut, ?int $userId = null): bool
	{
		$ancienne = $this->find($id);
		if ($ancienne === null || (string) $ancienne['statut'] === $statut) {
			return false;
		}

		$this->db->beginTransaction();
		try {
			$stmt = $this->db->prepare(
				'UPDATE commandes
				 SET statut = :statut, date_modification = datetime("now")
				 WHERE id = :id AND date_suppression IS NULL'
			);
			$stmt->execute(['statut' => $statut, 'id' => $id]);
			if ($stmt->rowCount() !== 1) {
				$this->db->rollBack();
				return false;
			}
			$this->enregistrerHistorique($id, (string) $ancienne['statut'], $statut, $userId);
			$this->db->commit();
			return true;
		} catch (\Throwable $error) {
			$this->db->rollBack();
			throw $error;
		}
	}

	/**
	 * Historique chronologique des statuts d'une commande.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public function historique(int $commandeId): array
	{
		$stmt = $this->db->prepare(
			'SELECT h.id, h.ancien_statut, h.nouveau_statut, h.date_creation,
			        h.utilisateur_id, u.nom_complet AS utilisateur_nom
			 FROM historique_statuts_commandes h
			 LEFT JOIN utilisateurs u ON u.id = h.utilisateur_id
			 WHERE h.commande_id = :id
			 ORDER BY h.date_creation, h.id'
		);
		$stmt->execute(['id' => $commandeId]);
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

	private function enregistrerHistorique(int $commandeId, ?string $ancien, string $nouveau, ?int $utilisateurId): void
	{
		$stmt = $this->db->prepare(
			'INSERT INTO historique_statuts_commandes
			 (commande_id, ancien_statut, nouveau_statut, utilisateur_id)
			 VALUES (:commande_id, :ancien, :nouveau, :utilisateur_id)'
		);
		$stmt->execute([
			'commande_id' => $commandeId,
			'ancien' => $ancien,
			'nouveau' => $nouveau,
			'utilisateur_id' => $utilisateurId,
		]);
	}

	public function transitionAutorisee(string $actuel, string $nouveau): bool
	{
		if ($actuel === $nouveau) {
			return true;
		}

		return in_array($nouveau, self::TRANSITIONS[$actuel] ?? [], true);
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

	/**
	 * Liste les commandes, avec filtre et pagination facultatifs.
	 * Sans paramètre, se comporte comme avant (toutes les lignes, tri par id).
	 */
	public static function lister(?string $statut = null, ?int $limite = null, int $decalage = 0): array
	{
		$pdo = Flight::db();
		$sql = 'SELECT * FROM commandes';
		$params = [];
		if ($statut !== null && $statut !== '') {
			$sql .= ' WHERE statut = :statut';
			$params['statut'] = $statut;
		}
		$sql .= ' ORDER BY id';
		if ($limite !== null) {
			$sql .= ' LIMIT :limite OFFSET :decalage';
		}
		$stmt = $pdo->prepare($sql);
		foreach ($params as $cle => $valeur) {
			$stmt->bindValue(':' . $cle, $valeur, PDO::PARAM_STR);
		}
		if ($limite !== null) {
			$stmt->bindValue(':limite', max(0, $limite), PDO::PARAM_INT);
			$stmt->bindValue(':decalage', max(0, $decalage), PDO::PARAM_INT);
		}
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

	/**
	 * Compte les commandes, éventuellement filtrées par statut.
	 */
	public static function compter(?string $statut = null): int
	{
		$pdo = Flight::db();
		if ($statut !== null && $statut !== '') {
			$stmt = $pdo->prepare('SELECT COUNT(*) FROM commandes WHERE statut = :statut');
			$stmt->execute(['statut' => $statut]);
			return (int) $stmt->fetchColumn();
		}
		return (int) $pdo->query('SELECT COUNT(*) FROM commandes')->fetchColumn();
	}

	public static function trouver(int $id): ?array
	{
		$pdo = Flight::db();
		$stmt = $pdo->prepare('SELECT * FROM commandes WHERE id = :id');
		$stmt->execute(['id' => $id]);
		return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
	}

	public static function creer(array $data): int
	{
		$pdo = Flight::db();
		$stmt = $pdo->prepare(
			'INSERT INTO commandes (client_id, animal_id, utilisateur_id, statut, notes)
			VALUES (:client_id, :animal_id, :utilisateur_id, :statut, :notes)'
		);
		$stmt->execute([
			'client_id' => $data['client_id'] ?? 0,
			'animal_id' => $data['animal_id'] ?? null,
			'utilisateur_id' => $data['utilisateur_id'] ?? 0,
			'statut' => $data['statut'] ?? 'draft',
			'notes' => $data['notes'] ?? '',
		]);
		return (int) $pdo->lastInsertId();
	}


	
	public static function modifier(int $id, array $data): bool
	{
		$pdo = Flight::db();
		$stmt = $pdo->prepare(
			'UPDATE commandes
			 SET client_id = :client_id,
			     animal_id = :animal_id,
			     statut = :statut,
			     notes = :notes
			 WHERE id = :id'
		);
		$stmt->execute([
			'client_id' => $data['client_id'] ?? 0,
			'animal_id' => $data['animal_id'] ?? null,
			'statut' => $data['statut'] ?? 'draft',
			'notes' => $data['notes'] ?? '',
			'id' => $id,
		]);
		return $stmt->rowCount() === 1;
	}

	public static function supprimer(int $id): bool
	{
		$pdo = Flight::db();
		$stmt = $pdo->prepare('DELETE FROM commandes WHERE id = :id');
		$stmt->execute(['id' => $id]);
		return $stmt->rowCount() === 1;
	}

	/**
	 * Validation commune d'une commande (API et formulaire web).
	 *
	 * @return array<string, string> Erreurs indexées par champ, vide si valide.
	 */
	public static function valider(array $data): array
	{
		$erreurs = [];
		if (empty($data['client'])) {
			$erreurs['client'] = 'obligatoire';
		}
		if (!isset($data['montant']) || !is_numeric($data['montant']) || $data['montant'] < 0) {
			$erreurs['montant'] = 'entier positif attendu';
		}
		if (array_key_exists('statut', $data) && $data['statut'] !== ''
			&& !array_key_exists((string) $data['statut'], self::STATUTS)) {
			$erreurs['statut'] = 'statut invalide';
		}
		$date = $data['date_cmd'] ?? $data['date_commande'] ?? null;
		if ($date !== null && $date !== '') {
			$objet = \DateTimeImmutable::createFromFormat('!Y-m-d', (string) $date);
			if ($objet === false || $objet->format('Y-m-d') !== (string) $date) {
				$erreurs['date_cmd'] = 'date au format AAAA-MM-JJ attendue';
			}
		}
		return $erreurs;
	}

}
