<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `supportingDocumentBatches` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class SupportingDocumentBatchesService extends AbstractService
{
    /**
     * Lister les lots de pièces.
     *
     * Les lots de pièces justificatives SCOR, du plus récent au plus ancien. Ils ne portent ni pièce
     * ni patient : leur nom, leurs compteurs et leur accusé.
     *
     * `GET /v1/supporting-document-batches`
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\SupportingDocumentBatch>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/supporting-document-batches', $params, $opts, \Ophelix\Resources\SupportingDocumentBatch::class);
    }

    /**
     * Lire un lot de pièces.
     *
     * `GET /v1/supporting-document-batches/{supportingDocumentBatch}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\SupportingDocumentBatch
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $supportingDocumentBatch, array $params = [], array $opts = []): \Ophelix\Resources\SupportingDocumentBatch
    {
        return $this->request('get', $this->buildPath('/v1/supporting-document-batches/%s', $supportingDocumentBatch), $params, $opts, \Ophelix\Resources\SupportingDocumentBatch::class);
    }

    /**
     * Traiter un lot de pièces à la main.
     *
     * L'acceptation du praticien pour un lot qui ne peut plus repartir (`manually_handleable`) :
     * refusé ou resté sans réponse après son renvoi, ou gardé trop longtemps par le réseau. Ses pièces
     * encore parties passent à `paper` : elles sont à adresser à la caisse sur papier.
     *
     * `POST /v1/supporting-document-batches/{supportingDocumentBatch}/handle_manually`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\SupportingDocumentBatch
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function handleManually(string $supportingDocumentBatch, array $params = [], array $opts = []): \Ophelix\Resources\SupportingDocumentBatch
    {
        return $this->request('post', $this->buildPath('/v1/supporting-document-batches/%s/handle_manually', $supportingDocumentBatch), $params, $opts, \Ophelix\Resources\SupportingDocumentBatch::class);
    }
}
