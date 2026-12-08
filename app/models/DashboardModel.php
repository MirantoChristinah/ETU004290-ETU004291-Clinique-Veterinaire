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
		$ligne = $requete->fetch(PDO::FETCH_ASSOC) ?: [];

		return [
			'commandes_jour' => (int) ($ligne['commandes_jour'] ?? 0),
			'revenue_mois' => (int) ($ligne['revenue_mois'] ?? 0),
			'clients_actifs' => (int) ($ligne['clients_actifs'] ?? 0),
			'alertes_stock' => (int) ($ligne['alertes_stock'] ?? 0),
		];
	}

	/**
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

		foreach ($requete->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
			$date = (string) $ligne['jour'];
			if (isset($jours[$date])) {
				$jours[$date]['total'] = (int) $ligne['total'];
			}
		}

		return array_values($jours);
	}

	/**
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

		return $requete->fetchAll(PDO::FETCH_ASSOC);
	}

	/**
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

		return $requete->fetchAll(PDO::FETCH_ASSOC);
	}
}