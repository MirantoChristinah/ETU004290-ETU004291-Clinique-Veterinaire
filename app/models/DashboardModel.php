<?php

declare(strict_types=1);

namespace app\models;

use DateTimeImmutable;
use DateTimeZone;
use PDO;

class DashboardModel
{
	public function __construct(private PDO $db)
	{
	}

	/**
	 * Indicateurs pour le tableau de bord VetCare.
	 *
	 * @return array{commandes_jour:int,revenue_mois:int,clients_actifs:int,alertes_stock:int}
	 */
	public function statistiques(): array
	{
		$requete = $this->db->query(
			"SELECT
				(SELECT COUNT(*) FROM commandes
				 WHERE date_suppression IS NULL AND date(date_commande) = date('now')) AS commandes_jour,
				(SELECT COALESCE(SUM(montant_total), 0) FROM commandes
				 WHERE date_suppression IS NULL AND statut = 'payee'
				 AND strftime('%Y-%m', date_commande) = strftime('%Y-%m', 'now')) AS revenue_mois,
				(SELECT COUNT(*) FROM clients WHERE date_suppression IS NULL) AS clients_actifs,
				(SELECT COUNT(*) FROM produits
				 WHERE est_actif = 1 AND date_suppression IS NULL
				 AND type = 'produit' AND quantite_stock <= 5) AS alertes_stock"
		);
		$ligne = $requete ? ($requete->fetch(PDO::FETCH_ASSOC) ?: []) : [];

		return [
			'commandes_jour' => (int) ($ligne['commandes_jour'] ?? 0),
			'revenue_mois' => (int) ($ligne['revenue_mois'] ?? 0),
			'clients_actifs' => (int) ($ligne['clients_actifs'] ?? 0),
			'alertes_stock' => (int) ($ligne['alertes_stock'] ?? 0),
		];
	}

	/**
	 * Activité des 7 derniers jours (commandes par jour).
	 *
	 * @return array<int, array{date:string,label:string,total:int}>
	 */
	public function activiteDesSeptDerniersJours(): array
	{
		$aujourdhui = new DateTimeImmutable('today', new DateTimeZone('UTC'));
		$joursSemaine = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
		$jours = [];

		for ($decalage = 6; $decalage >= 0; $decalage--) {
			$date = $aujourdhui->modify('-' . $decalage . ' days');
			$cle = $date->format('Y-m-d');
			$jours[$cle] = [
				'date' => $cle,
				'label' => $joursSemaine[(int) $date->format('N') - 1],
				'total' => 0,
			];
		}

		$requete = $this->db->query(
			"SELECT date(date_commande) AS jour, COUNT(*) AS total
			 FROM commandes
			 WHERE date_suppression IS NULL
			 AND date(date_commande) BETWEEN date('now', '-6 days') AND date('now')
			 GROUP BY date(date_commande)"
		);

		if ($requete) {
			foreach ($requete->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
				$date = (string) ($ligne['jour'] ?? '');
				if (isset($jours[$date])) {
					$jours[$date]['total'] = (int) ($ligne['total'] ?? 0);
				}
			}
		}

		return array_values($jours);
	}

	/**
	 * Dernières commandes.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public function commandesRecentes(): array
	{
		$requete = $this->db->query(
			"SELECT c.id, cl.prenom || ' ' || cl.nom AS client, a.nom AS animal,
				c.date_commande, c.statut, c.montant_total
			 FROM commandes c
			 INNER JOIN clients cl ON cl.id = c.client_id
			 LEFT JOIN animaux a ON a.id = c.animal_id
			 WHERE c.date_suppression IS NULL
			 ORDER BY c.date_commande DESC, c.id DESC
			 LIMIT 5"
		);

		return $requete ? $requete->fetchAll(PDO::FETCH_ASSOC) : [];
	}

	/**
	 * Répartition des produits par catégorie.
	 *
	 * @return array<int, array{categorie:string,total:int}>
	 */
	public function produitsParCategorie(): array
	{
		$requete = $this->db->query(
			"SELECT COALESCE(c.nom, 'Sans catégorie') AS categorie, COUNT(p.id) AS total
			 FROM produits p
			 LEFT JOIN categories c ON c.id = p.categorie_id
			 WHERE p.est_actif = 1 AND p.date_suppression IS NULL
			 GROUP BY c.id, c.nom
			 ORDER BY total DESC, categorie ASC
			 LIMIT 5"
		);

		return $requete ? $requete->fetchAll(PDO::FETCH_ASSOC) : [];
	}

	/**
	 * Résumé utilisé par le tableau de bord clinic.
	 *
	 * @return array{counts:array<string,mixed>,recent:array<int,array<string,mixed>>,monthly:array<int,array<string,mixed>>}
	 */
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
		);
		$countsRow = $counts ? ($counts->fetch(PDO::FETCH_ASSOC) ?: []) : [];

		$recent = $this->db->query(
			'SELECT o.id, o.date_commande, o.statut, o.montant_total,
				c.prenom AS client_prenom, c.nom AS client_nom
			FROM commandes o JOIN clients c ON c.id = o.client_id
			WHERE o.date_suppression IS NULL ORDER BY o.date_commande DESC LIMIT 8'
		);

		$monthly = $this->db->query(
			"SELECT strftime('%Y-%m', date_commande) AS mois,
				COALESCE(SUM(montant_total), 0) AS total
			FROM commandes WHERE date_suppression IS NULL AND statut = 'payee'
				AND date(date_commande) >= date('now', '-5 months', 'start of month')
			GROUP BY strftime('%Y-%m', date_commande) ORDER BY mois"
		);

		return [
			'counts' => $countsRow,
			'recent' => $recent ? $recent->fetchAll(PDO::FETCH_ASSOC) : [],
			'monthly' => $monthly ? $monthly->fetchAll(PDO::FETCH_ASSOC) : [],
		];
	}
}
