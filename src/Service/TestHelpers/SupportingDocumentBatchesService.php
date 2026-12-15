<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service\TestHelpers;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `testHelpers.supportingDocumentBatches` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class SupportingDocumentBatchesService extends AbstractService
{
    /**
     * Déclencher un retour simulé de la boîte aux lettres.
     *
     * Un lot du mode test n'a pas de boîte aux lettres : le simulateur joue ce qu'elle rapporterait.
     * `scor_file_rejected` : rejet de fichier, le lot échoue et ses dossiers se reconstituent au
     * prochain envoi. `scor_message_rejected` : rejet de message, le lot est à retransmettre
     * (`resend_requested_at`). `scor_provisional` : le réseau garde le lot (`provisional_at`).
     * `scor_unanswered` : le délai d'attente du lot est écoulé sans retour. `scor_resend` : le lot à
     * retransmettre repart, sans attendre le passage suivant. Un lot déjà réémis ne repart plus : il
     * est à traiter à la main (`manually_handleable`). Mode test seulement.
     *
     * `POST /v1/test-helpers/supporting-document-batches/{supportingDocumentBatch}/return`
     *
     * @param array{scenario: 'scor_file_rejected'|'scor_message_rejected'|'scor_provisional'|'scor_unanswered'|'scor_resend'} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\SupportingDocumentBatch
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function return(string $supportingDocumentBatch, array $params, array $opts = []): \Ophelix\Resources\SupportingDocumentBatch
    {
        return $this->request('post', $this->buildPath('/v1/test-helpers/supporting-document-batches/%s/return', $supportingDocumentBatch), $params, $opts, \Ophelix\Resources\SupportingDocumentBatch::class);
    }

    /**
     * Déclencher un accusé SCOR simulé.
     *
     * Le simulateur écrit l'accusé du point d'accueil, qui suit le chemin d'un accusé déposé.
     * `scor_positive` accuse le lot et ses pièces. `scor_negative` le refuse : `5100` sur l'entête
     * (ses dossiers repartent dans un nouveau lot), `5999` sur les dossiers de `dossiers` (leurs
     * pièces sont redemandées, les autres repartent). Un lot déjà réémis ne repart plus : ses pièces
     * attendent le traitement manuel (`manually_handleable`). Mode test seulement.
     *
     * `POST /v1/test-helpers/supporting-document-batches/{supportingDocumentBatch}/acknowledgment`
     *
     * @param array{scenario: 'scor_positive'|'scor_negative', code?: '5100'|'5999', dossiers?: list<int>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\SupportingDocumentBatch
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function acknowledgment(string $supportingDocumentBatch, array $params, array $opts = []): \Ophelix\Resources\SupportingDocumentBatch
    {
        return $this->request('post', $this->buildPath('/v1/test-helpers/supporting-document-batches/%s/acknowledgment', $supportingDocumentBatch), $params, $opts, \Ophelix\Resources\SupportingDocumentBatch::class);
    }
}
