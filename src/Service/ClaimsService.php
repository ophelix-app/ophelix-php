<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;
use Ophelix\Internal\Requestor;

/**
 * Les routes `claims` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class ClaimsService extends AbstractService
{
    public readonly \Ophelix\Service\Claims\LinesService $lines;

    public function __construct(Requestor $requestor)
    {
        parent::__construct($requestor);
        $this->lines = new \Ophelix\Service\Claims\LinesService($requestor);
    }

    /**
     * Lister les factures.
     *
     * Chaque facture rendue laisse une trace dans le journal d'audit.
     *
     * `GET /v1/claims`
     *
     * @param array{status?: 'draft'|'ready'|'secured'|'batched'|'transmitted'|'acknowledged'|'paid'|'partially_paid'|'adjusted'|'rejected'|'flagged'|'canceled'|'reissued'|\Ophelix\Enums\ClaimStatus, patient?: string|\Ophelix\Resources\Patient, practitioner?: string|\Ophelix\Resources\Practitioner, mode?: 'secured'|'degraded'|'sesam_sans_vitale'|\Ophelix\Enums\ClaimMode, batch?: string|\Ophelix\Resources\Batch, fund?: string, number?: string, replaces?: string, 'created[gte]'?: int, 'created[lte]'?: int, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Claim>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/claims', $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Ouvrir un brouillon de facture.
     *
     * Un brouillon s'enregistre même incomplet. `validate` dit ce qui manque.
     *
     * `POST /v1/claims`
     *
     * @param array{practitioner: string|\Ophelix\Resources\Practitioner, patient: string|\Ophelix\Resources\Patient, kind?: 'fse'|'dre'|\Ophelix\Enums\ClaimKind, mode?: 'secured'|'degraded'|'sesam_sans_vitale'|\Ophelix\Enums\ClaimMode, insurance_nature?: 'sickness'|'maternity'|'work_accident'|'free_medical_care'|\Ophelix\Enums\ClaimInsuranceNature, third_party_amo?: bool, third_party_amc?: bool, coverage?: string|\Ophelix\Resources\Coverage, practice_situation?: string|\Ophelix\Resources\PracticeSituation, context?: array{maternity_date?: string, work_accident_date?: string, work_accident_number?: string, common_law_accident?: bool, common_law_accident_date?: string, care_pathway?: 'excluded'|'emergency'|'treating_doctor'|'new_treating_doctor'|'substitute'|'recent_generalist'|'underserved_area'|'away_from_home'|'direct_access'|'outside_direct_access'|'referred_by_treating'|'referred_by_other'|'not_respected', treating_doctor_declared?: 'yes'|'no'|'unknown', referring_doctor_last_name?: string, referring_doctor_first_name?: string, treatment_series?: bool, sick_leave_days?: int, sick_leave_end_date?: string}, complementary?: array{convention?: string|null, coverage_response?: array{reference?: string, lines?: list<array{code?: string, amount_cents?: int}>, amount_cents?: int}}, lines?: list<array{nomenclature: 'ngap'|'ccam'|'lpp'|'biology'|'medication'|\Ophelix\Enums\ClaimLineNomenclature, code: string, service_date: string, quantity?: int, coefficient?: int|float, modifiers?: list<string>, unit_price_cents?: int|null, prescriber?: array{identifier?: string, key?: string, specialty_code?: string, prescribed_on?: string, exercise_condition?: 'liberal'|'salaried'|'volunteer', rpps?: string, rpps_key?: string, structure_number?: string, origin?: 'treating_doctor'|'correspondent'|'other_pathway'|'outside_pathway'|'adapted_renewal'|'identical_renewal', sncf_doctor?: bool}, execution_place?: 'practice'|'home'|null, facility_identifier?: string|null, documentary_extension?: string|null, mandatory_child_exam?: bool|null, technical_package?: array{discipline?: string, treatment_mode?: string, device_id?: string, installation_date?: string, power?: string, zone?: string, exam_number?: string}, prior_agreement?: array{response?: 'no_answer'|'favorable'|'emergency'|'not_required', sent_on?: string, identifier?: string}}>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('post', '/v1/claims', $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Lire une facture.
     *
     * `GET /v1/claims/{claim}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('get', $this->buildPath('/v1/claims/%s', $claim), $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Modifier un brouillon.
     *
     * Change le contexte de facturation et retarife. Seul un brouillon se modifie.
     *
     * `PATCH /v1/claims/{claim}`
     *
     * @param array{kind?: 'fse'|'dre'|\Ophelix\Enums\ClaimKind, mode?: 'secured'|'degraded'|'sesam_sans_vitale'|\Ophelix\Enums\ClaimMode, insurance_nature?: 'sickness'|'maternity'|'work_accident'|'free_medical_care'|\Ophelix\Enums\ClaimInsuranceNature, third_party_amo?: bool, third_party_amc?: bool, coverage?: string|\Ophelix\Resources\Coverage, practice_situation?: string|\Ophelix\Resources\PracticeSituation, context?: array{maternity_date?: string, work_accident_date?: string, work_accident_number?: string, common_law_accident?: bool, common_law_accident_date?: string, care_pathway?: 'excluded'|'emergency'|'treating_doctor'|'new_treating_doctor'|'substitute'|'recent_generalist'|'underserved_area'|'away_from_home'|'direct_access'|'outside_direct_access'|'referred_by_treating'|'referred_by_other'|'not_respected', treating_doctor_declared?: 'yes'|'no'|'unknown', referring_doctor_last_name?: string, referring_doctor_first_name?: string, treatment_series?: bool, sick_leave_days?: int, sick_leave_end_date?: string}, complementary?: array{convention?: string|null, coverage_response?: array{reference?: string, lines?: list<array{code?: string, amount_cents?: int}>, amount_cents?: int}}} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function update(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('patch', $this->buildPath('/v1/claims/%s', $claim), $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Valider une facture à blanc.
     *
     * Rend toutes les règles enfreintes d'un coup, avec la ligne visée, et les alertes à part. Chaque
     * constat cite l'identifiant de sa règle. Rien ne change.
     *
     * `POST /v1/claims/{claim}/validate`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ClaimValidation
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function validate(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\ClaimValidation
    {
        return $this->request('post', $this->buildPath('/v1/claims/%s/validate', $claim), $params, $opts, \Ophelix\Resources\ClaimValidation::class);
    }

    /**
     * Passer une facture à prêt.
     *
     * Un brouillon invalide répond 422 `claim_invalid`, avec les mêmes `violations` que `validate`.
     *
     * `POST /v1/claims/{claim}/finalize`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function finalize(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('post', $this->buildPath('/v1/claims/%s/finalize', $claim), $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Sécuriser une facture.
     *
     * En mode test, le simulateur signe. Le moteur réel n'est pas encore raccordé : 503.
     *
     * `POST /v1/claims/{claim}/secure`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function secure(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('post', $this->buildPath('/v1/claims/%s/secure', $claim), $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Annuler une facture.
     *
     * Possible jusqu'à la sécurisation. Une facture mise en lot ne s'annule plus.
     *
     * `POST /v1/claims/{claim}/cancel`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function cancel(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('post', $this->buildPath('/v1/claims/%s/cancel', $claim), $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Corriger et réémettre une facture rejetée.
     *
     * Copie la facture rejetée en brouillon lié à l'original (`replaces`), avec ses prestations et son
     * contexte. `editable` dit ce que les rejets laissent corriger. La copie se valide et se signe
     * comme une facture neuve, avec un nouveau numéro ; signée, elle remplace l'original, qui passe à
     * `reissued`.
     *
     * `POST /v1/claims/{claim}/reissue`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function reissue(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('post', $this->buildPath('/v1/claims/%s/reissue', $claim), $params, $opts, \Ophelix\Resources\Claim::class);
    }
}
