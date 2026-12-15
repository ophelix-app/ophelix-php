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

    /**
     * Les langues de l'option `language`, envoyée dans l'en-tête `Accept-Language`.
     *
     * Langue des messages d'erreur : `fr` par défaut, `en` pour l'anglais. Les codes d'erreur ne changent pas.
     *
     * @var list<string>
     */
    public const LANGUAGES = ['fr', 'en'];

    public readonly \Ophelix\Service\ActsService $acts;

    public readonly \Ophelix\Service\AdriCallsService $adriCalls;

    public readonly \Ophelix\Service\AldiCallsService $aldiCalls;

    public readonly \Ophelix\Service\RequestsService $requests;

    public readonly \Ophelix\Service\BankStatementsService $bankStatements;

    public readonly \Ophelix\Service\BankTransactionsService $bankTransactions;

    public readonly \Ophelix\Service\TestHelpersService $testHelpers;

    public readonly \Ophelix\Service\BatchesService $batches;

    public readonly \Ophelix\Service\BillingSessionsService $billingSessions;

    public readonly \Ophelix\Service\BillingSystemService $billingSystem;

    public readonly \Ophelix\Service\BrowserOriginsService $browserOrigins;

    public readonly \Ophelix\Service\BrowserSessionsService $browserSessions;

    public readonly \Ophelix\Service\CcamReferentialService $ccamReferential;

    public readonly \Ophelix\Service\CertificationsService $certifications;

    public readonly \Ophelix\Service\ClaimsService $claims;

    public readonly \Ophelix\Service\ClaimImportsService $claimImports;

    public readonly \Ophelix\Service\ComplaintReportsService $complaintReports;

    public readonly \Ophelix\Service\CoveragesService $coverages;

    public readonly \Ophelix\Service\DigitalPrescriptionsService $digitalPrescriptions;

    public readonly \Ophelix\Service\EventsService $events;

    public readonly \Ophelix\Service\InsiBatchesService $insiBatches;

    public readonly \Ophelix\Service\InsiCallsService $insiCalls;

    public readonly \Ophelix\Service\InvoicesService $invoices;

    public readonly \Ophelix\Service\UsageService $usage;

    public readonly \Ophelix\Service\OnboardingSessionsService $onboardingSessions;

    public readonly \Ophelix\Service\PatientsService $patients;

    public readonly \Ophelix\Service\PaymentsService $payments;

    public readonly \Ophelix\Service\PayoutsService $payouts;

    public readonly \Ophelix\Service\PracticesService $practices;

    public readonly \Ophelix\Service\PractitionersService $practitioners;

    public readonly \Ophelix\Service\PrescriptionSlipsService $prescriptionSlips;

    public readonly \Ophelix\Service\PriorAgreementsService $priorAgreements;

    public readonly \Ophelix\Service\QuotesService $quotes;

    public readonly \Ophelix\Service\RejectionsService $rejections;

    public readonly \Ophelix\Service\RemittancesService $remittances;

    public readonly \Ophelix\Service\ReplacementSessionsService $replacementSessions;

    public readonly \Ophelix\Service\ScreeningEnvelopesService $screeningEnvelopes;

    public readonly \Ophelix\Service\ScreeningFilesService $screeningFiles;

    public readonly \Ophelix\Service\SitesService $sites;

    public readonly \Ophelix\Service\SupportingDocumentBatchesService $supportingDocumentBatches;

    public readonly \Ophelix\Service\SupportingDocumentDiscsService $supportingDocumentDiscs;

    public readonly \Ophelix\Service\SupportingDocumentsService $supportingDocuments;

    public readonly \Ophelix\Service\TreatingDoctorDeclarationsService $treatingDoctorDeclarations;

    public readonly \Ophelix\Service\TreatingDoctorLookupsService $treatingDoctorLookups;

    public readonly \Ophelix\Service\VitaleAppCallsService $vitaleAppCalls;

    public readonly \Ophelix\Service\VitaleAppContextsService $vitaleAppContexts;

    public readonly \Ophelix\Service\WebhookEndpointsService $webhookEndpoints;

    public readonly \Ophelix\Service\WorkstationActionsService $workstationActions;

    public readonly \Ophelix\Service\WorkstationChallengesService $workstationChallenges;

    public readonly \Ophelix\Service\WorkstationPairingCodesService $workstationPairingCodes;

    public readonly \Ophelix\Service\WorkstationsService $workstations;

    public function __construct(Requestor $requestor)
    {
        parent::__construct($requestor);
        $this->acts = new \Ophelix\Service\ActsService($requestor);
        $this->adriCalls = new \Ophelix\Service\AdriCallsService($requestor);
        $this->aldiCalls = new \Ophelix\Service\AldiCallsService($requestor);
        $this->requests = new \Ophelix\Service\RequestsService($requestor);
        $this->bankStatements = new \Ophelix\Service\BankStatementsService($requestor);
        $this->bankTransactions = new \Ophelix\Service\BankTransactionsService($requestor);
        $this->testHelpers = new \Ophelix\Service\TestHelpersService($requestor);
        $this->batches = new \Ophelix\Service\BatchesService($requestor);
        $this->billingSessions = new \Ophelix\Service\BillingSessionsService($requestor);
        $this->billingSystem = new \Ophelix\Service\BillingSystemService($requestor);
        $this->browserOrigins = new \Ophelix\Service\BrowserOriginsService($requestor);
        $this->browserSessions = new \Ophelix\Service\BrowserSessionsService($requestor);
        $this->ccamReferential = new \Ophelix\Service\CcamReferentialService($requestor);
        $this->certifications = new \Ophelix\Service\CertificationsService($requestor);
        $this->claims = new \Ophelix\Service\ClaimsService($requestor);
        $this->claimImports = new \Ophelix\Service\ClaimImportsService($requestor);
        $this->complaintReports = new \Ophelix\Service\ComplaintReportsService($requestor);
        $this->coverages = new \Ophelix\Service\CoveragesService($requestor);
        $this->digitalPrescriptions = new \Ophelix\Service\DigitalPrescriptionsService($requestor);
        $this->events = new \Ophelix\Service\EventsService($requestor);
        $this->insiBatches = new \Ophelix\Service\InsiBatchesService($requestor);
        $this->insiCalls = new \Ophelix\Service\InsiCallsService($requestor);
        $this->invoices = new \Ophelix\Service\InvoicesService($requestor);
        $this->usage = new \Ophelix\Service\UsageService($requestor);
        $this->onboardingSessions = new \Ophelix\Service\OnboardingSessionsService($requestor);
        $this->patients = new \Ophelix\Service\PatientsService($requestor);
        $this->payments = new \Ophelix\Service\PaymentsService($requestor);
        $this->payouts = new \Ophelix\Service\PayoutsService($requestor);
        $this->practices = new \Ophelix\Service\PracticesService($requestor);
        $this->practitioners = new \Ophelix\Service\PractitionersService($requestor);
        $this->prescriptionSlips = new \Ophelix\Service\PrescriptionSlipsService($requestor);
        $this->priorAgreements = new \Ophelix\Service\PriorAgreementsService($requestor);
        $this->quotes = new \Ophelix\Service\QuotesService($requestor);
        $this->rejections = new \Ophelix\Service\RejectionsService($requestor);
        $this->remittances = new \Ophelix\Service\RemittancesService($requestor);
        $this->replacementSessions = new \Ophelix\Service\ReplacementSessionsService($requestor);
        $this->screeningEnvelopes = new \Ophelix\Service\ScreeningEnvelopesService($requestor);
        $this->screeningFiles = new \Ophelix\Service\ScreeningFilesService($requestor);
        $this->sites = new \Ophelix\Service\SitesService($requestor);
        $this->supportingDocumentBatches = new \Ophelix\Service\SupportingDocumentBatchesService($requestor);
        $this->supportingDocumentDiscs = new \Ophelix\Service\SupportingDocumentDiscsService($requestor);
        $this->supportingDocuments = new \Ophelix\Service\SupportingDocumentsService($requestor);
        $this->treatingDoctorDeclarations = new \Ophelix\Service\TreatingDoctorDeclarationsService($requestor);
        $this->treatingDoctorLookups = new \Ophelix\Service\TreatingDoctorLookupsService($requestor);
        $this->vitaleAppCalls = new \Ophelix\Service\VitaleAppCallsService($requestor);
        $this->vitaleAppContexts = new \Ophelix\Service\VitaleAppContextsService($requestor);
        $this->webhookEndpoints = new \Ophelix\Service\WebhookEndpointsService($requestor);
        $this->workstationActions = new \Ophelix\Service\WorkstationActionsService($requestor);
        $this->workstationChallenges = new \Ophelix\Service\WorkstationChallengesService($requestor);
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
     * Ne demande aucune clé. L'état se relève au plus toutes les trente secondes. Les incidents sont
     * ceux que notre équipe a publiés sur la page de statut, en cours ou résolus depuis une semaine.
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
