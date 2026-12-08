<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class RoleModel
{
	/** Rôles indispensables au fonctionnement de l'application. */
	private const ROLES_SYSTEME = ['utilisateur', 'gestionnaire', 'administrateur'];

	private PDO $db;

	public function __construct(PDO $db)
	{
		$this->db = $db;
	}

	/**
	 * @return array<int, array<string, mixed>>
	 */
	public function tous(): array
	{
		$requete = $this->db->prepare(
			'SELECT id, nom, descri, date_creation
			 FROM roles
			 ORDER BY nom COLLATE NOCASE ASC'
		);
		$requete->execute();

		return $requete->fetchAll();
	}

	/**
	 * @return array<int, array<string, mixed>>
	 */
	public function tousAvecNombreUtilisateurs(): array
	{
		$requete = $this->db->prepare(
			'SELECT r.id, r.nom, r.descri, r.date_creation, COUNT(u.id) AS nb_utilisateurs
			 FROM roles r
			 LEFT JOIN utilisateurs u ON u.role_id = r.id
			 GROUP BY r.id, r.nom, r.descri, r.date_creation
			 ORDER BY r.nom COLLATE NOCASE ASC'
		);
		$requete->execute();

		return $requete->fetchAll();
	}

	/**
	 * @return array<string, mixed>|null
	 */
	public function trouverParId(int $id): ?array
	{
		$requete = $this->db->prepare(
			'SELECT id, nom, descri, date_creation FROM roles WHERE id = :id LIMIT 1'
		);
		$requete->execute([':id' => $id]);

		$ligne = $requete->fetch();

		return $ligne === false ? null : $ligne;
	}

	/**
	 * @return array<string, mixed>|null
	 */
	public function trouverParNom(string $nom): ?array
	{
		$requete = $this->db->prepare(
			'SELECT id, nom, descri, date_creation FROM roles WHERE nom = :nom LIMIT 1'
		);
		$requete->execute([':nom' => $nom]);

		$ligne = $requete->fetch();

		return $ligne === false ? null : $ligne;
	}

	public function nomExiste(string $nom, ?int $exclureId = null): bool
	{
		$sql = 'SELECT COUNT(*) FROM roles WHERE nom = :nom';
		$parametres = [':nom' => $nom];

		if ($exclureId !== null) {
			$sql .= ' AND id <> :id';
			$parametres[':id'] = $exclureId;
		}

		$requete = $this->db->prepare($sql);
		$requete->execute($parametres);

		return (int) $requete->fetchColumn() > 0;
	}

	public function creer(string $nom, ?string $description): int
	{
		$requete = $this->db->prepare(
			'INSERT INTO roles (nom, descri, date_creation)
			 VALUES (:nom, :descri, datetime(\'now\'))'
		);
		$requete->execute([
			':nom' => $nom,
			':descri' => $description,
		]);

		return (int) $this->db->lastInsertId();
	}

	public function mettreAJour(int $id, string $nom, ?string $description): void
	{
		$requete = $this->db->prepare(
			'UPDATE roles SET nom = :nom, descri = :descri WHERE id = :id'
		);
		$requete->execute([
			':nom' => $nom,
			':descri' => $description,
			':id' => $id,
		]);
	}

	public function supprimer(int $id): void
	{
		$requete = $this->db->prepare('DELETE FROM roles WHERE id = :id');
		$requete->execute([':id' => $id]);
	}

	public function nombreUtilisateurs(int $id): int
	{
		$requete = $this->db->prepare(
			'SELECT COUNT(*) FROM utilisateurs WHERE role_id = :id'
		);
		$requete->execute([':id' => $id]);

		return (int) $requete->fetchColumn();
	}

	public function estSysteme(string $nom): bool
	{
		return in_array($nom, self::ROLES_SYSTEME, true);
	}
}
