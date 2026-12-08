<?php

namespace app\models;

use PDO;

class DashboardModel
{
	private PDO $db;

	public function __construct(PDO $db)
	{
		$this->db = $db;
	}

	public function summary(): array
	{
		$counts = $this->db->query(
			"SELECT
				(SELECT COUNT(*) FROM clients WHERE date_suppression IS NULL) AS clients,
				(SELECT COUNT(*) FROM animaux WHERE date_suppression IS NULL) AS animaux,
				(SELECT COUNT(*) FROM commandes WHERE date_suppression IS NULL) AS commandes,
				(SELECT COUNT(*) FROM commandes WHERE date_suppression IS NULL AND statut = 'en_attente') AS en_attente,
				(SELECT COALESCE(SUM(montant_total), 0) FROM commandes
					WHERE date_suppression IS NULL AND statut = 'payee'
					AND date(date_commande) >= date('now', 'start of month')) AS revenus_mois"
		)->fetch(PDO::FETCH_ASSOC);

		$recent = $this->db->query(
			'SELECT o.id, o.date_commande, o.statut, o.montant_total,
				c.prenom AS client_prenom, c.nom AS client_nom
			FROM commandes o JOIN clients c ON c.id = o.client_id
			WHERE o.date_suppression IS NULL ORDER BY o.date_commande DESC LIMIT 8'
		)->fetchAll(PDO::FETCH_ASSOC);
		$monthly = $this->db->query(
			"SELECT strftime('%Y-%m', date_commande) AS mois,
				COALESCE(SUM(montant_total), 0) AS total
			FROM commandes WHERE date_suppression IS NULL AND statut = 'payee'
				AND date(date_commande) >= date('now', '-5 months', 'start of month')
			GROUP BY strftime('%Y-%m', date_commande) ORDER BY mois"
		)->fetchAll(PDO::FETCH_ASSOC);

		return ['counts' => $counts, 'recent' => $recent, 'monthly' => $monthly];
	}
}
