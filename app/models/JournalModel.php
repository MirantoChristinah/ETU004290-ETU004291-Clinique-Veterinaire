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
	 * @param array{action?: string, entite?: string, utilisateur_id?: int|string, debut?: string, fin?: string} $filtres
	 * @return array<int, array<string, mixed>>
	 */
	public function lister(int $limite = 20, int $offset = 0, array $filtres = []): array
	{
		[$conditions, $parametres] = $this->conditions($filtres, 'j.');

		$requete = $this->db->prepare(
			'SELECT j.id, j.utilisateur_id, j.action, j.entite, j.entite_id,
			        j.details, j.date_creation, u.nom_complet AS utilisateur_nom
			 FROM journaux_actions j
			 LEFT JOIN utilisateurs u ON u.id = j.utilisateur_id
			 WHERE ' . implode(' AND ', $conditions) . '
			 ORDER BY j.date_creation DESC, j.id DESC
			 LIMIT :limite OFFSET :offset'
		);
		$requete->bindValue(':limite', $limite, PDO::PARAM_INT);
		$requete->bindValue(':offset', $offset, PDO::PARAM_INT);
		$this->lierParametres($requete, $parametres);
		$requete->execute();

		return $requete->fetchAll();
	}

	public function compter(array $filtres = []): int
	{
		[$conditions, $parametres] = $this->conditions($filtres);

		$requete = $this->db->prepare(
			'SELECT COUNT(*) FROM journaux_actions WHERE ' . implode(' AND ', $conditions)
		);
		$this->lierParametres($requete, $parametres);
		$requete->execute();

		return (int) $requete->fetchColumn();
	}

	/**
	 * @return array<int, string>
	 */
	public function actionsDistinctes(): array
	{
		return $this->db->query('SELECT DISTINCT action FROM journaux_actions ORDER BY action')
			->fetchAll(PDO::FETCH_COLUMN);
	}

	/**
	 * @return array<int, string>
	 */
	public function entitesDistinctes(): array
	{
		return $this->db->query('SELECT DISTINCT entite FROM journaux_actions ORDER BY entite')
			->fetchAll(PDO::FETCH_COLUMN);
	}

	/**
	 * @return array{0: array<int, string>, 1: array<string, mixed>}
	 */
	private function conditions(array $filtres, string $prefixe = ''): array
	{
		$conditions = ['1'];
		$parametres = [];

		if (isset($filtres['action']) && is_string($filtres['action']) && $filtres['action'] !== '') {
			$conditions[] = $prefixe . 'action = :action';
			$parametres[':action'] = $filtres['action'];
		}
		if (isset($filtres['entite']) && is_string($filtres['entite']) && $filtres['entite'] !== '') {
			$conditions[] = $prefixe . 'entite = :entite';
			$parametres[':entite'] = $filtres['entite'];
		}
		if (isset($filtres['utilisateur_id']) && $filtres['utilisateur_id'] !== '') {
			$conditions[] = $prefixe . 'utilisateur_id = :utilisateur_id';
			$parametres[':utilisateur_id'] = (int) $filtres['utilisateur_id'];
		}
		if (isset($filtres['debut']) && is_string($filtres['debut']) && $filtres['debut'] !== '') {
			$conditions[] = $prefixe . 'date_creation >= :debut';
			$parametres[':debut'] = $filtres['debut'] . ' 00:00:00';
		}
		if (isset($filtres['fin']) && is_string($filtres['fin']) && $filtres['fin'] !== '') {
			$conditions[] = $prefixe . 'date_creation <= :fin';
			$parametres[':fin'] = $filtres['fin'] . ' 23:59:59';
		}

		return [$conditions, $parametres];
	}

	private function lierParametres(\PDOStatement $requete, array $parametres): void
	{
		foreach ($parametres as $nom => $valeur) {
			$requete->bindValue($nom, $valeur, is_int($valeur) ? PDO::PARAM_INT : PDO::PARAM_STR);
		}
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
