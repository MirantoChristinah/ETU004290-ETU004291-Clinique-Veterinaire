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
			        u.est_actif, u.date_verification_email, u.date_creation, u.date_modification, r.nom AS role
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
			        u.est_actif, u.date_verification_email, u.date_creation, u.date_modification, r.nom AS role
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
			        u.date_creation, u.date_modification, r.nom AS role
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
		int $estActif = 1,
		bool $emailVerifie = true
	): int {
		$verification = $emailVerifie ? "datetime('now')" : 'NULL';
		$requete = $this->db->prepare(
			'INSERT INTO utilisateurs
			 (nom_complet, email, mot_de_passe_hache, role_id, est_actif, date_verification_email, date_creation, date_modification)
			 VALUES
			 (:nom_complet, :email, :mot_de_passe, :role_id, :est_actif, ' . $verification . ', datetime(\'now\'), datetime(\'now\'))'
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
	public function mettreAJourNom(int $id, string $nomComplet): void
	{
		$requete = $this->db->prepare(
			'UPDATE utilisateurs
			 SET nom_complet = :nom_complet,
			     date_modification = datetime(\'now\')
			 WHERE id = :id'
		);
		$requete->execute([
			':nom_complet' => $nomComplet,
			':id' => $id,
		]);
	}

	/**
	 * Marque l'adresse comme vérifiée et applique éventuellement la nouvelle adresse.
	 * L'ancienne adresse n'est remplacée qu'à cette étape.
	 */
	public function marquerEmailVerifie(int $id, string $email): void
	{
		$requete = $this->db->prepare(
			'UPDATE utilisateurs
			 SET email = :email,
			     date_verification_email = datetime(\'now\'),
			     date_modification = datetime(\'now\')
			 WHERE id = :id'
		);
		$requete->execute([':email' => $email, ':id' => $id]);
	}

	/**
	 * Dernière adresse en attente de vérification, ou null.
	 */
	public function emailEnAttente(int $id): ?string
	{
		$requete = $this->db->prepare(
			'SELECT email_cible
			 FROM jetons_verification_email
			 WHERE utilisateur_id = :id
			   AND date_utilisation IS NULL
			   AND date_expiration > datetime(\'now\')
			 ORDER BY id DESC
			 LIMIT 1'
		);
		$requete->execute([':id' => $id]);
		$valeur = $requete->fetchColumn();

		return $valeur === false ? null : (string) $valeur;
	}

	/**
	 * Crée un jeton de vérification d'adresse (inscription ou changement).
	 * Retourne null si trop de demandes ont été faites récemment.
	 */
	public function genererTokenVerificationEmail(int $utilisateurId, string $emailCible): ?string
	{
		$recent = $this->db->prepare(
			'SELECT COUNT(*) FROM jetons_verification_email
			 WHERE utilisateur_id = :id AND date_creation >= datetime(\'now\', \'-15 minutes\')'
		);
		$recent->execute([':id' => $utilisateurId]);
		if ((int) $recent->fetchColumn() >= 3) {
			return null;
		}

		$this->db->prepare(
			'UPDATE jetons_verification_email SET date_utilisation = datetime(\'now\')
			 WHERE utilisateur_id = :id AND date_utilisation IS NULL'
		)->execute([':id' => $utilisateurId]);

		$jeton = random_bytes(32);
		$requete = $this->db->prepare(
			'INSERT INTO jetons_verification_email
			 (utilisateur_id, jeton_hache, email_cible, date_expiration)
			 VALUES (:utilisateur_id, :jeton_hache, :email_cible, datetime(\'now\', \'+24 hours\'))'
		);
		$requete->execute([
			':utilisateur_id' => $utilisateurId,
			':jeton_hache' => hash('sha256', $jeton),
			':email_cible' => $emailCible,
		]);

		return bin2hex($jeton);
	}

	/**
	 * @return array{jeton_id: int, utilisateur_id: int, email_cible: string, email_actuel: string}|null
	 */
	public function verifierTokenVerificationEmail(string $jetonHash): ?array
	{
		$requete = $this->db->prepare(
			'SELECT j.id AS jeton_id, j.utilisateur_id, j.email_cible,
			        j.date_expiration, j.date_utilisation, u.email AS email_actuel
			 FROM jetons_verification_email j
			 INNER JOIN utilisateurs u ON u.id = j.utilisateur_id
			 WHERE j.jeton_hache = :jeton_hache'
		);
		$requete->execute([':jeton_hache' => $jetonHash]);
		$ligne = $requete->fetch();

		if ($ligne === false
			|| $ligne['date_utilisation'] !== null
			|| strtotime((string) $ligne['date_expiration']) < time()) {
			return null;
		}

		return [
			'jeton_id' => (int) $ligne['jeton_id'],
			'utilisateur_id' => (int) $ligne['utilisateur_id'],
			'email_cible' => (string) $ligne['email_cible'],
			'email_actuel' => (string) $ligne['email_actuel'],
		];
	}

	public function marquerTokenVerificationUtilise(int $jetonId): void
	{
		$this->db->prepare(
			'UPDATE jetons_verification_email SET date_utilisation = datetime(\'now\') WHERE id = :id'
		)->execute([':id' => $jetonId]);
	}

	/**
	 * Génère un jeton de réinitialisation de mot de passe pour l'e-mail donné.
	 * Le jeton (hash SHA-256) est stocké dans la table jetons_reinitialisation
     * avec une expiration d'1 heure. La fonction renvoie le jeton en clair
     * pour pouvoir l'inclure dans l'e-mail envoyé à l'utilisateur.
	 *
	 * @return string|null le jeton en clair, ou null si la limite est atteinte
	 */
	public function genererTokenReinitialisation(string $email): ?string
	{
		// Limite : 3 demandes par adresse et par tranche de 15 minutes.
		$recent = $this->db->prepare(
			'SELECT COUNT(*) FROM jetons_reinitialisation j
			 INNER JOIN utilisateurs u ON u.id = j.utilisateur_id
			 WHERE u.email = :email AND j.date_creation >= datetime(\'now\', \'-15 minutes\')'
		);
		$recent->execute([':email' => $email]);
		if ((int) $recent->fetchColumn() >= 3) {
			return null;
		}

		// Un seul lien actif à la fois : les anciens jetons non utilisés sont invalidés.
		$this->db->prepare(
			'UPDATE jetons_reinitialisation SET date_utilisation = datetime(\'now\')
			 WHERE date_utilisation IS NULL
			   AND utilisateur_id = (SELECT id FROM utilisateurs WHERE email = :email)'
		)->execute([':email' => $email]);

		$jeton = random_bytes(32);
		$jetonHash = hash('sha256', $jeton);
		$expiration = date('Y-m-d H:i:s', strtotime('+1 hour'));

		$requete = $this->db->prepare(
			'INSERT INTO jetons_reinitialisation (utilisateur_id, jeton_hache, date_expiration)
			 SELECT u.id, :jeton_hache, :date_expiration
			 FROM utilisateurs u
			 WHERE u.email = :email AND u.est_actif = 1'
		);
		$requete->execute([
			':jeton_hache' => $jetonHash,
			':date_expiration' => $expiration,
			':email' => $email,
		]);

		return $requete->rowCount() === 1 ? bin2hex($jeton) : null;
	}

	/**
	 * Vérifie la validité d'un jeton de réinitialisation.
	 *
	 * @return array{utilisateur_id: int, email: string, jeton_id: int}|null
     *      Retourne null si le jeton est invalide, expiré ou déjà utilisé.
	 */
	public function verifierTokenReinitialisation(string $tokenHash, ?int $utilisateurId = null): ?array
	{
		$requete = $this->db->prepare(
			'SELECT j.id AS jeton_id, j.utilisateur_id, u.email, j.date_expiration, j.date_utilisation
			 FROM jetons_reinitialisation j
			 INNER JOIN utilisateurs u ON u.id = j.utilisateur_id
			 WHERE j.jeton_hache = :jeton_hache'
		);
		$requete->execute([':jeton_hache' => $tokenHash]);

		$ligne = $requete->fetch();

		if ($ligne === false) {
			return null;
		}

		// Le jeton doit être unique (non utilisé) et non expiré.
		if ($ligne['date_utilisation'] !== null || strtotime($ligne['date_expiration']) < time()) {
			return null;
		}

		// Si un utilisateur_id précis a été fourni, vérifier la correspondance.
		if ($utilisateurId !== null && (int) $ligne['utilisateur_id'] !== $utilisateurId) {
			return null;
		}

		return [
			'utilisateur_id' => (int) $ligne['utilisateur_id'],
			'email' => (string) $ligne['email'],
			'jeton_id' => (int) $ligne['jeton_id'],
		];
	}

	/**
	 * marque un jeton comme utilisé (on enregistre la date d'utilisation).
	 */
	public function marquerTokenUtilise(int $jetonId): void
	{
		$requete = $this->db->prepare(
			'UPDATE jetons_reinitialisation SET date_utilisation = datetime(\'now\') WHERE id = :id'
		);
		$requete->execute([':id' => $jetonId]);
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

	/**
	 * Supprime définitivement un compte.
	 *
	 * La suppression peut échouer si le compte est référencé par des données
	 * métier protégées (commandes) : l'appelant doit gérer l'exception.
	 */
	public function supprimer(int $id): void
	{
		$requete = $this->db->prepare('DELETE FROM utilisateurs WHERE id = :id');
		$requete->execute([':id' => $id]);
	}
}
