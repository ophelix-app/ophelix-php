<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `digitalPrescriptions` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class DigitalPrescriptionsService extends AbstractService
{
    /**
     * Lire une ordonnance numérique.
     *
     * La prescription récupérée, la facture qui l'exécute, et les traces des échanges avec le
     * téléservice. Chaque lecture se trace.
     *
     * `GET /v1/digital_prescriptions/{digitalPrescription}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\DigitalPrescription
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $digitalPrescription, array $params = [], array $opts = []): \Ophelix\Resources\DigitalPrescription
    {
        return $this->request('get', $this->buildPath('/v1/digital_prescriptions/%s', $digitalPrescription), $params, $opts, \Ophelix\Resources\DigitalPrescription::class);
    }

    /**
     * Récupérer une ordonnance numérique.
     *
     * D'après l'identifiant relevé sur l'ordonnance, le téléservice rend la prescription : date,
     * prescripteur, bénéficiaire, ce qui est prescrit. Avec `claim`, l'ordonnance se rattache à la
     * facture pas encore signée qui l'exécute, et son exécution se déclare à la signature. Une
     * ordonnance que le téléservice ne rend pas répond `digital_prescription_fault`, avec son code
     * sous `fault` : la facture reste possible d'après l'ordonnance papier. En production, le
     * téléservice n'est pas encore raccordé (`engine_unavailable`).
     *
     * `POST /v1/digital_prescriptions`
     *
     * @param array{prescription_identifier: string, claim?: string|\Ophelix\Resources\Claim, scenario?: 'prescription_found'|'prescription_renewable'|'prescription_unknown'|'prescription_canceled'|'prescription_fully_executed'|'prescription_execution_refused', metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\DigitalPrescription
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\DigitalPrescription
    {
        return $this->request('post', '/v1/digital_prescriptions', $params, $opts, \Ophelix\Resources\DigitalPrescription::class);
    }

    /**
     * Déclarer l'exécution d'une ordonnance numérique.
     *
     * Ophelix la déclare de lui-même à la signature de la facture rattachée. Cette route la refait
     * après un refus (`execution_fault`), ou la fait pour une facture signée sans rattachement. La
     * facture doit être signée et porter le prescripteur de l'ordonnance. Un refus du téléservice
     * répond `digital_prescription_fault` et se garde sur l'ordonnance.
     *
     * `POST /v1/digital_prescriptions/{digitalPrescription}/execution`
     *
     * @param array{claim?: string|\Ophelix\Resources\Claim} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\DigitalPrescription
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function execution(string $digitalPrescription, array $params = [], array $opts = []): \Ophelix\Resources\DigitalPrescription
    {
        return $this->request('post', $this->buildPath('/v1/digital_prescriptions/%s/execution', $digitalPrescription), $params, $opts, \Ophelix\Resources\DigitalPrescription::class);
    }
}
