<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service\TestHelpers;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `testHelpers.priorAgreements` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class PriorAgreementsService extends AbstractService
{
    /**
     * Simuler la réponse de la caisse à une entente préalable.
     *
     * Sur une demande envoyée : `approved`, `refused`, ou `no_answer`, le silence de la caisse
     * jusqu'au bout du délai, sans l'attendre.
     *
     * `POST /v1/test-helpers/prior-agreements/{agreement}/response`
     *
     * @param array{scenario: 'approved'|'refused'|'no_answer'} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\PriorAgreement
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function response(string $agreement, array $params, array $opts = []): \Ophelix\Resources\PriorAgreement
    {
        return $this->request('post', $this->buildPath('/v1/test-helpers/prior-agreements/%s/response', $agreement), $params, $opts, \Ophelix\Resources\PriorAgreement::class);
    }
}
