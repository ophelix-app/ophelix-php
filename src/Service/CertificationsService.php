<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `certifications` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class CertificationsService extends AbstractService
{
    /**
     * Lister les services homologués.
     *
     * Une route qui relève d'un service (`x-ophelix-certifications`) ne répond en production que si
     * l'un de ses services est ouvert ; sinon `service_not_open`.
     *
     * `GET /v1/certifications`
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Certification>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/certifications', $params, $opts, \Ophelix\Resources\Certification::class);
    }
}
