<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `workstationChallenges` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class WorkstationChallengesService extends AbstractService
{
    /**
     * Demander un défi de poste.
     *
     * Une clé d'API ne lit ni ne signe une carte relayée par un poste sans prouver qu'elle agit depuis
     * ce poste. Remettez `challenge` à l'agent du poste par la boucle locale (`POST
     * http://127.0.0.1:7421/attest`, corps `{"challenge": "wac_…"}`) dans les deux minutes, puis
     * joignez-le en `Ophelix-Workstation-Proof` aux appels qui touchent une carte de ce poste. Cette
     * route ignore `Idempotency-Key` : un rejeu devrait garder le défi en clair.
     *
     * `POST /v1/workstation-challenges`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\WorkstationChallenge
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params = [], array $opts = []): \Ophelix\Resources\WorkstationChallenge
    {
        return $this->request('post', '/v1/workstation-challenges', $params, $opts, \Ophelix\Resources\WorkstationChallenge::class);
    }
}
