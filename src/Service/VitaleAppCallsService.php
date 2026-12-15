<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `vitaleAppCalls` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class VitaleAppCallsService extends AbstractService
{
    /**
     * Lire un échange avec le service de l'appli carte Vitale.
     *
     * La trace d'un appel au service de l'appli carte Vitale : l'opération, la requête envoyée et la
     * réponse reçue, l'erreur rendue s'il y en a une, le contexte et la facture qu'il concerne. Une
     * erreur `vitale_app_failed` ou `vitale_app_signature_limit` cite l'échange sous
     * `vitale_app_call`.
     *
     * `GET /v1/vitale_app_calls/{vitaleAppCall}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\VitaleAppCall
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $vitaleAppCall, array $params = [], array $opts = []): \Ophelix\Resources\VitaleAppCall
    {
        return $this->request('get', $this->buildPath('/v1/vitale_app_calls/%s', $vitaleAppCall), $params, $opts, \Ophelix\Resources\VitaleAppCall::class);
    }
}
