<?php

declare(strict_types=1);

namespace app\controllers\admin;

use app\controllers\BaseController;
use app\models\JournalModel;
use app\models\UtilisateurModel;

class JournalController extends BaseController
{
	public function index(): void
	{
		$modele = new JournalModel($this->app->db());

		// Filtres GET
		$filtres = [];
		if ($_SERVER['REQUEST_METHOD'] === 'GET') {
			if (isset($_GET['action']) && is_string($_GET['action'])) {
				$filtres['action'] = $_GET['action'];
			}
			if (isset($_GET['entite']) && is_string($_GET['entite'])) {
				$filtres['entite'] = $_GET['entite'];
			}
			if (isset($_GET['utilisateur_id']) && $_GET['utilisateur_id'] !== '') {
				$filtres['utilisateur_id'] = (int) $_GET['utilisateur_id'];
			}
			if (isset($_GET['debut']) && is_string($_GET['debut'])) {
				$filtres['debut'] = $_GET['debut'];
			}
			if (isset($_GET['fin']) && is_string($_GET['fin'])) {
				$filtres['fin'] = $_GET['fin'];
			}
		}

		$page = filter_var(champ_get('page', '1'), FILTER_VALIDATE_INT);
		if ($page === false || $page < 1) {
			$page = 1;
		}
		$offset = max(0, ($page - 1) * 20);

		$journaux = $modele->lister(20, $offset, $filtres);
		$total = $modele->compter($filtres);
		$pages = max(1, (int) ceil($total / 20));
		if ($page > $pages) {
			$page = $pages;
			$offset = max(0, ($page - 1) * 20);
			$journaux = $modele->lister(20, $offset, $filtres);
		}

		$this->rendre('admin/journal/index', [
			'journaux' => $journaux,
			'total' => $total,
			'page' => $page,
			'pages' => $pages,
			'filtres' => $filtres,
			'actions' => $modele->actionsDistinctes(),
			'entites' => $modele->entitesDistinctes(),
			'utilisateurs' => (new UtilisateurModel($this->app->db()))->listerAvecRole(),
		]);
	}
}