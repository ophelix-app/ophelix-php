<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `requests` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class RequestsService extends AbstractService
{
    /**
     * Lister les requêtes.
     *
     * `status` accepte un code (`404`) ou une famille (`4xx`), `route` une route, `key` une clé,
     * `object` l'identifiant d'un objet visé par le chemin.
     *
     * `GET /v1/requests`
     *
     * @param array{status?: string|\Ophelix\Resources\Status, route?: string, key?: string, object?: string, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\ApiRequest>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/requests', $params, $opts, \Ophelix\Resources\ApiRequest::class);
    }

    /**
     * Lire une requête.
     *
     * `GET /v1/requests/{apiRequest}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ApiRequest
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $apiRequest, array $params = [], array $opts = []): \Ophelix\Resources\ApiRequest
    {
        return $this->request('get', $this->buildPath('/v1/requests/%s', $apiRequest), $params, $opts, \Ophelix\Resources\ApiRequest::class);
    }
}
