<?php

declare(strict_types=1);

namespace app\models;

use DateTimeImmutable;
use DateTimeZone;
use PDO;

class DashboardModel
{
	/** Périodes proposées sur le tableau de bord. */
	public const PERIODES = [
		'jour' => 'Aujourd’hui',
		'semaine' => '7 derniers jours',
		'mois' => 'Ce mois',
		'annee' => 'Cette année',
		'tout' => 'Toute la période',
	];

	public function __construct(private PDO $db)
	{
	}

	/**
	 * Indicateurs du tableau de bord pour une période donnée.
	 *
	 * @return array<string, mixed>
	 */
	public function statistiques(string $periode = 'jour'): array
	{
		$periode = array_key_exists($periode, self::PERIODES) ? $periode : 'jour';
		$condition = $this->periodeCondition($periode, 'o.date_commande');
		[$debut, $fin] = $this->datesPeriode($periode);

		$requete = $this->db->query(
			"SELECT
				(SELECT COUNT(*) FROM commandes o
				 JOIN clients c ON c.id = o.client_id
				 WHERE o.date_suppression IS NULL AND c.date_suppression IS NULL
				 AND $condition) AS commandes_periode,
				(SELECT COALESCE(SUM(o.montant_total), 0) FROM commandes o
				 JOIN clients c ON c.id = o.client_id
				 WHERE o.date_suppression IS NULL AND c.date_suppression IS NULL
				 AND o.statut IN ('validated', 'delivered')
				 AND $condition) AS revenue_periode,
				(SELECT COUNT(*) FROM commandes o
				 JOIN clients c ON c.id = o.client_id
				 WHERE o.date_suppression IS NULL AND c.date_suppression IS NULL
				 AND o.statut IN ('draft', 'validated')) AS commandes_en_attente,
				(SELECT COUNT(*) FROM clients WHERE date_suppression IS NULL) AS clients_actifs,
				(SELECT COUNT(*) FROM produits
				 WHERE est_actif = 1 AND date_suppression IS NULL
				 AND type = 'produit' AND quantite_stock <= 5) AS alertes_stock,
				(SELECT COUNT(*) FROM commandes o
				 JOIN clients c ON c.id = o.client_id
				 WHERE o.date_suppression IS NULL AND c.date_suppression IS NULL
				 AND o.statut IN ('draft', 'validated')
				 AND date(o.date_commande) <= date('now', '-7 days')) AS commandes_en_retard"
		);
		$ligne = $requete ? ($requete->fetch(PDO::FETCH_ASSOC) ?: []) : [];

		return [
			'periode' => $periode,
			'libelle_periode' => self::PERIODES[$periode],
			'date_debut' => $debut,
			'date_fin' => $fin,
			'commandes_periode' => (int) ($ligne['commandes_periode'] ?? 0),
			'revenue_periode' => (int) ($ligne['revenue_periode'] ?? 0),
			'commandes_en_attente' => (int) ($ligne['commandes_en_attente'] ?? 0),
			'clients_actifs' => (int) ($ligne['clients_actifs'] ?? 0),
			'alertes_stock' => (int) ($ligne['alertes_stock'] ?? 0),
			'commandes_en_retard' => (int) ($ligne['commandes_en_retard'] ?? 0),
		];
	}

	/**
	 * Activité de la période : commandes par jour (ou par mois pour une
	 * période longue). Le graphique suit ainsi la période choisie.
	 *
	 * @return array<int, array{date:string,label:string,total:int}>
	 */
	public function activite(string $periode = 'semaine'): array
	{
		$aujourdhui = new DateTimeImmutable('today', new DateTimeZone('UTC'));
		$joursSemaine = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
		$moisCourts = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'];

		[$debut, $fin] = $this->datesPeriode($periode);
		if ($periode === 'tout') {
			$minimum = $this->db->query(
				'SELECT MIN(date(date_commande)) FROM commandes WHERE date_suppression IS NULL'
			)->fetchColumn();
			$debutDate = $minimum !== false && $minimum !== null
				? new DateTimeImmutable((string) $minimum)
				: $aujourdhui->modify('-11 months');
			$debutDate = $debutDate->modify('first day of this month');
			$limite = $aujourdhui->modify('-23 months')->modify('first day of this month');
			if ($debutDate < $limite) {
				$debutDate = $limite;
			}
			$debut = $debutDate->format('Y-m-d');
			$fin = $aujourdhui->format('Y-m-d');
		}

		$parMois = in_array($periode, ['annee', 'tout'], true);
		$serie = [];

		if ($parMois) {
			$curseur = new DateTimeImmutable($debut . ' 00:00:00');
			$dernier = new DateTimeImmutable($fin . ' 00:00:00');
			for (; $curseur <= $dernier; $curseur = $curseur->modify('+1 month')) {
				$cle = $curseur->format('Y-m');
				$serie[$cle] = [
					'date' => $cle,
					'label' => $moisCourts[(int) $curseur->format('n') - 1] . ($periode === 'tout' ? ' ' . $curseur->format('y') : ''),
					'total' => 0,
				];
			}
		} else {
			$curseur = new DateTimeImmutable($debut . ' 00:00:00');
			$dernier = new DateTimeImmutable($fin . ' 00:00:00');
			for (; $curseur <= $dernier; $curseur = $curseur->modify('+1 day')) {
				$cle = $curseur->format('Y-m-d');
				$serie[$cle] = [
					'date' => $cle,
					'label' => match ($periode) {
						'jour' => 'Auj.',
						'mois' => $curseur->format('j'),
						default => $joursSemaine[(int) $curseur->format('N') - 1],
					},
					'total' => 0,
				];
			}
		}

		$expression = $parMois ? "strftime('%Y-%m', o.date_commande)" : 'date(o.date_commande)';
		$requete = $this->db->prepare(
			"SELECT $expression AS cle, COUNT(*) AS total
			 FROM commandes o
			 JOIN clients c ON c.id = o.client_id
			 WHERE o.date_suppression IS NULL AND c.date_suppression IS NULL
			   AND date(o.date_commande) BETWEEN :debut AND :fin
			 GROUP BY $expression"
		);
		$requete->execute(['debut' => $debut, 'fin' => $fin]);

		foreach ($requete->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
			$cle = (string) ($ligne['cle'] ?? '');
			if (isset($serie[$cle])) {
				$serie[$cle]['total'] = (int) ($ligne['total'] ?? 0);
			}
		}

		return array_values($serie);
	}

