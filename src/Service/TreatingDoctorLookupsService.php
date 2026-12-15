<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `treatingDoctorLookups` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class TreatingDoctorLookupsService extends AbstractService
{
    /**
     * Lire une consultation du médecin traitant.
     *
     * Le résultat, et la trace de l'échange avec le service : la requête envoyée, la réponse reçue,
     * l'erreur rendue s'il y en a une.
     *
     * `GET /v1/treating_doctor_lookups/{treatingDoctorLookup}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\TreatingDoctorLookup
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $treatingDoctorLookup, array $params = [], array $opts = []): \Ophelix\Resources\TreatingDoctorLookup
    {
        return $this->request('get', $this->buildPath('/v1/treating_doctor_lookups/%s', $treatingDoctorLookup), $params, $opts, \Ophelix\Resources\TreatingDoctorLookup::class);
    }

    /**
     * Consulter le médecin traitant d'un patient.
     *
     * Interroge le service de l'Assurance Maladie qui dit le médecin traitant déclaré d'un
     * bénéficiaire, depuis la carte Vitale lue, un patient connu ou un bénéficiaire saisi. Le service
     * peut n'en connaître aucun : `found` vaut alors `false`. Une erreur du service répond
     * `treating_doctor_fault` et cite la consultation, qui garde son détail.
     *
     * `POST /v1/treating_doctor_lookups`
     *
     * @param array{card?: string, beneficiary_rank?: int, patient?: string|\Ophelix\Resources\Patient, beneficiary?: array{nir?: string, birth_date?: string, rank?: int}, regime_code?: string, fund_code?: string, center_code?: string, imti?: array{scenario?: 'imti_found'|'imti_found_adeli'|'imti_not_found'|'imti_regime_not_open'|'imti_unknown_insured'|'imti_cps_removed'|'imti_vitale_swapped'|'imti_vitale_removed', response?: string}, prompt?: bool} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\TreatingDoctorLookup
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params = [], array $opts = []): \Ophelix\Resources\TreatingDoctorLookup
    {
        return $this->request('post', '/v1/treating_doctor_lookups', $params, $opts, \Ophelix\Resources\TreatingDoctorLookup::class);
    }
}
