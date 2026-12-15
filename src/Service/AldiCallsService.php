<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `aldiCalls` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class AldiCallsService extends AbstractService
{
    /**
     * Lire un appel à ALDi.
     *
     * Les affections rendues, les avertissements à montrer, l'erreur du service s'il y en a une, et,
     * en mode test, la requête et la réponse en XML.
     *
     * `GET /v1/aldi_calls/{aldiCall}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\AldiCall
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $aldiCall, array $params = [], array $opts = []): \Ophelix\Resources\AldiCall
    {
        return $this->request('get', $this->buildPath('/v1/aldi_calls/%s', $aldiCall), $params, $opts, \Ophelix\Resources\AldiCall::class);
    }

    /**
     * Consulter les affections de longue durée.
     *
     * Interroge ALDi pour le bénéficiaire choisi sur la carte Vitale du lecteur, ou dans le contexte
     * encore valable de l'appli carte Vitale : le service dit quelles affections de longue durée
     * l'Assurance Maladie lui reconnaît. L'appel se garde quoi qu'il rende : `outcome` dit s'il a
     * répondu, et `fault` porte son erreur. Rien ne se facture de cette réponse.
     *
     * `POST /v1/aldi_calls`
     *
     * @param array{card?: string, vitale_app_context?: string|\Ophelix\Resources\VitaleAppContext, beneficiary_rank?: int, aldi?: array{scenario?: 'aldi_none'|'aldi_single'|'aldi_several'|'aldi_without_end_date'|'aldi_ended'|'aldi_other_organism'|'aldi_outdated'|'aldi_unknown_state'|'aldi_unauthorized'|'aldi_cps_removed'|'aldi_vitale_removed'|'aldi_vitale_swapped', response?: string}, prompt?: bool} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\AldiCall
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params = [], array $opts = []): \Ophelix\Resources\AldiCall
    {
        return $this->request('post', '/v1/aldi_calls', $params, $opts, \Ophelix\Resources\AldiCall::class);
    }
}
