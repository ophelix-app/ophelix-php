<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `workstationActions` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class WorkstationActionsService extends AbstractService
{
    /**
     * Lister les demandes aux postes.
     *
     * `GET /v1/workstation-actions`
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\WorkstationAction>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/workstation-actions', $params, $opts, \Ophelix\Resources\WorkstationAction::class);
    }

    /**
     * Demander une lecture ou une signature à un poste.
     *
     * L'agent du poste relève la demande en deux secondes au plus tant qu'une page est associée, sinon
     * à son prochain appel d'état. Elle expire au bout de deux minutes si personne ne la prend.
     * Suivez-la par `workstation_action.succeeded` et `workstation_action.failed`, ou en la relisant.
     *
     * `POST /v1/workstation-actions`
     *
     * @param array{workstation: string|\Ophelix\Resources\Workstation, type: 'read_vitale'|'read_cps'|'secure_claim'|\Ophelix\Enums\WorkstationActionType, scenario?: string|null, claim?: string|\Ophelix\Resources\Claim, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\WorkstationAction
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\WorkstationAction
    {
        return $this->request('post', '/v1/workstation-actions', $params, $opts, \Ophelix\Resources\WorkstationAction::class);
    }

    /**
     * Lire une demande à un poste.
     *
     * `GET /v1/workstation-actions/{workstationAction}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\WorkstationAction
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $workstationAction, array $params = [], array $opts = []): \Ophelix\Resources\WorkstationAction
    {
        return $this->request('get', $this->buildPath('/v1/workstation-actions/%s', $workstationAction), $params, $opts, \Ophelix\Resources\WorkstationAction::class);
    }

    /**
     * Annuler une demande à un poste.
     *
     * Seulement tant que l'agent ne l'a pas prise.
     *
     * `POST /v1/workstation-actions/{workstationAction}/cancel`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\WorkstationAction
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function cancel(string $workstationAction, array $params = [], array $opts = []): \Ophelix\Resources\WorkstationAction
    {
        return $this->request('post', $this->buildPath('/v1/workstation-actions/%s/cancel', $workstationAction), $params, $opts, \Ophelix\Resources\WorkstationAction::class);
    }
}
