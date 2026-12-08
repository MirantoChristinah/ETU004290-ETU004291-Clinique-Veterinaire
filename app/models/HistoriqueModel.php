<?php

namespace app\models;

use PDO;

class HistoriqueModel
{
	private PDO $db;

	public function __construct(PDO $db)
	{
		$this->db = $db;
	}

	public function record(?int $userId, string $action, string $entity, ?int $entityId, ?string $details = null): void
	{
		$stmt = $this->db->prepare(
			'INSERT INTO journaux_actions (utilisateur_id, action, entite, entite_id, details)
			VALUES (:user_id, :action, :entity, :entity_id, :details)'
		);
		$stmt->execute([
			'user_id' => $userId,
			'action' => $action,
			'entity' => $entity,
			'entity_id' => $entityId,
			'details' => $details,
		]);
	}

	public function listPage(int $page, int $perPage = 20): array
	{
		$total = (int) $this->db->query('SELECT COUNT(*) FROM journaux_actions')->fetchColumn();
		$stmt = $this->db->prepare(
			'SELECT j.id, j.action, j.entite, j.entite_id, j.details, j.date_creation,
				u.nom_complet AS utilisateur
			FROM journaux_actions j LEFT JOIN utilisateurs u ON u.id = j.utilisateur_id
			ORDER BY j.date_creation DESC, j.id DESC LIMIT :limit OFFSET :offset'
		);
		$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
		$stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
		$stmt->execute();
		return ['items' => $stmt->fetchAll(PDO::FETCH_ASSOC), 'total' => $total, 'perPage' => $perPage];
	}
}
