<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `quotes` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class QuotesService extends AbstractService
{
    /**
     * Lister les devis.
     *
     * Chaque devis rendu laisse une trace dans le journal d'audit.
     *
     * `GET /v1/quotes`
     *
     * @param array{status?: 'draft'|'open'|'accepted'|'declined'|'expired'|'invoiced'|'canceled'|\Ophelix\Enums\QuoteStatus, patient?: string|\Ophelix\Resources\Patient, practitioner?: string|\Ophelix\Resources\Practitioner, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Quote>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/quotes', $params, $opts, \Ophelix\Resources\Quote::class);
    }

    /**
     * Ouvrir un devis.
     *
     * Mêmes champs qu'une facture. Les parts s'estiment par les règles de la facture, à la date
     * prévue.
     *
     * `POST /v1/quotes`
     *
     * @param array{practitioner: string|\Ophelix\Resources\Practitioner, patient: string|\Ophelix\Resources\Patient, insurance_nature?: 'sickness'|'maternity'|'work_accident'|'free_medical_care'|\Ophelix\Enums\ClaimInsuranceNature, third_party_amo?: bool, third_party_amc?: bool, forced_amc_total_cents?: int|null, coverage?: string|\Ophelix\Resources\Coverage, practice_situation?: string|\Ophelix\Resources\PracticeSituation, replacement_session?: string|null, context?: array{maternity_date?: string, work_accident_date?: string, work_accident_number?: string, work_accident_key?: string, work_accident_organism?: string, work_accident_support?: 'at_sheet'|'attestation'|'letter'|'statement', military_coverage_amount_cents?: int, common_law_accident?: bool, common_law_accident_date?: string, care_pathway?: 'excluded'|'emergency'|'treating_doctor'|'new_treating_doctor'|'substitute'|'recent_generalist'|'underserved_area'|'away_from_home'|'direct_access'|'outside_direct_access'|'referred_by_treating'|'referred_by_other'|'not_respected', treating_doctor_declared?: 'yes'|'no'|'unknown', referring_doctor_last_name?: string, referring_doctor_first_name?: string, treatment_series?: bool, sick_leave_days?: int, sick_leave_end_date?: string, free_care_amount_cents?: int, forced_tables?: list<string>, specific_attestation?: 'c2s'|'leaving_c2s'|'attack_victim'|null, forced_amo_service?: array{code?: string, valid_from?: string, valid_until?: string}|null, maternity_end_forced?: bool|null, anonymization_context?: 'emergency_contraception'|'thc_experiment'|'condoms'|'sexual_health'|'fictive_beneficiary'|null, anonymized?: bool|null, rights_proof?: 'none'|'attestation'|'social_security_card'|null, rights_proof_origin?: string|null, rights_label?: string|null, prescription_absence?: 'split_payment'|'prior_agreement'|null, sncf_doctor?: bool|null}, complementary?: array{patient_file?: bool, waived?: bool, coordinated_third_party?: bool, attestation?: array{issuer?: 'amo'|'amc', mutual_number?: string, amc_number?: string, convention_type?: string, secondary_criterion?: string, contract?: string, insured_identifier?: string, valid_from?: string, valid_until?: string}|null, reference_date?: 'execution'|'prescription'|'invoice'|null, forced_period?: array{valid_from?: string|null, valid_until?: string|null}|null, convention?: string|null, directory_choice?: int|null, amc_domain?: string|null, amc_formula?: array{number?: string, parameters?: list<array{id: int, value: int|float}>}|null, coverage_response?: array{reference?: string, lines?: list<array{code: string, amount_cents: int}>, amount_cents?: int}|null}|null, valid_until?: string, lines?: list<array{nomenclature: 'ngap'|'ccam'|'lpp'|'biology'|'medication'|\Ophelix\Enums\ClaimLineNomenclature, code: string, service_date?: string, quantity?: int, coefficient?: int|float, modifiers?: list<string>, unit_price_cents?: int|null, prescriber?: array{identifier?: string, key?: string, specialty_code?: string, prescribed_on?: string, exercise_condition?: 'liberal'|'salaried'|'volunteer', rpps?: string, rpps_key?: string, structure_number?: string, origin?: 'treating_doctor'|'correspondent'|'other_pathway'|'outside_pathway'|'adapted_renewal'|'identical_renewal', sncf_doctor?: bool}|null, no_prescription?: bool|null, executor?: array{identifier?: string, key?: string, specialty_code?: string, price_zone_code?: string, convention_code?: string, fund_code?: string, tariff_contract?: 'OPTAM'|'OPTAM-ACO'|'Aucun', exercise_condition?: 'liberal'|'salaried'|'volunteer', rpps?: string, rpps_key?: string, structure_number?: string, practitioner?: string|\Ophelix\Resources\Practitioner, practice_situation?: string|\Ophelix\Resources\PracticeSituation}|null, execution_place?: 'practice'|'home'|null, facility_identifier?: string|null, documentary_extension?: string|null, mandatory_child_exam?: bool|null, child_exam_tariff?: 'revalued'|'overrun'|null, child_exam_treating_doctor?: bool|null, ccam?: array{activity?: string, phase?: string, association?: string, regrouping_code?: string, exceptional_refund?: bool, teeth?: list<string>, charge_supplement?: bool}|null, technical_package?: array{discipline?: string, treatment_mode?: string, device_id?: string, installation_date?: string, power?: string, zone?: string, exam_number?: string}|null, prior_agreement?: array{response?: 'no_answer'|'favorable'|'emergency'|'not_required', sent_on?: string, identifier?: string}|null, forced_rules?: list<string>|null, forced_amo_amount_cents?: int|null, forced_amc_amount_cents?: int|null, forced_base_cents?: int|null, forced_unit_price_cents?: int|null, amc_formula?: array{number?: string, parameters?: list<array{id: int, value: int|float}>}|null, forced_rate?: int|null, surcharge?: 'night'|'holiday'|'emergency'|null, care_session?: int|null, grouped_count?: int|null, mileage_reduction_rate?: int|null, ald_related?: bool|null, ebd_related?: bool|null, expense_qualifier?: 'authorized_overrun'|'authorized_overrun_direct_agreement'|'direct_agreement'|'patient_request'|'unprescribed_travel'|'free'|'free_care_agreement'|'not_reimbursed'|null, exemption_reason?: 'exempting_treatment'|'newborn_care'|'prevention_care'|'none'|null, medicine?: array{cip?: string, prescribed_cip?: string, quantity?: int, pack_price_cents?: int, adjusted_price_cents?: int, liability_price_cents?: int, units_per_pack?: int, substitutable?: bool, indicator?: 'not_generic'|'generic'|'reference'|'reference_with_liability_price'|'generic_with_liability_price', prescription_mode?: string, prescription_mode_label?: string, unpacked?: bool, packs_used?: int, substitution?: 'refused'|'emergency', packaging?: 'standard'|'large', specific?: bool, lots?: list<array{number?: string, quantity?: int, unpacked?: bool, serial_number?: string}>}|null, lpp?: array{items?: list<array{code?: string, type?: 'purchase'|'maintenance'|'rental'|'shipping'|'repair'|'service'|'delivery', starts_on?: string, ends_on?: string, public_unit_price_cents?: int, tariff_cents?: int, billed_amount_cents?: int, units?: int, sale_limit_cents?: int}>}|null, biology?: array{codes?: list<array{code: string, order?: int}>}|null}>, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Quote
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\Quote
    {
        return $this->request('post', '/v1/quotes', $params, $opts, \Ophelix\Resources\Quote::class);
    }

    /**
     * Lire un devis.
     *
     * `GET /v1/quotes/{quote}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Quote
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $quote, array $params = [], array $opts = []): \Ophelix\Resources\Quote
    {
        return $this->request('get', $this->buildPath('/v1/quotes/%s', $quote), $params, $opts, \Ophelix\Resources\Quote::class);
    }

    /**
     * Modifier un brouillon de devis.
     *
     * `lines`, quand il est donné, remplace toutes les lignes. Les parts se réestiment.
     *
     * `PATCH /v1/quotes/{quote}`
     *
     * @param array{insurance_nature?: 'sickness'|'maternity'|'work_accident'|'free_medical_care'|\Ophelix\Enums\ClaimInsuranceNature, third_party_amo?: bool, third_party_amc?: bool, forced_amc_total_cents?: int|null, coverage?: string|\Ophelix\Resources\Coverage, practice_situation?: string|\Ophelix\Resources\PracticeSituation, replacement_session?: string|null, context?: array{maternity_date?: string, work_accident_date?: string, work_accident_number?: string, work_accident_key?: string, work_accident_organism?: string, work_accident_support?: 'at_sheet'|'attestation'|'letter'|'statement', military_coverage_amount_cents?: int, common_law_accident?: bool, common_law_accident_date?: string, care_pathway?: 'excluded'|'emergency'|'treating_doctor'|'new_treating_doctor'|'substitute'|'recent_generalist'|'underserved_area'|'away_from_home'|'direct_access'|'outside_direct_access'|'referred_by_treating'|'referred_by_other'|'not_respected', treating_doctor_declared?: 'yes'|'no'|'unknown', referring_doctor_last_name?: string, referring_doctor_first_name?: string, treatment_series?: bool, sick_leave_days?: int, sick_leave_end_date?: string, free_care_amount_cents?: int, forced_tables?: list<string>, specific_attestation?: 'c2s'|'leaving_c2s'|'attack_victim'|null, forced_amo_service?: array{code?: string, valid_from?: string, valid_until?: string}|null, maternity_end_forced?: bool|null, anonymization_context?: 'emergency_contraception'|'thc_experiment'|'condoms'|'sexual_health'|'fictive_beneficiary'|null, anonymized?: bool|null, rights_proof?: 'none'|'attestation'|'social_security_card'|null, rights_proof_origin?: string|null, rights_label?: string|null, prescription_absence?: 'split_payment'|'prior_agreement'|null, sncf_doctor?: bool|null}, complementary?: array{patient_file?: bool, waived?: bool, coordinated_third_party?: bool, attestation?: array{issuer?: 'amo'|'amc', mutual_number?: string, amc_number?: string, convention_type?: string, secondary_criterion?: string, contract?: string, insured_identifier?: string, valid_from?: string, valid_until?: string}|null, reference_date?: 'execution'|'prescription'|'invoice'|null, forced_period?: array{valid_from?: string|null, valid_until?: string|null}|null, convention?: string|null, directory_choice?: int|null, amc_domain?: string|null, amc_formula?: array{number?: string, parameters?: list<array{id: int, value: int|float}>}|null, coverage_response?: array{reference?: string, lines?: list<array{code: string, amount_cents: int}>, amount_cents?: int}|null}|null, valid_until?: string, lines?: list<array{nomenclature: 'ngap'|'ccam'|'lpp'|'biology'|'medication'|\Ophelix\Enums\ClaimLineNomenclature, code: string, service_date?: string, quantity?: int, coefficient?: int|float, modifiers?: list<string>, unit_price_cents?: int|null, prescriber?: array{identifier?: string, key?: string, specialty_code?: string, prescribed_on?: string, exercise_condition?: 'liberal'|'salaried'|'volunteer', rpps?: string, rpps_key?: string, structure_number?: string, origin?: 'treating_doctor'|'correspondent'|'other_pathway'|'outside_pathway'|'adapted_renewal'|'identical_renewal', sncf_doctor?: bool}|null, no_prescription?: bool|null, executor?: array{identifier?: string, key?: string, specialty_code?: string, price_zone_code?: string, convention_code?: string, fund_code?: string, tariff_contract?: 'OPTAM'|'OPTAM-ACO'|'Aucun', exercise_condition?: 'liberal'|'salaried'|'volunteer', rpps?: string, rpps_key?: string, structure_number?: string, practitioner?: string|\Ophelix\Resources\Practitioner, practice_situation?: string|\Ophelix\Resources\PracticeSituation}|null, execution_place?: 'practice'|'home'|null, facility_identifier?: string|null, documentary_extension?: string|null, mandatory_child_exam?: bool|null, child_exam_tariff?: 'revalued'|'overrun'|null, child_exam_treating_doctor?: bool|null, ccam?: array{activity?: string, phase?: string, association?: string, regrouping_code?: string, exceptional_refund?: bool, teeth?: list<string>, charge_supplement?: bool}|null, technical_package?: array{discipline?: string, treatment_mode?: string, device_id?: string, installation_date?: string, power?: string, zone?: string, exam_number?: string}|null, prior_agreement?: array{response?: 'no_answer'|'favorable'|'emergency'|'not_required', sent_on?: string, identifier?: string}|null, forced_rules?: list<string>|null, forced_amo_amount_cents?: int|null, forced_amc_amount_cents?: int|null, forced_base_cents?: int|null, forced_unit_price_cents?: int|null, amc_formula?: array{number?: string, parameters?: list<array{id: int, value: int|float}>}|null, forced_rate?: int|null, surcharge?: 'night'|'holiday'|'emergency'|null, care_session?: int|null, grouped_count?: int|null, mileage_reduction_rate?: int|null, ald_related?: bool|null, ebd_related?: bool|null, expense_qualifier?: 'authorized_overrun'|'authorized_overrun_direct_agreement'|'direct_agreement'|'patient_request'|'unprescribed_travel'|'free'|'free_care_agreement'|'not_reimbursed'|null, exemption_reason?: 'exempting_treatment'|'newborn_care'|'prevention_care'|'none'|null, medicine?: array{cip?: string, prescribed_cip?: string, quantity?: int, pack_price_cents?: int, adjusted_price_cents?: int, liability_price_cents?: int, units_per_pack?: int, substitutable?: bool, indicator?: 'not_generic'|'generic'|'reference'|'reference_with_liability_price'|'generic_with_liability_price', prescription_mode?: string, prescription_mode_label?: string, unpacked?: bool, packs_used?: int, substitution?: 'refused'|'emergency', packaging?: 'standard'|'large', specific?: bool, lots?: list<array{number?: string, quantity?: int, unpacked?: bool, serial_number?: string}>}|null, lpp?: array{items?: list<array{code?: string, type?: 'purchase'|'maintenance'|'rental'|'shipping'|'repair'|'service'|'delivery', starts_on?: string, ends_on?: string, public_unit_price_cents?: int, tariff_cents?: int, billed_amount_cents?: int, units?: int, sale_limit_cents?: int}>}|null, biology?: array{codes?: list<array{code: string, order?: int}>}|null}>, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Quote
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function update(string $quote, array $params = [], array $opts = []): \Ophelix\Resources\Quote
    {
        return $this->request('patch', $this->buildPath('/v1/quotes/%s', $quote), $params, $opts, \Ophelix\Resources\Quote::class);
    }

    /**
     * Remettre un devis au patient.
     *
     * Les parts s'estiment une dernière fois, puis le devis ne se modifie plus.
     *
     * `POST /v1/quotes/{quote}/finalize`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Quote
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function finalize(string $quote, array $params = [], array $opts = []): \Ophelix\Resources\Quote
    {
        return $this->request('post', $this->buildPath('/v1/quotes/%s/finalize', $quote), $params, $opts, \Ophelix\Resources\Quote::class);
    }

    /**
     * Le patient accepte le devis.
     *
     * Passé `valid_until`, le devis expire et répond 409.
     *
     * `POST /v1/quotes/{quote}/accept`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Quote
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function accept(string $quote, array $params = [], array $opts = []): \Ophelix\Resources\Quote
    {
        return $this->request('post', $this->buildPath('/v1/quotes/%s/accept', $quote), $params, $opts, \Ophelix\Resources\Quote::class);
    }

    /**
     * Le patient refuse le devis.
     *
     * `POST /v1/quotes/{quote}/decline`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Quote
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function decline(string $quote, array $params = [], array $opts = []): \Ophelix\Resources\Quote
    {
        return $this->request('post', $this->buildPath('/v1/quotes/%s/decline', $quote), $params, $opts, \Ophelix\Resources\Quote::class);
    }

    /**
     * Annuler un devis.
     *
     * `POST /v1/quotes/{quote}/cancel`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Quote
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function cancel(string $quote, array $params = [], array $opts = []): \Ophelix\Resources\Quote
    {
        return $this->request('post', $this->buildPath('/v1/quotes/%s/cancel', $quote), $params, $opts, \Ophelix\Resources\Quote::class);
    }

    /**
     * Facturer un devis accepté.
     *
     * Ouvre la facture en brouillon, avec les lignes du devis à la date des soins et l'entente
     * préalable du devis sur chaque ligne. Rend la facture.
     *
     * `POST /v1/quotes/{quote}/invoice`
     *
     * @param array{service_date?: string, coverage?: string|\Ophelix\Resources\Coverage} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function invoice(string $quote, array $params = [], array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('post', $this->buildPath('/v1/quotes/%s/invoice', $quote), $params, $opts, \Ophelix\Resources\Claim::class);
    }
}
