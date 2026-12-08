<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class UtilisateurModel
{
	private PDO $db;

	public function __construct(PDO $db)
	{
		$this->db = $db;
	}

	/**
	 * @return array<string, mixed>|null
	 */
	public function trouverParEmail(string $email): ?array
	{
		$requete = $this->db->prepare(
			'SELECT u.id, u.nom_complet, u.email, u.mot_de_passe_hache, u.role_id,
			        u.est_actif, u.date_creation, u.date_modification, r.nom AS role_nom
			 FROM utilisateurs u
			 INNER JOIN roles r ON r.id = u.role_id
			 WHERE u.email = :email
			 LIMIT 1'
		);
		$requete->execute([':email' => $email]);

		$ligne = $requete->fetch();

		return $ligne === false ? null : $ligne;
	}

	/**
	 * @return array<string, mixed>|null
	 */
	public function trouverParId(int $id): ?array
	{
		$requete = $this->db->prepare(
			'SELECT u.id, u.nom_complet, u.email, u.mot_de_passe_hache, u.role_id,
			        u.est_actif, u.date_creation, u.date_modification, r.nom AS role_nom
			 FROM utilisateurs u
			 INNER JOIN roles r ON r.id = u.role_id
			 WHERE u.id = :id
			 LIMIT 1'
		);
		$requete->execute([':id' => $id]);

		$ligne = $requete->fetch();

		return $ligne === false ? null : $ligne;
	}

	/**
	 * @return array<int, array<string, mixed>>
	 */
	public function listerAvecRole(): array
	{
		$requete = $this->db->prepare(
			'SELECT u.id, u.nom_complet, u.email, u.role_id, u.est_actif,
			        u.date_creation, u.date_modification, r.nom AS role_nom
			 FROM utilisateurs u
			 INNER JOIN roles r ON r.id = u.role_id
			 ORDER BY u.est_actif DESC, u.nom_complet COLLATE NOCASE ASC'
		);
		$requete->execute();

		return $requete->fetchAll();
	}

	public function emailExiste(string $email, ?int $exclureId = null): bool
	{
		$sql = 'SELECT COUNT(*) FROM utilisateurs WHERE email = :email';
		$parametres = [':email' => $email];

		if ($exclureId !== null) {
			$sql .= ' AND id <> :id';
			$parametres[':id'] = $exclureId;
		}

		$requete = $this->db->prepare($sql);
		$requete->execute($parametres);

		return (int) $requete->fetchColumn() > 0;
	}

	public function creer(
		string $nomComplet,
		string $email,
		string $motDePasseHache,
		int $roleId,
		int $estActif = 1
	): int {
		$requete = $this->db->prepare(
			'INSERT INTO utilisateurs
			 (nom_complet, email, mot_de_passe_hache, role_id, est_actif, date_creation, date_modification)
			 VALUES
			 (:nom_complet, :email, :mot_de_passe, :role_id, :est_actif, datetime(\'now\'), datetime(\'now\'))'
		);
		$requete->execute([
			':nom_complet' => $nomComplet,
			':email' => $email,
			':mot_de_passe' => $motDePasseHache,
			':role_id' => $roleId,
			':est_actif' => $estActif,
		]);

		return (int) $this->db->lastInsertId();
	}

	public function mettreAJour(
		int $id,
		string $nomComplet,
		string $email,
		int $roleId,
		int $estActif
	): void {
		$requete = $this->db->prepare(
			'UPDATE utilisateurs
			 SET nom_complet = :nom_complet,
			     email = :email,
			     role_id = :role_id,
			     est_actif = :est_actif,
			     date_modification = datetime(\'now\')
			 WHERE id = :id'
		);
		$requete->execute([
			':nom_complet' => $nomComplet,
			':email' => $email,
			':role_id' => $roleId,
			':est_actif' => $estActif,
			':id' => $id,
		]);
	}

	/**
	 * Met à jour un compte existant et le promeut administrateur actif.
	 * Utilisé uniquement par le script CLI de création du premier administrateur.
	 */
	public function promouvoirAdministrateur(
		int $id,
		string $nomComplet,
		string $motDePasseHache,
		int $roleId
	): void {
		$requete = $this->db->prepare(
			'UPDATE utilisateurs
			 SET nom_complet = :nom_complet,
			     mot_de_passe_hache = :mot_de_passe,
			     role_id = :role_id,
			     est_actif = 1,
			     date_modification = datetime(\'now\')
			 WHERE id = :id'
		);
		$requete->execute([
			':nom_complet' => $nomComplet,
			':mot_de_passe' => $motDePasseHache,
			':role_id' => $roleId,
			':id' => $id,
		]);
	}

	/**
	 * Met à jour les informations personnelles depuis la page profil.
	 */
	public function mettreAJourProfil(int $id, string $nomComplet, string $email): void
	{
		$requete = $this->db->prepare(
			'UPDATE utilisateurs
			 SET nom_complet = :nom_complet,
			     email = :email,
			     date_modification = datetime(\'now\')
			 WHERE id = :id'
		);
		$requete->execute([
			':nom_complet' => $nomComplet,
			':email' => $email,
			':id' => $id,
		]);
	}

	public function mettreAJourMotDePasse(int $id, string $motDePasseHache): void
	{
		$requete = $this->db->prepare(
			'UPDATE utilisateurs
			 SET mot_de_passe_hache = :mot_de_passe,
			     date_modification = datetime(\'now\')
			 WHERE id = :id'
		);
		$requete->execute([
			':mot_de_passe' => $motDePasseHache,
			':id' => $id,
		]);
	}

	/**
	 * Compte les administrateurs actifs, en excluant éventuellement un compte.
	 */
	public function compterAdministrateursActifs(?int $exclureId = null): int
	{
		$sql = 'SELECT COUNT(*)
		        FROM utilisateurs u
		        INNER JOIN roles r ON r.id = u.role_id
		        WHERE r.nom = :role AND u.est_actif = 1';
		$parametres = [':role' => 'administrateur'];

		if ($exclureId !== null) {
			$sql .= ' AND u.id <> :id';
			$parametres[':id'] = $exclureId;
		}

		$requete = $this->db->prepare($sql);
		$requete->execute($parametres);

		return (int) $requete->fetchColumn();
	}

	public function compterParRole(int $roleId): int
	{
		$requete = $this->db->prepare(
			'SELECT COUNT(*) FROM utilisateurs WHERE role_id = :role_id'
		);
		$requete->execute([':role_id' => $roleId]);

		return (int) $requete->fetchColumn();
	}
}
