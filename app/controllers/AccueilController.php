<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\ProduitModel;

class AccueilController extends BaseController
{
	public function index(): void
	{
		// On conserve l'affichage des produits qui existait dans le squelette,
		// désormais branché sur la table « produits » du schéma.
		$produits = (new ProduitModel($this->app->db()))->getAll();

		$this->rendre('accueil', [
			'produits' => $produits,
		]);
	}
}
