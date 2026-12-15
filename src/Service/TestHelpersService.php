<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;
use Ophelix\Internal\Requestor;

/**
 * Les routes `testHelpers` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class TestHelpersService extends AbstractService
{
    public readonly \Ophelix\Service\TestHelpers\BatchesService $batches;

    public readonly \Ophelix\Service\TestHelpers\ClaimsService $claims;

    public readonly \Ophelix\Service\TestHelpers\ComplaintReportsService $complaintReports;

    public readonly \Ophelix\Service\TestHelpers\PayoutsService $payouts;

    public readonly \Ophelix\Service\TestHelpers\PriorAgreementsService $priorAgreements;

    public readonly \Ophelix\Service\TestHelpers\ScreeningEnvelopesService $screeningEnvelopes;

    public readonly \Ophelix\Service\TestHelpers\SupportingDocumentBatchesService $supportingDocumentBatches;

    public function __construct(Requestor $requestor)
    {
        parent::__construct($requestor);
        $this->batches = new \Ophelix\Service\TestHelpers\BatchesService($requestor);
        $this->claims = new \Ophelix\Service\TestHelpers\ClaimsService($requestor);
        $this->complaintReports = new \Ophelix\Service\TestHelpers\ComplaintReportsService($requestor);
        $this->payouts = new \Ophelix\Service\TestHelpers\PayoutsService($requestor);
        $this->priorAgreements = new \Ophelix\Service\TestHelpers\PriorAgreementsService($requestor);
        $this->screeningEnvelopes = new \Ophelix\Service\TestHelpers\ScreeningEnvelopesService($requestor);
        $this->supportingDocumentBatches = new \Ophelix\Service\TestHelpers\SupportingDocumentBatchesService($requestor);
    }

    /**
     * Lister les scénarios de test.
     *
     * Cartes Vitale, cartes CPS et retours simulés, avec leur identifiant.
     *
     * `GET /v1/test-helpers/scenarios`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\TestScenarios
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function scenarios(array $params = [], array $opts = []): \Ophelix\Resources\TestScenarios
    {
        return $this->request('get', '/v1/test-helpers/scenarios', $params, $opts, \Ophelix\Resources\TestScenarios::class);
    }

    /**
     * Simuler la lecture d'une carte.
     *
     * `POST /v1/test-helpers/card-reads`
     *
     * @param array{card_type: 'vitale'|'cps', scenario: string} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\CardRead
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function readCard(array $params, array $opts = []): \Ophelix\Resources\CardRead
    {
        return $this->request('post', '/v1/test-helpers/card-reads', $params, $opts, \Ophelix\Resources\CardRead::class);
    }

    /**
     * Lire le fil du mode test.
     *
     * Ce qui s'est passé depuis les deux curseurs : les événements, avec le corps exact d'une
     * livraison, et les requêtes, en résumé. Sans curseur, le fil commence maintenant.
     * `signing_secret` signe les événements relayés vers un serveur local : il se déduit de la clé et
     * n'est celui d'aucun point de terminaison. Cette lecture ne s'inscrit pas dans les requêtes.
     *
     * `GET /v1/test-helpers/feed`
     *
     * @param array{events_after?: string|null, requests_after?: string|null, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\TestFeed
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function feed(array $params = [], array $opts = []): \Ophelix\Resources\TestFeed
    {
        return $this->request('get', '/v1/test-helpers/feed', $params, $opts, \Ophelix\Resources\TestFeed::class);
    }
}
