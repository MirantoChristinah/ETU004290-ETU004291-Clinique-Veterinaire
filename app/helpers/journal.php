<?php

declare(strict_types=1);

/**
 * Écrit une ligne dans le journal des actions.
 *
 * Cette fonction ne doit jamais faire échouer l'action principale :
 * les erreurs d'écriture sont seulement journalisées côté serveur.
 */
function journaliser(
	string $action,
	string $entite,
	?int $entiteId = null,
	?string $details = null
): void {
	try {
		$utilisateur = utilisateur_connecte();
		$modele = new \app\models\JournalModel(Flight::db());
		$modele->enregistrer(
			isset($utilisateur['id']) ? (int) $utilisateur['id'] : null,
			$action,
			$entite,
			$entiteId,
			$details
		);
	} catch (Throwable $exception) {
		error_log('Journalisation impossible : ' . $exception->getMessage());
	}
}
