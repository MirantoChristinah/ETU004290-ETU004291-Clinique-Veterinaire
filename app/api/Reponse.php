<?php

class Reponse
{
    public static function ok($data, int $code = 200): void
    {
        Flight::json($data, $code);
    }

    public static function erreur(string $message, int $code): void
    {
        Flight::json(['erreur' => $message], $code);
    }

    /**
     * Format d'erreur de la v2 :
     * { "erreur": { "code": "...", "message": "...", "champs": {...} } }
     */
    public static function erreurDetail(string $code, string $message, int $codeHttp, array $champs = []): void
    {
        Flight::json([
            'erreur' => [
                'code' => $code,
                'message' => $message,
                'champs' => (object) $champs,
            ],
        ], $codeHttp);
    }
}
