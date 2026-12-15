<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `adriCalls` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class AdriCallsService extends AbstractService
{
    /**
     * Lire un appel à ADRi.
     *
     * La trace d'un appel au service de consultation des droits en ligne : la requête envoyée, la
     * réponse reçue, l'erreur rendue s'il y en a une, et la couverture qui en est née. Une erreur
     * `adri_fault` ou `adri_response_unusable` cite l'appel sous `adri_call`.
     *
     * `GET /v1/adri_calls/{adriCall}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\AdriCall
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $adriCall, array $params = [], array $opts = []): \Ophelix\Resources\AdriCall
    {
        return $this->request('get', $this->buildPath('/v1/adri_calls/%s', $adriCall), $params, $opts, \Ophelix\Resources\AdriCall::class);
    }
}
