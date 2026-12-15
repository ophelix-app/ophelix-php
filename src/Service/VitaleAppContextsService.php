<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `vitaleAppContexts` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class VitaleAppContextsService extends AbstractService
{
    /**
     * Lire un contexte de l'appli carte Vitale.
     *
     * `GET /v1/vitale_app_contexts/{vitaleAppContext}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\VitaleAppContext
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $vitaleAppContext, array $params = [], array $opts = []): \Ophelix\Resources\VitaleAppContext
    {
        return $this->request('get', $this->buildPath('/v1/vitale_app_contexts/%s', $vitaleAppContext), $params, $opts, \Ophelix\Resources\VitaleAppContext::class);
    }

    /**
     * Détruire un contexte de l'appli carte Vitale.
     *
     * Demande au service la destruction du contexte. Ophelix la demande aussi d'office quand le
     * patient présente un autre support. Quoi que le service réponde, le contexte ne sert plus :
     * `destruction` dit sa réponse, à montrer au praticien.
     *
     * `DELETE /v1/vitale_app_contexts/{vitaleAppContext}`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\VitaleAppContext
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function delete(string $vitaleAppContext, array $params = [], array $opts = []): \Ophelix\Resources\VitaleAppContext
    {
        return $this->request('delete', $this->buildPath('/v1/vitale_app_contexts/%s', $vitaleAppContext), $params, $opts, \Ophelix\Resources\VitaleAppContext::class);
    }

    /**
     * Authentifier l'appli carte Vitale.
     *
     * Demande au service l'authentification de l'utilisateur de l'appli, que le poste a lue par QR
     * code ou sans contact, et rend le contexte créé : les bénéficiaires inscrits, à montrer dans
     * l'ordre rendu, et la fin de validité. Le bénéficiaire se choisit ensuite par `POST
     * /v1/coverages` (`source: vitale_app`, `vitale_app_context`, `beneficiary_rank`), qui appelle
     * ADRi. Une erreur du service rend `vitale_app_failed`, avec ce qu'il a dit sous `fault` et, quand
     * le service a répondu, la trace de l'échange sous `vitale_app_call`.
     *
     * `POST /v1/vitale_app_contexts`
     *
     * @param array{card?: string, proximity?: array{mode?: 'qr_code'|'nfc', data?: string}, prompt?: bool} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\VitaleAppContext
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params = [], array $opts = []): \Ophelix\Resources\VitaleAppContext
    {
        return $this->request('post', '/v1/vitale_app_contexts', $params, $opts, \Ophelix\Resources\VitaleAppContext::class);
    }

    /**
     * Redemander un contexte de l'appli carte Vitale.
     *
     * Redemande au service un contexte déjà obtenu, encore valable : après une perte sur le poste, ou
     * pour finir sur un autre poste. Un contexte périmé ou détruit rend `vitale_app_context_expired` :
     * authentifiez de nouveau l'appli.
     *
     * `POST /v1/vitale_app_contexts/{vitaleAppContext}/restore`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\VitaleAppContext
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function restore(string $vitaleAppContext, array $params = [], array $opts = []): \Ophelix\Resources\VitaleAppContext
    {
        return $this->request('post', $this->buildPath('/v1/vitale_app_contexts/%s/restore', $vitaleAppContext), $params, $opts, \Ophelix\Resources\VitaleAppContext::class);
    }
}
