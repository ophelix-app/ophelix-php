<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service\Claims;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `claims.lines` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class LinesService extends AbstractService
{
    /**
     * Ajouter une prestation à un brouillon.
     *
     * Rend la facture retarifée.
     *
     * `POST /v1/claims/{claim}/lines`
     *
     * @param array{nomenclature: 'ngap'|'ccam'|'lpp'|'biology'|'medication'|\Ophelix\Enums\ClaimLineNomenclature, code: string, service_date: string, quantity?: int, coefficient?: int|float, modifiers?: list<string>, unit_price_cents?: int|null, prescriber?: array{identifier?: string, key?: string, specialty_code?: string, prescribed_on?: string, exercise_condition?: 'liberal'|'salaried'|'volunteer', rpps?: string, rpps_key?: string, structure_number?: string, origin?: 'treating_doctor'|'correspondent'|'other_pathway'|'outside_pathway'|'adapted_renewal'|'identical_renewal', sncf_doctor?: bool}, execution_place?: 'practice'|'home'|null, facility_identifier?: string|null, documentary_extension?: string|null, mandatory_child_exam?: bool|null, technical_package?: array{discipline?: string, treatment_mode?: string, device_id?: string, installation_date?: string, power?: string, zone?: string, exam_number?: string}, prior_agreement?: array{response?: 'no_answer'|'favorable'|'emergency'|'not_required', sent_on?: string, identifier?: string}} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(string $claim, array $params, array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('post', $this->buildPath('/v1/claims/%s/lines', $claim), $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Corriger une prestation d'un brouillon.
     *
     * Rend la facture retarifée.
     *
     * `PATCH /v1/claims/{claim}/lines/{line}`
     *
     * @param array{nomenclature?: 'ngap'|'ccam'|'lpp'|'biology'|'medication'|\Ophelix\Enums\ClaimLineNomenclature, code?: string, service_date?: string, quantity?: int, coefficient?: int|float, modifiers?: list<string>, unit_price_cents?: int|null, prescriber?: array{identifier?: string, key?: string, specialty_code?: string, prescribed_on?: string, exercise_condition?: 'liberal'|'salaried'|'volunteer', rpps?: string, rpps_key?: string, structure_number?: string, origin?: 'treating_doctor'|'correspondent'|'other_pathway'|'outside_pathway'|'adapted_renewal'|'identical_renewal', sncf_doctor?: bool}, execution_place?: 'practice'|'home'|null, facility_identifier?: string|null, documentary_extension?: string|null, mandatory_child_exam?: bool|null, technical_package?: array{discipline?: string, treatment_mode?: string, device_id?: string, installation_date?: string, power?: string, zone?: string, exam_number?: string}, prior_agreement?: array{response?: 'no_answer'|'favorable'|'emergency'|'not_required', sent_on?: string, identifier?: string}} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function update(string $claim, string $line, array $params = [], array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('patch', $this->buildPath('/v1/claims/%s/lines/%s', $claim, $line), $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Retirer une prestation d'un brouillon.
     *
     * Rend la facture retarifée.
     *
     * `DELETE /v1/claims/{claim}/lines/{line}`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function delete(string $claim, string $line, array $params = [], array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('delete', $this->buildPath('/v1/claims/%s/lines/%s', $claim, $line), $params, $opts, \Ophelix\Resources\Claim::class);
    }
}
