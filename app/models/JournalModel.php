<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class JournalModel
{
	private PDO $db;

	public function __construct(PDO $db)
	{
		$this->db = $db;
	}

	/**
	 * @return array<int, array<string, mixed>>
	 */
	public function lister(int $limite = 200, int $offset = 0): array
	{
		$requete = $this->db->prepare(
			'SELECT j.id, j.utilisateur_id, j.action, j.entite, j.entite_id,
			        j.details, j.date_creation, u.nom_complet AS utilisateur_nom
			 FROM journaux_actions j
			 LEFT JOIN utilisateurs u ON u.id = j.utilisateur_id
			 ORDER BY j.date_creation DESC, j.id DESC
			 LIMIT :limite OFFSET :offset'
		);
		$requete->bindValue(':limite', $limite, PDO::PARAM_INT);
		$requete->bindValue(':offset', $offset, PDO::PARAM_INT);
		$requete->execute();

		return $requete->fetchAll();
	}

	public function enregistrer(
		?int $utilisateurId,
		string $action,
		string $entite,
		?int $entiteId = null,
		?string $details = null
	): void {
		$requete = $this->db->prepare(
			'INSERT INTO journaux_actions (utilisateur_id, action, entite, entite_id, details)
			 VALUES (:utilisateur_id, :action, :entite, :entite_id, :details)'
		);
		$requete->execute([
			':utilisateur_id' => $utilisateurId,
			':action' => $action,
			':entite' => $entite,
			':entite_id' => $entiteId,
			':details' => $details,
		]);
	}

	public function compter(): int
	{
		$requete = $this->db->prepare('SELECT COUNT(*) FROM journaux_actions');
		$requete->execute();

		return (int) $requete->fetchColumn();
	}
}
