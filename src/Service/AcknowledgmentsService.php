<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `acknowledgments` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class AcknowledgmentsService extends AbstractService
{
    /**
     * Lister les accusés de réception.
     *
     * Du plus récent au plus ancien. Un accusé ne porte ni acte ni patient.
     *
     * `GET /v1/acknowledgments`
     *
     * @param array{result?: 'positive'|'negative'|\Ophelix\Enums\AcknowledgmentResult, batch?: string|\Ophelix\Resources\Batch, matched?: 'true'|'false', limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Acknowledgment>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/acknowledgments', $params, $opts, \Ophelix\Resources\Acknowledgment::class);
    }

    /**
     * Déposer un fichier d'accusés.
     *
     * Traduit chaque accusé du fichier, le rattache au lot envoyé qu'il désigne et l'applique : le lot
     * est acquitté, ou refusé avec son code. Un accusé sans lot en attente est gardé non rapproché. La
     * traduction passe par le moteur : 503 en production tant qu'il n'est pas raccordé.
     *
     * `POST /v1/acknowledgments`
     *
     * @param array{contents: string, file_name?: string} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Acknowledgment>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/acknowledgments', $params, $opts, \Ophelix\Resources\Acknowledgment::class);
    }

    /**
     * Lire un accusé de réception.
     *
     * `GET /v1/acknowledgments/{acknowledgment}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Acknowledgment
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $acknowledgment, array $params = [], array $opts = []): \Ophelix\Resources\Acknowledgment
    {
        return $this->request('get', $this->buildPath('/v1/acknowledgments/%s', $acknowledgment), $params, $opts, \Ophelix\Resources\Acknowledgment::class);
    }
}
