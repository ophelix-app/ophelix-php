<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `claimImports` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class ClaimImportsService extends AbstractService
{
    /**
     * Relire le rapport d'un import.
     *
     * `GET /v1/claim-imports/{claimImport}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ClaimImport
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $claimImport, array $params = [], array $opts = []): \Ophelix\Resources\ClaimImport
    {
        return $this->request('get', $this->buildPath('/v1/claim-imports/%s', $claimImport), $params, $opts, \Ophelix\Resources\ClaimImport::class);
    }

    /**
     * Importer des prestations.
     *
     * Un message HPRIM Santé de facturation (contexte FAC) : chaque segment FAC ouvre une facture en
     * brouillon pour son patient, déjà connu. Rend le rapport : factures ouvertes, segments refusés et
     * pourquoi. Le message n'est pas gardé.
     *
     * `POST /v1/claim-imports`
     *
     * @param array{format: 'hprim', content: string, practitioner: string|\Ophelix\Resources\Practitioner, third_party_amo?: bool, third_party_amc?: bool} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ClaimImport
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\ClaimImport
    {
        return $this->request('post', '/v1/claim-imports', $params, $opts, \Ophelix\Resources\ClaimImport::class);
    }
}
