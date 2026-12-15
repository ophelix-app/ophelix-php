<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service\TestHelpers;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `testHelpers.batches` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class BatchesService extends AbstractService
{
    /**
     * Déclencher un accusé simulé.
     *
     * Le simulateur écrit le fichier d'accusés de l'organisme destinataire, qui suit le chemin d'un
     * fichier déposé. `arl_positive` acquitte le lot et ses factures. `arl_negative` le refuse avec
     * `code` : `1001` refuse tout le lot (par défaut), `2004` désigne sa première facture, rejetée,
     * comme `2500` et `2501`, les erreurs de chiffrement. `ar_provisional` joue l'accusé provisoire du
     * réseau : les lots du fichier passent en attente (`on_hold_at`), jusqu'à leur accusé. Mode test
     * seulement.
     *
     * `POST /v1/test-helpers/batches/{batch}/acknowledgment`
     *
     * @param array{scenario: 'arl_positive'|'arl_negative'|'ar_provisional', code?: '1001'|'2004'|'2500'|'2501'|'5001'} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Batch
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function acknowledgment(string $batch, array $params, array $opts = []): \Ophelix\Resources\Batch
    {
        return $this->request('post', $this->buildPath('/v1/test-helpers/batches/%s/acknowledgment', $batch), $params, $opts, \Ophelix\Resources\Batch::class);
    }
}
