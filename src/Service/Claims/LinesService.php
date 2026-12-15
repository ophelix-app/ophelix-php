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
     * @param array{nomenclature: 'ngap'|'ccam'|'lpp'|'biology'|'medication'|\Ophelix\Enums\ClaimLineNomenclature, code?: string, service_date: string, quantity?: int, coefficient?: int|float, modifiers?: list<string>, unit_price_cents?: int|null, prescriber?: array{identifier?: string, key?: string, specialty_code?: string, prescribed_on?: string, exercise_condition?: 'liberal'|'salaried'|'volunteer', rpps?: string, rpps_key?: string, structure_number?: string, origin?: 'treating_doctor'|'correspondent'|'other_pathway'|'outside_pathway'|'adapted_renewal'|'identical_renewal', sncf_doctor?: bool}|null, no_prescription?: bool|null, executor?: array{identifier?: string, key?: string, specialty_code?: string, price_zone_code?: string, convention_code?: string, fund_code?: string, tariff_contract?: 'OPTAM'|'OPTAM-ACO'|'Aucun', exercise_condition?: 'liberal'|'salaried'|'volunteer', rpps?: string, rpps_key?: string, structure_number?: string, practitioner?: string|\Ophelix\Resources\Practitioner, practice_situation?: string|\Ophelix\Resources\PracticeSituation}|null, execution_place?: 'practice'|'home'|null, facility_identifier?: string|null, documentary_extension?: string|null, mandatory_child_exam?: bool|null, child_exam_tariff?: 'revalued'|'overrun'|null, child_exam_treating_doctor?: bool|null, ccam?: array{activity?: string, phase?: string, association?: string, regrouping_code?: string, exceptional_refund?: bool, teeth?: list<string>, charge_supplement?: bool}|null, technical_package?: array{discipline?: string, treatment_mode?: string, device_id?: string, installation_date?: string, power?: string, zone?: string, exam_number?: string}|null, prior_agreement?: array{response?: 'no_answer'|'favorable'|'emergency'|'not_required', sent_on?: string, identifier?: string}|null, forced_rules?: list<string>|null, forced_amo_amount_cents?: int|null, forced_amc_amount_cents?: int|null, forced_base_cents?: int|null, forced_unit_price_cents?: int|null, amc_formula?: array{number?: string, parameters?: list<array{id: int, value: int|float}>}|null, forced_rate?: int|null, surcharge?: 'night'|'holiday'|'emergency'|null, care_session?: int|null, grouped_count?: int|null, mileage_reduction_rate?: int|null, ald_related?: bool|null, ebd_related?: bool|null, expense_qualifier?: 'authorized_overrun'|'authorized_overrun_direct_agreement'|'direct_agreement'|'patient_request'|'unprescribed_travel'|'free'|'free_care_agreement'|'not_reimbursed'|null, exemption_reason?: 'exempting_treatment'|'newborn_care'|'prevention_care'|'none'|null, medicine?: array{cip?: string, prescribed_cip?: string, quantity?: int, pack_price_cents?: int, adjusted_price_cents?: int, liability_price_cents?: int, units_per_pack?: int, substitutable?: bool, indicator?: 'not_generic'|'generic'|'reference'|'reference_with_liability_price'|'generic_with_liability_price', prescription_mode?: string, prescription_mode_label?: string, unpacked?: bool, packs_used?: int, substitution?: 'refused'|'emergency', packaging?: 'standard'|'large', specific?: bool, lots?: list<array{number?: string, quantity?: int, unpacked?: bool, serial_number?: string}>}|null, lpp?: array{items?: list<array{code?: string, type?: 'purchase'|'maintenance'|'rental'|'shipping'|'repair'|'service'|'delivery', starts_on?: string, ends_on?: string, public_unit_price_cents?: int, tariff_cents?: int, billed_amount_cents?: int, units?: int, sale_limit_cents?: int}>}|null, biology?: array{codes?: list<array{code: string, order?: int}>}|null} $params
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
     * @param array{nomenclature?: 'ngap'|'ccam'|'lpp'|'biology'|'medication'|\Ophelix\Enums\ClaimLineNomenclature, code?: string, service_date?: string, quantity?: int, coefficient?: int|float, modifiers?: list<string>, unit_price_cents?: int|null, prescriber?: array{identifier?: string, key?: string, specialty_code?: string, prescribed_on?: string, exercise_condition?: 'liberal'|'salaried'|'volunteer', rpps?: string, rpps_key?: string, structure_number?: string, origin?: 'treating_doctor'|'correspondent'|'other_pathway'|'outside_pathway'|'adapted_renewal'|'identical_renewal', sncf_doctor?: bool}|null, no_prescription?: bool|null, executor?: array{identifier?: string, key?: string, specialty_code?: string, price_zone_code?: string, convention_code?: string, fund_code?: string, tariff_contract?: 'OPTAM'|'OPTAM-ACO'|'Aucun', exercise_condition?: 'liberal'|'salaried'|'volunteer', rpps?: string, rpps_key?: string, structure_number?: string, practitioner?: string|\Ophelix\Resources\Practitioner, practice_situation?: string|\Ophelix\Resources\PracticeSituation}|null, execution_place?: 'practice'|'home'|null, facility_identifier?: string|null, documentary_extension?: string|null, mandatory_child_exam?: bool|null, child_exam_tariff?: 'revalued'|'overrun'|null, child_exam_treating_doctor?: bool|null, ccam?: array{activity?: string, phase?: string, association?: string, regrouping_code?: string, exceptional_refund?: bool, teeth?: list<string>, charge_supplement?: bool}|null, technical_package?: array{discipline?: string, treatment_mode?: string, device_id?: string, installation_date?: string, power?: string, zone?: string, exam_number?: string}|null, prior_agreement?: array{response?: 'no_answer'|'favorable'|'emergency'|'not_required', sent_on?: string, identifier?: string}|null, forced_rules?: list<string>|null, forced_amo_amount_cents?: int|null, forced_amc_amount_cents?: int|null, forced_base_cents?: int|null, forced_unit_price_cents?: int|null, amc_formula?: array{number?: string, parameters?: list<array{id: int, value: int|float}>}|null, forced_rate?: int|null, surcharge?: 'night'|'holiday'|'emergency'|null, care_session?: int|null, grouped_count?: int|null, mileage_reduction_rate?: int|null, ald_related?: bool|null, ebd_related?: bool|null, expense_qualifier?: 'authorized_overrun'|'authorized_overrun_direct_agreement'|'direct_agreement'|'patient_request'|'unprescribed_travel'|'free'|'free_care_agreement'|'not_reimbursed'|null, exemption_reason?: 'exempting_treatment'|'newborn_care'|'prevention_care'|'none'|null, medicine?: array{cip?: string, prescribed_cip?: string, quantity?: int, pack_price_cents?: int, adjusted_price_cents?: int, liability_price_cents?: int, units_per_pack?: int, substitutable?: bool, indicator?: 'not_generic'|'generic'|'reference'|'reference_with_liability_price'|'generic_with_liability_price', prescription_mode?: string, prescription_mode_label?: string, unpacked?: bool, packs_used?: int, substitution?: 'refused'|'emergency', packaging?: 'standard'|'large', specific?: bool, lots?: list<array{number?: string, quantity?: int, unpacked?: bool, serial_number?: string}>}|null, lpp?: array{items?: list<array{code?: string, type?: 'purchase'|'maintenance'|'rental'|'shipping'|'repair'|'service'|'delivery', starts_on?: string, ends_on?: string, public_unit_price_cents?: int, tariff_cents?: int, billed_amount_cents?: int, units?: int, sale_limit_cents?: int}>}|null, biology?: array{codes?: list<array{code: string, order?: int}>}|null} $params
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
