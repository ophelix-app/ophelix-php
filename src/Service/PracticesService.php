<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `practices` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class PracticesService extends AbstractService
{
    /**
     * Lister les cabinets rattachés.
     *
     * `GET /v1/practices`
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Practice>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/practices', $params, $opts, \Ophelix\Resources\Practice::class);
    }

    /**
     * Lire un cabinet rattaché.
     *
     * `GET /v1/practices/{practice}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Practice
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $practice, array $params = [], array $opts = []): \Ophelix\Resources\Practice
    {
        return $this->request('get', $this->buildPath('/v1/practices/%s', $practice), $params, $opts, \Ophelix\Resources\Practice::class);
    }
}
