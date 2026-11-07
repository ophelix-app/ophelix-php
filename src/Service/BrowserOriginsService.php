<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `browserOrigins` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class BrowserOriginsService extends AbstractService
{
    /**
     * Lister les origines autorisées.
     *
     * Les pages qui peuvent piloter les postes de l'organisation, dans le mode de la requête.
     *
     * `GET /v1/browser-origins`
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\BrowserOrigin>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/browser-origins', $params, $opts, \Ophelix\Resources\BrowserOrigin::class);
    }

    /**
     * Autoriser une origine.
     *
     * Une page de cette origine pourra recevoir une session et demander une lecture à un poste.
     * L'ajouter deux fois rend la même origine.
     *
     * `POST /v1/browser-origins`
     *
     * @param array{origin: string} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\BrowserOrigin
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\BrowserOrigin
    {
        return $this->request('post', '/v1/browser-origins', $params, $opts, \Ophelix\Resources\BrowserOrigin::class);
    }

    /**
     * Retirer une origine.
     *
     * Ses sessions cessent à la requête suivante.
     *
     * `DELETE /v1/browser-origins/{browserOrigin}`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\DeletedObject
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function delete(string $browserOrigin, array $params = [], array $opts = []): \Ophelix\Resources\DeletedObject
    {
        return $this->request('delete', $this->buildPath('/v1/browser-origins/%s', $browserOrigin), $params, $opts, \Ophelix\Resources\DeletedObject::class);
    }
}
