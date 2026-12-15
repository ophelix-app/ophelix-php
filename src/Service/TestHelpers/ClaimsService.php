<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service\TestHelpers;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `testHelpers.claims` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class ClaimsService extends AbstractService
{
    /**
     * Créer une facture de test.
     *
     * Lit deux cartes du simulateur et ouvre un brouillon avec une prestation fictive, en tiers payant
     * sur la part obligatoire.
     *
     * `POST /v1/test-helpers/claims`
     *
     * @param array{practitioner_card?: string, patient_card?: string} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params = [], array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('post', '/v1/test-helpers/claims', $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Déclencher un retour simulé.
     *
     * `arl_positive`, `arl_negative`, `payment`, `partial_payment` ou `rejection`.
     *
     * `POST /v1/test-helpers/claims/{claim}/returns`
     *
     * @param array{scenario: 'arl_positive'|'arl_negative'|'payment'|'partial_payment'|'rejection'|'line_rejection'|'complementary_rejection'|'fund_rejection_insurer_payment'|'deferred'|'regularization'} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function simulateReturn(string $claim, array $params, array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('post', $this->buildPath('/v1/test-helpers/claims/%s/returns', $claim), $params, $opts, \Ophelix\Resources\Claim::class);
    }
}
