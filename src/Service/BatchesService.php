<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `batches` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class BatchesService extends AbstractService
{
    /**
     * Lister les lots.
     *
     * Du plus récent au plus ancien. Un lot ne porte ni acte ni patient.
     *
     * `GET /v1/batches`
     *
     * @param array{status?: 'created'|'sent'|'acknowledged'|'failed'|\Ophelix\Enums\BatchStatus, practitioner?: string|\Ophelix\Resources\Practitioner, transmission?: string|\Ophelix\Resources\Transmission, fund?: string, number?: string, 'created[gte]'?: int, 'created[lte]'?: int, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Batch>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/batches', $params, $opts, \Ophelix\Resources\Batch::class);
    }

    /**
     * Voir le prochain envoi.
     *
     * Les lots que formeront les factures sécurisées qui attendent, et l'heure de leur envoi.
     *
     * `GET /v1/batches/upcoming`
     *
     * @param array{practitioner?: string|\Ophelix\Resources\Practitioner, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\UpcomingBatches
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function upcoming(array $params = [], array $opts = []): \Ophelix\Resources\UpcomingBatches
    {
        return $this->request('get', '/v1/batches/upcoming', $params, $opts, \Ophelix\Resources\UpcomingBatches::class);
    }

    /**
     * Lire un lot.
     *
     * `GET /v1/batches/{batch}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Batch
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $batch, array $params = [], array $opts = []): \Ophelix\Resources\Batch
    {
        return $this->request('get', $this->buildPath('/v1/batches/%s', $batch), $params, $opts, \Ophelix\Resources\Batch::class);
    }

    /**
     * Envoyer maintenant.
     *
     * Met en lots et envoie tout de suite les factures sécurisées qui attendent, sans attendre l'heure
     * d'envoi. Le moteur réel n'est pas encore raccordé : 503 en production.
     *
     * `POST /v1/batches/send`
     *
     * @param array{practitioner?: string|\Ophelix\Resources\Practitioner} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Batch>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function send(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/batches/send', $params, $opts, \Ophelix\Resources\Batch::class);
    }

    /**
     * Reconstituer un lot refusé.
     *
     * Après un accusé négatif, forme un nouveau lot avec les mêmes factures, sauf celle que l'accusé
     * désigne, déjà rejetée. Le nouveau lot part au prochain envoi. Un lot reconstitué ne se
     * reconstitue pas : ses factures se traitent à la main.
     *
     * `POST /v1/batches/{batch}/rebuild`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Batch
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function rebuild(string $batch, array $params = [], array $opts = []): \Ophelix\Resources\Batch
    {
        return $this->request('post', $this->buildPath('/v1/batches/%s/rebuild', $batch), $params, $opts, \Ophelix\Resources\Batch::class);
    }
}
