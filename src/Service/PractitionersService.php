<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;
use Ophelix\Internal\Requestor;

/**
 * Les routes `practitioners` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class PractitionersService extends AbstractService
{
    public readonly \Ophelix\Service\Practitioners\SituationsService $situations;

    public function __construct(Requestor $requestor)
    {
        parent::__construct($requestor);
        $this->situations = new \Ophelix\Service\Practitioners\SituationsService($requestor);
    }

    /**
     * Lister les praticiens.
     *
     * `GET /v1/practitioners`
     *
     * @param array{status?: 'incomplete'|'ready'|'suspended'|\Ophelix\Enums\PractitionerStatus, profession?: string, fund?: string, site?: string|\Ophelix\Resources\Site, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Practitioner>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/practitioners', $params, $opts, \Ophelix\Resources\Practitioner::class);
    }

    /**
     * Lire une carte de praticien.
     *
     * Crée le praticien avec toutes ses situations, ou le remet à jour s'il existe déjà. Ses
     * situations viennent de la carte et ne se saisissent pas.
     *
     * `POST /v1/practitioners`
     *
     * @param array{card: string, prompt?: bool|null, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Practitioner
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\Practitioner
    {
        return $this->request('post', '/v1/practitioners', $params, $opts, \Ophelix\Resources\Practitioner::class);
    }

    /**
     * Lire un praticien.
     *
     * `GET /v1/practitioners/{practitioner}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Practitioner
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $practitioner, array $params = [], array $opts = []): \Ophelix\Resources\Practitioner
    {
        return $this->request('get', $this->buildPath('/v1/practitioners/%s', $practitioner), $params, $opts, \Ophelix\Resources\Practitioner::class);
    }

    /**
     * Modifier un praticien.
     *
     * Règle l'heure de l'envoi quotidien de ses lots. Le reste vient de sa carte.
     *
     * `PATCH /v1/practitioners/{practitioner}`
     *
     * @param array{batch_cutoff: string|null, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Practitioner
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function update(string $practitioner, array $params, array $opts = []): \Ophelix\Resources\Practitioner
    {
        return $this->request('patch', $this->buildPath('/v1/practitioners/%s', $practitioner), $params, $opts, \Ophelix\Resources\Practitioner::class);
    }

    /**
     * Suspendre un praticien.
     *
     * Une relecture de sa carte ne lève pas la suspension.
     *
     * `POST /v1/practitioners/{practitioner}/suspend`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Practitioner
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function suspend(string $practitioner, array $params = [], array $opts = []): \Ophelix\Resources\Practitioner
    {
        return $this->request('post', $this->buildPath('/v1/practitioners/%s/suspend', $practitioner), $params, $opts, \Ophelix\Resources\Practitioner::class);
    }

    /**
     * Lever une suspension.
     *
     * `POST /v1/practitioners/{practitioner}/reactivate`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Practitioner
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function reactivate(string $practitioner, array $params = [], array $opts = []): \Ophelix\Resources\Practitioner
    {
        return $this->request('post', $this->buildPath('/v1/practitioners/%s/reactivate', $practitioner), $params, $opts, \Ophelix\Resources\Practitioner::class);
    }
}
