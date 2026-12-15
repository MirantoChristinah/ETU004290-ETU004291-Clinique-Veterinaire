<?php

class CommandePresenterV2
{
    /**
     * Transforme une ligne brute de la base au format v2 :
     * montant en objet (valeur + devise) et date renommée.
     */
    public static function presenter(array $commande): array
    {
        $date = $commande['date_cmd'] ?? $commande['date_commande'] ?? null;

        return [
            'id' => (int) ($commande['id'] ?? 0),
            'client' => $commande['client']
                ?? $commande['client_nom']
                ?? (isset($commande['client_id']) ? 'Client #' . $commande['client_id'] : ''),
            'montant' => [
                'valeur' => (int) ($commande['montant'] ?? $commande['montant_total'] ?? 0),
                'devise' => 'MGA',
            ],
            'statut' => $commande['statut'] ?? '',
            'date_commande' => $date !== null && $date !== '' ? substr((string) $date, 0, 10) : null,
        ];
    }
}
