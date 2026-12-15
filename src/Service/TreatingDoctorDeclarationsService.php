<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `treatingDoctorDeclarations` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class TreatingDoctorDeclarationsService extends AbstractService
{
    /**
     * Lire une déclaration de médecin traitant.
     *
     * L'accusé de réception, et la trace de l'échange avec le service : la requête envoyée, la réponse
     * reçue, l'erreur rendue s'il y en a une.
     *
     * `GET /v1/treating_doctor_declarations/{treatingDoctorDeclaration}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\TreatingDoctorDeclaration
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $treatingDoctorDeclaration, array $params = [], array $opts = []): \Ophelix\Resources\TreatingDoctorDeclaration
    {
        return $this->request('get', $this->buildPath('/v1/treating_doctor_declarations/%s', $treatingDoctorDeclaration), $params, $opts, \Ophelix\Resources\TreatingDoctorDeclaration::class);
    }

    /**
     * Déclarer le médecin traitant.
     *
     * Transmet à l'Assurance Maladie la déclaration du praticien de la CPS comme médecin traitant du
     * bénéficiaire choisi sur la carte Vitale lue, ou dans le contexte encore valable de l'appli carte
     * Vitale. Le praticien confirme d'abord, par deux gestes distincts, avoir informé le patient et
     * accepter : `patient_informed` et `practitioner_accepted`. Un bénéficiaire ne se déclare qu'une
     * fois par jour. L'accusé de réception se garde et se relit, pour être imprimé et remis au
     * patient.
     *
     * `POST /v1/treating_doctor_declarations`
     *
     * @param array{card?: string, vitale_app_context?: string|\Ophelix\Resources\VitaleAppContext, beneficiary_rank?: int, patient?: string|\Ophelix\Resources\Patient, beneficiary?: string, regime_code?: string, fund_code?: string, center_code?: string, patient_informed: 'yes'|'on'|'1'|'1'|'true'|'true', practitioner_accepted: 'yes'|'on'|'1'|'1'|'true'|'true', dmti?: array{scenario?: 'dmti_accepted'|'dmti_already_declared'|'dmti_unknown_insured'|'dmti_cps_removed'|'dmti_vitale_swapped', response?: string}, prompt?: bool} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\TreatingDoctorDeclaration
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\TreatingDoctorDeclaration
    {
        return $this->request('post', '/v1/treating_doctor_declarations', $params, $opts, \Ophelix\Resources\TreatingDoctorDeclaration::class);
    }
}
