<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `workstations` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class WorkstationsService extends AbstractService
{
    /**
     * Lister les postes.
     *
     * `GET /v1/workstations`
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Workstation>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/workstations', $params, $opts, \Ophelix\Resources\Workstation::class);
    }

    /**
     * Lire un poste.
     *
     * `GET /v1/workstations/{workstation}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Workstation
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $workstation, array $params = [], array $opts = []): \Ophelix\Resources\Workstation
    {
        return $this->request('get', $this->buildPath('/v1/workstations/%s', $workstation), $params, $opts, \Ophelix\Resources\Workstation::class);
    }

    /**
     * Modifier un poste.
     *
     * Le renommer, ou le ranger sous un site de la structure avec ses lecteurs (`site`, null pour l'en
     * retirer). Un poste révoqué ne se range plus, ni sous un site archivé.
     *
     * `PATCH /v1/workstations/{workstation}`
     *
     * @param array{name?: string, site?: string|null, update_channel?: 'stable'|'beta'|\Ophelix\Enums\UpdateChannel, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Workstation
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function update(string $workstation, array $params = [], array $opts = []): \Ophelix\Resources\Workstation
    {
        return $this->request('patch', $this->buildPath('/v1/workstations/%s', $workstation), $params, $opts, \Ophelix\Resources\Workstation::class);
    }

    /**
     * Révoquer un poste.
     *
     * Son jeton cesse à la requête suivante, sans délai de grâce.
     *
     * `POST /v1/workstations/{workstation}/revoke`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Workstation
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function revoke(string $workstation, array $params = [], array $opts = []): \Ophelix\Resources\Workstation
    {
        return $this->request('post', $this->buildPath('/v1/workstations/%s/revoke', $workstation), $params, $opts, \Ophelix\Resources\Workstation::class);
    }
}
