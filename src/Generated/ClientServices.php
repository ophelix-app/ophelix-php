<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Generated;

use Ophelix\Internal\AbstractService;
use Ophelix\Internal\Requestor;

/**
 * Les services du client, un par ressource de la spécification, et les routes sans ressource.
 *
 * @internal Étendu par OphelixClient.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
abstract class ClientServices extends AbstractService
{
    /** La version de l'API que cette version de la bibliothèque épingle. */
    public const API_VERSION = '2026-11-01';

    public readonly \Ophelix\Service\AcknowledgmentsService $acknowledgments;

    public readonly \Ophelix\Service\ActsService $acts;

    public readonly \Ophelix\Service\RequestsService $requests;

    public readonly \Ophelix\Service\TestHelpersService $testHelpers;

    public readonly \Ophelix\Service\BatchesService $batches;

    public readonly \Ophelix\Service\BrowserOriginsService $browserOrigins;

    public readonly \Ophelix\Service\BrowserSessionsService $browserSessions;

    public readonly \Ophelix\Service\ClaimImportsService $claimImports;

    public readonly \Ophelix\Service\ClaimsService $claims;

    public readonly \Ophelix\Service\CoveragesService $coverages;

    public readonly \Ophelix\Service\EventsService $events;

    public readonly \Ophelix\Service\PatientsService $patients;

    public readonly \Ophelix\Service\PaymentsService $payments;

    public readonly \Ophelix\Service\PractitionersService $practitioners;

    public readonly \Ophelix\Service\PriorAgreementsService $priorAgreements;

    public readonly \Ophelix\Service\QuotesService $quotes;

    public readonly \Ophelix\Service\RejectionsService $rejections;

    public readonly \Ophelix\Service\RemittancesService $remittances;

    public readonly \Ophelix\Service\TransmissionsService $transmissions;

    public readonly \Ophelix\Service\WebhookEndpointsService $webhookEndpoints;

    public readonly \Ophelix\Service\WorkstationActionsService $workstationActions;

    public readonly \Ophelix\Service\WorkstationPairingCodesService $workstationPairingCodes;

    public readonly \Ophelix\Service\WorkstationsService $workstations;

    public function __construct(Requestor $requestor)
    {
        parent::__construct($requestor);
        $this->acknowledgments = new \Ophelix\Service\AcknowledgmentsService($requestor);
        $this->acts = new \Ophelix\Service\ActsService($requestor);
        $this->requests = new \Ophelix\Service\RequestsService($requestor);
        $this->testHelpers = new \Ophelix\Service\TestHelpersService($requestor);
        $this->batches = new \Ophelix\Service\BatchesService($requestor);
        $this->browserOrigins = new \Ophelix\Service\BrowserOriginsService($requestor);
        $this->browserSessions = new \Ophelix\Service\BrowserSessionsService($requestor);
        $this->claimImports = new \Ophelix\Service\ClaimImportsService($requestor);
        $this->claims = new \Ophelix\Service\ClaimsService($requestor);
        $this->coverages = new \Ophelix\Service\CoveragesService($requestor);
        $this->events = new \Ophelix\Service\EventsService($requestor);
        $this->patients = new \Ophelix\Service\PatientsService($requestor);
        $this->payments = new \Ophelix\Service\PaymentsService($requestor);
        $this->practitioners = new \Ophelix\Service\PractitionersService($requestor);
        $this->priorAgreements = new \Ophelix\Service\PriorAgreementsService($requestor);
        $this->quotes = new \Ophelix\Service\QuotesService($requestor);
        $this->rejections = new \Ophelix\Service\RejectionsService($requestor);
        $this->remittances = new \Ophelix\Service\RemittancesService($requestor);
        $this->transmissions = new \Ophelix\Service\TransmissionsService($requestor);
        $this->webhookEndpoints = new \Ophelix\Service\WebhookEndpointsService($requestor);
        $this->workstationActions = new \Ophelix\Service\WorkstationActionsService($requestor);
        $this->workstationPairingCodes = new \Ophelix\Service\WorkstationPairingCodesService($requestor);
        $this->workstations = new \Ophelix\Service\WorkstationsService($requestor);
    }

    /**
     * Vérifier que l'API répond.
     *
     * Ne demande aucune clé.
     *
     * `GET /v1/ping`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Ping
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function ping(array $params = [], array $opts = []): \Ophelix\Resources\Ping
    {
        return $this->request('get', '/v1/ping', $params, $opts, \Ophelix\Resources\Ping::class);
    }

    /**
     * Lire l'état de la plateforme.
     *
     * Ne demande aucune clé. L'état se relève au plus toutes les trente secondes.
     *
     * `GET /v1/status`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Status
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function status(array $params = [], array $opts = []): \Ophelix\Resources\Status
    {
        return $this->request('get', '/v1/status', $params, $opts, \Ophelix\Resources\Status::class);
    }
}
