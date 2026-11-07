<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `events` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class EventsService extends AbstractService
{
    /**
     * Lister les événements.
     *
     * Du plus récent au plus ancien. `type` accepte un joker : `claim.*`. `object` retient les
     * événements d'un objet, `request` ceux d'une requête, `created[gte]` et `created[lte]` bornent la
     * date, en secondes depuis l'époque Unix.
     *
     * `GET /v1/events`
     *
     * @param array{type?: string, object?: string, request?: string|\Ophelix\Resources\ApiRequest, 'created[gte]'?: int, 'created[lte]'?: int, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Event>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/events', $params, $opts, \Ophelix\Resources\Event::class);
    }

    /**
     * Lire un événement.
     *
     * `GET /v1/events/{event}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Event
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $event, array $params = [], array $opts = []): \Ophelix\Resources\Event
    {
        return $this->request('get', $this->buildPath('/v1/events/%s', $event), $params, $opts, \Ophelix\Resources\Event::class);
    }
}
