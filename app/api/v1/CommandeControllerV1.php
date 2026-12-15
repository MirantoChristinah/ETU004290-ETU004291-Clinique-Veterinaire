<?php

use app\models\CommandeModel;

class CommandeControllerV1
{
    public static function lister(): void
    {
        $liste = CommandeModel::lister();
        Reponse::ok(array_map([CommandePresenterV1::class, 'presenter'], $liste));
    }

    public static function lire(int $id): void
    {
        $commande = CommandeModel::trouver($id);

        if ($commande === null) {
            Reponse::erreur('Commande introuvable', 404);
            return;
        }

        Reponse::ok(CommandePresenterV1::presenter($commande));
    }

    /**
     * Valide les données avec la règle commune du modèle.
     * Retourne le message d'erreur v1 (« champ : message ») ou null si valide.
     */
    private static function erreurValidation(array $data): ?string
    {
        $erreurs = CommandeModel::valider($data);
        if ($erreurs === []) {
            return null;
        }
        $champ = array_key_first($erreurs);
        return $champ . ' : ' . $erreurs[$champ];
    }

    public static function creer(): void
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        $message = self::erreurValidation($data);
        if ($message !== null) {
            Reponse::erreur($message, 400);
            return;
        }

        try {
            $id = CommandeModel::creer($data);
        } catch (\Throwable $e) {
            Reponse::erreur('Données invalides: ' . $e->getMessage(), 400);
            return;
        }

        Flight::response()->header('Location', "/api/v1/commandes/$id");
        $commande = CommandeModel::trouver($id);
        Reponse::ok($commande, 201);
    }

    public static function modifier(int $id): void
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        $existant = CommandeModel::trouver($id);
        if ($existant === null) {
            Reponse::erreur('Commande introuvable', 404);
            return;
        }

        $message = self::erreurValidation($data);
        if ($message !== null) {
            Reponse::erreur($message, 400);
            return;
        }

        try {
            CommandeModel::modifier($id, $data);
        } catch (\Throwable $e) {
            Reponse::erreur('Données invalides: ' . $e->getMessage(), 400);
            return;
        }

        $commande = CommandeModel::trouver($id);
        Reponse::ok($commande, 200);
    }

    public static function supprimer(int $id): void
    {
        $existant = CommandeModel::trouver($id);
        if ($existant === null) {
            Reponse::erreur('Commande introuvable', 404);
            return;
        }

        CommandeModel::supprimer($id);
        Flight::response()->status(204);
        Flight::response()->send();
    }
}
