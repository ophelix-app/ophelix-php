<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `browserSessions` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class BrowserSessionsService extends AbstractService
{
    /**
     * Lire une session de page.
     *
     * Dit notamment à quel poste la page s'est associée.
     *
     * `GET /v1/browser-sessions/{browserSession}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\BrowserSession
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $browserSession, array $params = [], array $opts = []): \Ophelix\Resources\BrowserSession
    {
        return $this->request('get', $this->buildPath('/v1/browser-sessions/%s', $browserSession), $params, $opts, \Ophelix\Resources\BrowserSession::class);
    }

    /**
     * Ouvrir une session de page.
     *
     * À appeler depuis votre serveur, avec votre clé secrète, puis à passer à la page par
     * `client_secret`. La page s'en sert pour piloter un poste, sans jamais voir de clé d'API. Valable
     * trente minutes, pour une seule origine.
     *
     * `POST /v1/browser-sessions`
     *
     * @param array{origin: string, workstation?: string|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\BrowserSession
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\BrowserSession
    {
        return $this->request('post', '/v1/browser-sessions', $params, $opts, \Ophelix\Resources\BrowserSession::class);
    }
}
