<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `coverages` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class CoveragesService extends AbstractService
{
    /**
     * Lire une lecture de droits.
     *
     * `GET /v1/coverages/{coverage}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Coverage
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $coverage, array $params = [], array $opts = []): \Ophelix\Resources\Coverage
    {
        return $this->request('get', $this->buildPath('/v1/coverages/%s', $coverage), $params, $opts, \Ophelix\Resources\Coverage::class);
    }

    /**
     * Lire les droits d'un patient.
     *
     * Chaque lecture crée une nouvelle Coverage, et le patient s'il est nouveau. Une Coverage ne se
     * modifie jamais. `source: manual` saisit les droits en mode dégradé.
     *
     * `POST /v1/coverages`
     *
     * @param array{card?: string, vitale_app_context?: string|\Ophelix\Resources\VitaleAppContext, beneficiary_rank?: int, practitioner?: string|\Ophelix\Resources\Practitioner, patient?: string|\Ophelix\Resources\Patient, beneficiary?: array{nir?: string, first_name?: string, last_name?: string, birth_date?: string, rank?: int, quality?: 'insured'|'spouse'|'child'|'other'|\Ophelix\Enums\PatientQuality, insured_first_name?: string|null, insured_last_name?: string|null}, reference_date?: string, adri?: array{scenario?: 'adri_open'|'adri_ald'|'adri_ald_2'|'adri_full_cover'|'adri_maternity'|'adri_local_regime'|'adri_agricultural_local_regime'|'adri_other_organism'|'adri_c2s'|'adri_leaving_c2s'|'adri_state_medical_aid'|'adri_c2s_by_amc'|'adri_solidarity_fund'|'adri_work_accidents'|'adri_no_amo_rights'|'adri_unknown_service'|'adri_unknown_ald'|'adri_separate_management'|'adri_fault'|'adri_opposed'|'adri_cps_removed', response?: string}, rights?: 'open'|'closed'|\Ophelix\Enums\CoverageRights, regime_code?: string, fund_code?: string, center_code?: string, exemptions?: list<string>, coverage_code?: string, complementary?: array{management?: 'single'|'separate'|\Ophelix\Enums\ComplementaryManagement, organization?: string, contract?: string, processing_indicator?: string, convention_type?: string, secondary_criterion?: string, valid_from?: string, valid_until?: string}|null, valid_from?: string, valid_until?: string, attested_situation?: 'state_medical_aid'|'c2s'|'leaving_c2s'|'passing_migrant'|'attack_victim'|\Ophelix\Enums\AttestedSituation|null, alsace_moselle?: bool|null, prompt?: bool, source: 'vitale_card'|'vitale_app'|'adri'|'manual'|\Ophelix\Enums\CoverageSource} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Coverage
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\Coverage
    {
        return $this->request('post', '/v1/coverages', $params, $opts, \Ophelix\Resources\Coverage::class);
    }
}
