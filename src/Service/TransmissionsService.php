<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `transmissions` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class TransmissionsService extends AbstractService
{
    /**
     * Lister les fichiers envoyés.
     *
     * `GET /v1/transmissions`
     *
     * @param array{fund?: string, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Transmission>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/transmissions', $params, $opts, \Ophelix\Resources\Transmission::class);
    }

    /**
     * Lire un fichier envoyé.
     *
     * `GET /v1/transmissions/{transmission}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Transmission
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $transmission, array $params = [], array $opts = []): \Ophelix\Resources\Transmission
    {
        return $this->request('get', $this->buildPath('/v1/transmissions/%s', $transmission), $params, $opts, \Ophelix\Resources\Transmission::class);
    }
}
