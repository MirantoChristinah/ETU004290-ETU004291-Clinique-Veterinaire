<?php

declare(strict_types=1);

namespace app\controllers;

use flight\Engine;

abstract class BaseController
{
	protected Engine $app;

	public function __construct(Engine $app)
	{
		$this->app = $app;
	}

	/**
	 * @param array<string, mixed> $donnees
	 */
	protected function rendre(string $vue, array $donnees = []): void
	{
		$this->app->render($vue, $donnees);
	}

	/**
	 * Affiche la page 404 et arrête le traitement.
	 */
	protected function introuvable(): void
	{
		http_response_code(404);
		$this->app->response()->status(404);
		$this->app->render('errors/404');
		exit;
	}
}
