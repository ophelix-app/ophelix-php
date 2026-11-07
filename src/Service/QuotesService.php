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
     * @param array{practitioner: string|\Ophelix\Resources\Practitioner, patient: string|\Ophelix\Resources\Patient, insurance_nature?: 'sickness'|'maternity'|'work_accident'|'free_medical_care'|\Ophelix\Enums\ClaimInsuranceNature, third_party_amo?: bool, third_party_amc?: bool, coverage?: string|\Ophelix\Resources\Coverage, practice_situation?: string|\Ophelix\Resources\PracticeSituation, context?: array{maternity_date?: string, work_accident_date?: string, work_accident_number?: string, common_law_accident?: bool, common_law_accident_date?: string, care_pathway?: 'excluded'|'emergency'|'treating_doctor'|'new_treating_doctor'|'substitute'|'recent_generalist'|'underserved_area'|'away_from_home'|'direct_access'|'outside_direct_access'|'referred_by_treating'|'referred_by_other'|'not_respected', treating_doctor_declared?: 'yes'|'no'|'unknown', referring_doctor_last_name?: string, referring_doctor_first_name?: string, treatment_series?: bool, sick_leave_days?: int, sick_leave_end_date?: string}, complementary?: array{convention?: string|null, coverage_response?: array{reference?: string, lines?: list<array{code?: string, amount_cents?: int}>, amount_cents?: int}}, valid_until?: string, lines?: list<array{nomenclature: 'ngap'|'ccam'|'lpp'|'biology'|'medication'|\Ophelix\Enums\ClaimLineNomenclature, code: string, service_date?: string, quantity?: int, coefficient?: int|float, modifiers?: list<string>, unit_price_cents?: int|null, prescriber?: array{identifier?: string, key?: string, specialty_code?: string, prescribed_on?: string, exercise_condition?: 'liberal'|'salaried'|'volunteer', rpps?: string, rpps_key?: string, structure_number?: string, origin?: 'treating_doctor'|'correspondent'|'other_pathway'|'outside_pathway'|'adapted_renewal'|'identical_renewal', sncf_doctor?: bool}, execution_place?: 'practice'|'home'|null, facility_identifier?: string|null, documentary_extension?: string|null, mandatory_child_exam?: bool|null, technical_package?: array{discipline?: string, treatment_mode?: string, device_id?: string, installation_date?: string, power?: string, zone?: string, exam_number?: string}, prior_agreement?: array{response?: 'no_answer'|'favorable'|'emergency'|'not_required', sent_on?: string, identifier?: string}}>} $params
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
     * @param array{insurance_nature?: 'sickness'|'maternity'|'work_accident'|'free_medical_care'|\Ophelix\Enums\ClaimInsuranceNature, third_party_amo?: bool, third_party_amc?: bool, coverage?: string|\Ophelix\Resources\Coverage, practice_situation?: string|\Ophelix\Resources\PracticeSituation, context?: array{maternity_date?: string, work_accident_date?: string, work_accident_number?: string, common_law_accident?: bool, common_law_accident_date?: string, care_pathway?: 'excluded'|'emergency'|'treating_doctor'|'new_treating_doctor'|'substitute'|'recent_generalist'|'underserved_area'|'away_from_home'|'direct_access'|'outside_direct_access'|'referred_by_treating'|'referred_by_other'|'not_respected', treating_doctor_declared?: 'yes'|'no'|'unknown', referring_doctor_last_name?: string, referring_doctor_first_name?: string, treatment_series?: bool, sick_leave_days?: int, sick_leave_end_date?: string}, complementary?: array{convention?: string|null, coverage_response?: array{reference?: string, lines?: list<array{code?: string, amount_cents?: int}>, amount_cents?: int}}, valid_until?: string, lines?: list<array{nomenclature: 'ngap'|'ccam'|'lpp'|'biology'|'medication'|\Ophelix\Enums\ClaimLineNomenclature, code: string, service_date?: string, quantity?: int, coefficient?: int|float, modifiers?: list<string>, unit_price_cents?: int|null, prescriber?: array{identifier?: string, key?: string, specialty_code?: string, prescribed_on?: string, exercise_condition?: 'liberal'|'salaried'|'volunteer', rpps?: string, rpps_key?: string, structure_number?: string, origin?: 'treating_doctor'|'correspondent'|'other_pathway'|'outside_pathway'|'adapted_renewal'|'identical_renewal', sncf_doctor?: bool}, execution_place?: 'practice'|'home'|null, facility_identifier?: string|null, documentary_extension?: string|null, mandatory_child_exam?: bool|null, technical_package?: array{discipline?: string, treatment_mode?: string, device_id?: string, installation_date?: string, power?: string, zone?: string, exam_number?: string}, prior_agreement?: array{response?: 'no_answer'|'favorable'|'emergency'|'not_required', sent_on?: string, identifier?: string}}>} $params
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
