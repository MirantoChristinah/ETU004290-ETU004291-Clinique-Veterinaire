<?php

declare(strict_types=1);

namespace app\controllers\admin;

use app\controllers\BaseController;
use app\models\JournalModel;

class JournalController extends BaseController
{
	public function index(): void
	{
		$modele = new JournalModel($this->app->db());

		$this->rendre('admin/journal/index', [
			'journaux' => $modele->lister(200),
			'total' => $modele->compter(),
		]);
	}
}
