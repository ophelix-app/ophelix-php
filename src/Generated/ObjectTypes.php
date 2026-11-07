<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Generated;

/** @internal La classe de chaque valeur de `object`. */
final class ObjectTypes
{
    /** @var array<string, class-string<\Ophelix\OphelixObject>> */
    public const MAP = [
        'acknowledgment' => \Ophelix\Resources\Acknowledgment::class,
        'act' => \Ophelix\Resources\Act::class,
        'batch' => \Ophelix\Resources\Batch::class,
        'browser_origin' => \Ophelix\Resources\BrowserOrigin::class,
        'browser_session' => \Ophelix\Resources\BrowserSession::class,
        'claim' => \Ophelix\Resources\Claim::class,
        'claim_import' => \Ophelix\Resources\ClaimImport::class,
        'claim_line' => \Ophelix\Resources\ClaimLine::class,
        'claim_validation' => \Ophelix\Resources\ClaimValidation::class,
        'coverage' => \Ophelix\Resources\Coverage::class,
        'event' => \Ophelix\Resources\Event::class,
        'list' => \Ophelix\Resources\ActList::class,
        'patient' => \Ophelix\Resources\Patient::class,
        'patient_erasure' => \Ophelix\Resources\PatientErasure::class,
        'patient_export' => \Ophelix\Resources\PatientExport::class,
        'payment' => \Ophelix\Resources\Payment::class,
        'ping' => \Ophelix\Resources\Ping::class,
        'practice_situation' => \Ophelix\Resources\PracticeSituation::class,
        'practitioner' => \Ophelix\Resources\Practitioner::class,
        'prior_agreement' => \Ophelix\Resources\PriorAgreement::class,
        'quote' => \Ophelix\Resources\Quote::class,
        'quote_line' => \Ophelix\Resources\QuoteLine::class,
        'rejection' => \Ophelix\Resources\Rejection::class,
        'remittance' => \Ophelix\Resources\Remittance::class,
        'request' => \Ophelix\Resources\ApiRequest::class,
        'simulated_card_read' => \Ophelix\Resources\CardRead::class,
        'status' => \Ophelix\Resources\Status::class,
        'test_feed' => \Ophelix\Resources\TestFeed::class,
        'test_scenarios' => \Ophelix\Resources\TestScenarios::class,
        'transmission' => \Ophelix\Resources\Transmission::class,
        'upcoming_batches' => \Ophelix\Resources\UpcomingBatches::class,
        'webhook_delivery' => \Ophelix\Resources\WebhookDelivery::class,
        'webhook_endpoint' => \Ophelix\Resources\WebhookEndpoint::class,
        'workstation' => \Ophelix\Resources\Workstation::class,
        'workstation_action' => \Ophelix\Resources\WorkstationAction::class,
        'workstation_pairing_code' => \Ophelix\Resources\WorkstationPairingCode::class,
    ];
}
