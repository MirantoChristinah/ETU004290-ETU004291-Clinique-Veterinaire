<?php

namespace app\models;

use PDO;

class PreferenceModel
{
	private PDO $db;

	public function __construct(PDO $db)
	{
		$this->db = $db;
		$this->ensureTable();
	}

	public function getForUser(int $userId): array
	{
		$stmt = $this->db->prepare(
			'SELECT langue, notifications_activees FROM preferences_utilisateur WHERE utilisateur_id = :id'
		);
		$stmt->execute(['id' => $userId]);
		$row = $stmt->fetch(PDO::FETCH_ASSOC);
		if (!$row) {
			return ['langue' => 'fr', 'notifications_activees' => 1];
		}
		return [
			'langue' => in_array($row['langue'], ['fr', 'en'], true) ? $row['langue'] : 'fr',
			'notifications_activees' => (int) $row['notifications_activees'] === 1 ? 1 : 0,
		];
	}

	public function saveForUser(int $userId, string $langue, bool $notifications): void
	{
		$langue = in_array($langue, ['fr', 'en'], true) ? $langue : 'fr';
		$stmt = $this->db->prepare(
			"INSERT INTO preferences_utilisateur (utilisateur_id, langue, notifications_activees, date_creation, date_modification)
			 VALUES (:id, :langue, :notif, datetime('now'), datetime('now'))
			 ON CONFLICT(utilisateur_id) DO UPDATE SET
				langue = excluded.langue,
				notifications_activees = excluded.notifications_activees,
				date_modification = datetime('now')"
		);
		$stmt->execute([
			'id' => $userId,
			'langue' => $langue,
			'notif' => $notifications ? 1 : 0,
		]);
	}

	private function ensureTable(): void
	{
		$this->db->exec(
			"CREATE TABLE IF NOT EXISTS preferences_utilisateur (
				utilisateur_id INTEGER PRIMARY KEY,
				langue TEXT NOT NULL DEFAULT 'fr' CHECK (langue IN ('fr', 'en')),
				notifications_activees INTEGER NOT NULL DEFAULT 1 CHECK (notifications_activees IN (0, 1)),
				date_creation DATETIME NOT NULL DEFAULT (datetime('now')),
				date_modification DATETIME NOT NULL DEFAULT (datetime('now')),
				FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
			)"
		);
	}
}
