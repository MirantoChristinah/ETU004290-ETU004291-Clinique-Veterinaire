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
	 * @param array{action?: string, entite?: string, debut?: string, fin?: string} $filtres
	 * @return array<int, array<string, mixed>>
	 */
	public function lister(int $limite = 20, int $offset = 0, array $filtres = []): array
	{
		$conditions = ['j.date_creation IS NOT NULL'];
		$parametres = [];

		if (isset($filtres['action']) && is_string($filtres['action'])) {
			$conditions[] = 'j.action = :action';
			$parametres[':action'] = $filtres['action'];
		}

		if (isset($filtres['entite']) && is_string($filtres['entite'])) {
			$conditions[] = 'j.entite = :entite';
			$parametres[':entite'] = $filtres['entite'];
		}

		if (isset($filtres['debut']) && is_string($filtres['debut'])) {
			$conditions[] = 'j.date_creation >= :debut';
			$parametres[':debut'] = $filtres['debut'];
		}

		if (isset($filtres['fin']) && is_string($filtres['fin'])) {
			$conditions[] = 'j.date_creation <= :fin';
			$parametres[':fin'] = $filtres['fin'];
		}

	$sqlConditions = implode(' AND ', $conditions);

	$requete = $this->db->prepare(
		'SELECT j.id, j.utilisateur_id, j.action, j.entite, j.entite_id,
		        j.details, j.date_creation, u.nom_complet AS utilisateur_nom
		 FROM journaux_actions j
		 LEFT JOIN utilisateurs u ON u.id = j.utilisateur_id
		 WHERE ' . $sqlConditions . '
		 ORDER BY j.date_creation DESC, j.id DESC
		 LIMIT :limite OFFSET :offset'
	);
	$requete->bindValue(':limite', $limite, PDO::PARAM_INT);
	$requete->bindValue(':offset', $offset, PDO::PARAM_INT);

	foreach ($parametres as $nom => $valeur) {
		$requete->bindValue($nom, $valeur, PDO::PARAM_STR);
	}

	$requete->execute();

	return $requete->fetchAll();
}

	public function compter(array $filtres = []): int
	{
		$conditions = ['1'];

		if (isset($filtres['action']) && is_string($filtres['action'])) {
			$conditions[] = 'action = :action';
		}

		if (isset($filtres['entite']) && is_string($filtres['entite'])) {
			$conditions[] = 'entite = :entite';
		}

		if (isset($filtres['debut']) && is_string($filtres['debut'])) {
			$conditions[] = 'date_creation >= :debut';
		}

		if (isset($filtres['fin']) && is_string($filtres['fin'])) {
			$conditions[] = 'date_creation <= :fin';
		}

	$sql = 'SELECT COUNT(*) FROM journaux_actions WHERE ' . implode(' AND ', $conditions);

	$requete = $this->db->prepare($sql);

	foreach ($filtres as $nom => $valeur) {
		if (is_string($valeur)) {
			$requete->bindValue(':' . $nom, $valeur, PDO::PARAM_STR);
		}
	}

	$requete->execute();

	return (int) $requete->fetchColumn();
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
}
