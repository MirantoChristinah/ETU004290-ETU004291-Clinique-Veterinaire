<?php

require_once __DIR__ . '/DeprecationMiddleware.php';
require_once __DIR__ . '/v1/CommandePresenterV1.php';
require_once __DIR__ . '/v1/CommandeControllerV1.php';
require_once __DIR__ . '/v2/CommandePresenterV2.php';
require_once __DIR__ . '/v2/CommandeControllerV2.php';

Flight::route('GET /api', function (): void {
    Reponse::ok([
        'versions' => [
            [
                'version' => 'v1',
                'statut' => 'dépréciée',
                'base' => '/api/v1',
                'sunset' => 'Wed, 30 Jun 2027 23:59:59 GMT',
                'lien' => '/api/v2',
            ],
            [
                'version' => 'v2',
                'statut' => 'stable',
                'base' => '/api/v2',
            ],
        ],
    ]);
});

/**
 * Négociation de version par en-tête Accept (en plus du versionnement par URL).
 * Exemples :
 *   Accept: application/vnd.vetcare.v1+json  -> v1
 *   Accept: application/vnd.vetcare.v2+json  -> v2 (défaut)
 */
function api_version_negociee(): string
{
    $accept = (string) (Flight::request()->getHeader('Accept') ?? Flight::request()->getHeader('accept') ?? '');
    if (strpos($accept, 'vnd.vetcare.v1+json') !== false) {
        return 'v1';
    }
    return 'v2';
}

function api_appliquer_deprecation_si_v1(string $version): void
{
    Flight::response()->header('Vary', 'Accept');
    if ($version === 'v1') {
        (new DeprecationMiddleware())->before([]);
    }
}

Flight::route('GET /api/commandes', function (): void {
    $v = api_version_negociee();
    api_appliquer_deprecation_si_v1($v);
    if ($v === 'v1') {
        CommandeControllerV1::lister();
        return;
    }
    CommandeControllerV2::lister();
});

Flight::route('GET /api/commandes/@id:[0-9]+', function (int $id): void {
    $v = api_version_negociee();
    api_appliquer_deprecation_si_v1($v);
    if ($v === 'v1') {
        CommandeControllerV1::lire($id);
        return;
    }
    CommandeControllerV2::lire($id);
});

Flight::route('POST /api/commandes', function (): void {
    $v = api_version_negociee();
    api_appliquer_deprecation_si_v1($v);
    if ($v === 'v1') {
        CommandeControllerV1::creer();
        return;
    }
    CommandeControllerV2::creer();
});

Flight::route('PUT /api/commandes/@id:[0-9]+', function (int $id): void {
    $v = api_version_negociee();
    api_appliquer_deprecation_si_v1($v);
    if ($v === 'v1') {
        CommandeControllerV1::modifier($id);
        return;
    }
    CommandeControllerV2::modifier($id);
});

Flight::route('DELETE /api/commandes/@id:[0-9]+', function (int $id): void {
    $v = api_version_negociee();
    api_appliquer_deprecation_si_v1($v);
    if ($v === 'v1') {
        CommandeControllerV1::supprimer($id);
        return;
    }
    CommandeControllerV2::supprimer($id);
});

Flight::group('/api/v1', function () {
    Flight::route('GET /commandes',      [CommandeControllerV1::class, 'lister']);
    Flight::route('GET /commandes/@id',  [CommandeControllerV1::class, 'lire']);
    Flight::route('POST /commandes',     [CommandeControllerV1::class, 'creer']);
    Flight::route('PUT /commandes/@id',  [CommandeControllerV1::class, 'modifier']);
    Flight::route('DELETE /commandes/@id', [CommandeControllerV1::class, 'supprimer']);
}, [new DeprecationMiddleware()]);

Flight::group('/api/v2', function () {
    Flight::route('GET /commandes',      [CommandeControllerV2::class, 'lister']);
    Flight::route('GET /commandes/@id',  [CommandeControllerV2::class, 'lire']);
    Flight::route('POST /commandes',     [CommandeControllerV2::class, 'creer']);
    Flight::route('PUT /commandes/@id',  [CommandeControllerV2::class, 'modifier']);
    Flight::route('DELETE /commandes/@id', [CommandeControllerV2::class, 'supprimer']);
});
