<?php

class CommandePresenterV1
{
    /**
     * La v1 renvoie les champs tels que la base les fournit (aucune transformation).
     */
    public static function presenter(array $commande): array
    {
        return $commande;
    }
}
