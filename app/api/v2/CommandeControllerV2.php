<?php

use app\models\CommandeModel;

class CommandeControllerV2
{
    /**
     * Liste paginée et filtrable.
     * GET /api/v2/commandes?page=1&limite=10&statut=...
     */
    public static function lister(): void
    {
        $query = Flight::request()->query;

        $statut = isset($query['statut']) ? trim((string) $query['statut']) : null;
        if ($statut === '') {
            $statut = null;
        }

        $page = max(1, (int) ($query['page'] ?? 1));
        $limite = (int) ($query['limite'] ?? 10);
        if ($limite < 1) {
            $limite = 10;
        }
        if ($limite > 100) {
            $limite = 100;
        }
        $decalage = ($page - 1) * $limite;

        $lignes = CommandeModel::lister($statut, $limite, $decalage);
        $total = CommandeModel::compter($statut);

        Reponse::ok([
            'data' => array_map([CommandePresenterV2::class, 'presenter'], $lignes),
            'meta' => [
                'page' => $page,
                'limite' => $limite,
                'total' => $total,
            ],
        ]);
    }

    public static function lire(int $id): void
    {
        $commande = CommandeModel::trouver($id);
        if ($commande === null) {
            Reponse::erreurDetail('INTROUVABLE', 'Commande introuvable', 404);
            return;
        }

        Reponse::ok(['data' => CommandePresenterV2::presenter($commande)]);
    }

    public static function creer(): void
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreurDetail('JSON_INVALIDE', 'Corps JSON invalide', 400);
            return;
        }

        $erreurs = CommandeModel::valider($data);
        if ($erreurs !== []) {
            Reponse::erreurDetail('VALIDATION', 'Données invalides', 400, $erreurs);
            return;
        }

        try {
            $id = CommandeModel::creer($data);
        } catch (\Throwable $e) {
            Reponse::erreurDetail('DONNEES_INVALIDES', 'Données invalides : ' . $e->getMessage(), 400);
            return;
        }

        Flight::response()->header('Location', "/api/v2/commandes/$id");
        $commande = CommandeModel::trouver($id);
        Reponse::ok(['data' => CommandePresenterV2::presenter($commande)], 201);
    }

    public static function modifier(int $id): void
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreurDetail('JSON_INVALIDE', 'Corps JSON invalide', 400);
            return;
        }

        $existant = CommandeModel::trouver($id);
        if ($existant === null) {
            Reponse::erreurDetail('INTROUVABLE', 'Commande introuvable', 404);
            return;
        }

        $erreurs = CommandeModel::valider($data);
        if ($erreurs !== []) {
            Reponse::erreurDetail('VALIDATION', 'Données invalides', 400, $erreurs);
            return;
        }

        try {
            CommandeModel::modifier($id, $data);
        } catch (\Throwable $e) {
            Reponse::erreurDetail('DONNEES_INVALIDES', 'Données invalides : ' . $e->getMessage(), 400);
            return;
        }

        $commande = CommandeModel::trouver($id);
        Reponse::ok(['data' => CommandePresenterV2::presenter($commande)]);
    }

    public static function supprimer(int $id): void
    {
        $existant = CommandeModel::trouver($id);
        if ($existant === null) {
            Reponse::erreurDetail('INTROUVABLE', 'Commande introuvable', 404);
            return;
        }

        CommandeModel::supprimer($id);
        Flight::response()->status(204);
        Flight::response()->send();
    }
}