	/**
	 * Dernières commandes de la période sélectionnée.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public function commandesRecentes(string $periode = 'tout'): array
	{
		$periode = array_key_exists($periode, self::PERIODES) ? $periode : 'tout';
		[$debut, $fin] = $this->datesPeriode($periode);
		$conditions = ['cl.date_suppression IS NULL', 'o.date_suppression IS NULL'];
		$params = [];

		if ($debut !== '') {
			$conditions[] = 'date(o.date_commande) >= date(:date_debut)';
			$params['date_debut'] = $debut;
		}
		if ($fin !== '') {
			$conditions[] = 'date(o.date_commande) <= date(:date_fin)';
			$params['date_fin'] = $fin;
		}

		$requete = $this->db->prepare(
			"SELECT o.id, cl.prenom || ' ' || cl.nom AS client, a.nom AS animal,
				o.date_commande, o.statut, o.montant_total
			 FROM commandes o
			 INNER JOIN clients cl ON cl.id = o.client_id
			 LEFT JOIN animaux a ON a.id = o.animal_id
			 WHERE " . implode(' AND ', $conditions) . "
			 ORDER BY o.date_commande DESC, o.id DESC
			 LIMIT 5"
		);
		$requete->execute($params);

		return $requete->fetchAll(PDO::FETCH_ASSOC);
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
				(SELECT COUNT(*) FROM commandes WHERE date_suppression IS NULL AND statut IN ('draft', 'validated')) AS en_attente,
				(SELECT COALESCE(SUM(montant_total), 0) FROM commandes
					WHERE date_suppression IS NULL AND statut IN ('validated', 'delivered')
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
			FROM commandes WHERE date_suppression IS NULL AND statut IN ('validated', 'delivered')
				AND date(date_commande) >= date('now', '-5 months', 'start of month')
			GROUP BY strftime('%Y-%m', date_commande) ORDER BY mois"
		);

		return [
			'counts' => $countsRow,
			'recent' => $recent ? $recent->fetchAll(PDO::FETCH_ASSOC) : [],
			'monthly' => $monthly ? $monthly->fetchAll(PDO::FETCH_ASSOC) : [],
		];
	}

	/**
	 * Condition SQL d'une période.
	 */
	private function periodeCondition(string $periode, string $colonne): string
	{
		return match ($periode) {
			'jour' => "date($colonne) = date('now')",
			'semaine' => "date($colonne) BETWEEN date('now', '-6 days') AND date('now')",
			'mois' => "strftime('%Y-%m', $colonne) = strftime('%Y-%m', 'now')",
			'annee' => "strftime('%Y', $colonne) = strftime('%Y', 'now')",
			default => '1 = 1',
		};
	}

	/**
	 * Bornes de dates d'une période.
	 *
	 * @return array{0:string,1:string}
	 */
	private function datesPeriode(string $periode): array
	{
		$aujourdhui = new DateTimeImmutable('today', new DateTimeZone('UTC'));

		return match ($periode) {
			'jour' => [$aujourdhui->format('Y-m-d'), $aujourdhui->format('Y-m-d')],
			'semaine' => [$aujourdhui->modify('-6 days')->format('Y-m-d'), $aujourdhui->format('Y-m-d')],
			'mois' => [$aujourdhui->modify('first day of this month')->format('Y-m-d'), $aujourdhui->format('Y-m-d')],
			'annee' => [$aujourdhui->format('Y') . '-01-01', $aujourdhui->format('Y-m-d')],
			default => ['', ''],
		};
	}
}
