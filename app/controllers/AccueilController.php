<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\ProduitModel;
use app\models\DashboardModel;

class AccueilController extends BaseController
{
	public function index(): void
	{
		$utilisateur = utilisateur_connecte();

		if ($utilisateur !== null) {
			$role = (string) ($utilisateur['role'] ?? '');
			$this->app->redirect(
				in_array($role, ['gestionnaire', 'administrateur'], true) ? '/dashboard' : '/clients'
			);
			return;
		}

		// On conserve l'affichage des produits qui existait dans le squelette,
		// désormais branché sur la table « produits » du schéma.
		$produits = (new ProduitModel($this->app->db()))->getAll();

		$this->rendre('accueil', [
			'produits' => $produits,
		]);
	}

	public function dashboard(): void
	{
		$periode = (string) ($_GET['periode'] ?? 'jour');
		if (!array_key_exists($periode, DashboardModel::PERIODES)) {
			$periode = 'jour';
		}

		$tableau = new DashboardModel($this->app->db());

		$this->rendre('dashboard/dashboard', [
			'periode' => $periode,
			'periodes' => DashboardModel::PERIODES,
			'statistiques' => $tableau->statistiques($periode),
			'activite' => $tableau->activiteDesSeptDerniersJours(),
			'commandesRecentes' => $tableau->commandesRecentes($periode),
			'produitsParCategorie' => $tableau->produitsParCategorie(),
		]);
	}
}
