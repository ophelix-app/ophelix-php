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
     * @param array{status?: 'created'|'sent'|'acknowledged'|'failed'|\Ophelix\Enums\BatchStatus, practitioner?: string|\Ophelix\Resources\Practitioner, transmission?: string, fund?: string, number?: string, site?: string|\Ophelix\Resources\Site, 'created[gte]'?: int, 'created[lte]'?: int, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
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
     * Modifier les métadonnées d'un lot.
     *
     * Un lot se forme et part sans vous : seules ses métadonnées changent, à tout état. Les paires
     * envoyées fusionnent avec celles qu'il a ; une valeur vide efface sa clé, `metadata` vide efface
     * tout.
     *
     * `PATCH /v1/batches/{batch}`
     *
     * @param array{metadata: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Batch
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function update(string $batch, array $params, array $opts = []): \Ophelix\Resources\Batch
    {
        return $this->request('patch', $this->buildPath('/v1/batches/%s', $batch), $params, $opts, \Ophelix\Resources\Batch::class);
    }

    /**
     * Traiter un lot à la main.
     *
     * Pour un lot en échec qu'on ne reconstitue pas, ou qui ne peut plus repartir : fichier renvoyé
     * une fois et jamais arrivé, lot resté en attente au-delà du délai, lot reconstitué refusé. Ses
     * factures encore transmises passent à `rejected` : chacune se refait sous un nouveau numéro, ou
     * se double d'un duplicata papier. Le lot ne se reconstitue plus.
     *
     * `POST /v1/batches/{batch}/handle_manually`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Batch
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function handleManually(string $batch, array $params = [], array $opts = []): \Ophelix\Resources\Batch
    {
        return $this->request('post', $this->buildPath('/v1/batches/%s/handle_manually', $batch), $params, $opts, \Ophelix\Resources\Batch::class);
    }
}
