<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `supportingDocumentDiscs` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class SupportingDocumentDiscsService extends AbstractService
{
    /**
     * Lister les disques de pièces.
     *
     * Les disques de pièces justificatives construits pour le repli sur disque, du plus récent au plus
     * ancien.
     *
     * `GET /v1/supporting-document-discs`
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\SupportingDocumentDisc>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/supporting-document-discs', $params, $opts, \Ophelix\Resources\SupportingDocumentDisc::class);
    }

    /**
     * Construire un disque de pièces.
     *
     * Réunit les lots de pièces gardés pour le disque d'un praticien en l'archive qu'il grave sur un
     * disque non réinscriptible : un répertoire par régime, par organisme destinataire et par lot de
     * factures, les pages récapitulatives, les bordereaux, les entêtes, les index et les pièces en
     * clair. La réponse dit l'étiquette à porter sur le disque. 409 si aucun lot n'attend.
     *
     * `POST /v1/supporting-document-discs`
     *
     * @param array{practitioner: string|\Ophelix\Resources\Practitioner, practice_situation?: string|\Ophelix\Resources\PracticeSituation, batches?: list<string>, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\SupportingDocumentDisc
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\SupportingDocumentDisc
    {
        return $this->request('post', '/v1/supporting-document-discs', $params, $opts, \Ophelix\Resources\SupportingDocumentDisc::class);
    }

    /**
     * Lire un disque de pièces.
     *
     * `GET /v1/supporting-document-discs/{supportingDocumentDisc}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\SupportingDocumentDisc
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $supportingDocumentDisc, array $params = [], array $opts = []): \Ophelix\Resources\SupportingDocumentDisc
    {
        return $this->request('get', $this->buildPath('/v1/supporting-document-discs/%s', $supportingDocumentDisc), $params, $opts, \Ophelix\Resources\SupportingDocumentDisc::class);
    }

    /**
     * Lire l'archive d'un disque.
     *
     * Le ZIP à graver, encodé en base 64. Il porte le numéro d'immatriculation des assurés : la
     * lecture est tracée.
     *
     * `GET /v1/supporting-document-discs/{supportingDocumentDisc}/file`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\SupportingDocumentDiscFile
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function file(string $supportingDocumentDisc, array $params = [], array $opts = []): \Ophelix\Resources\SupportingDocumentDiscFile
    {
        return $this->request('get', $this->buildPath('/v1/supporting-document-discs/%s/file', $supportingDocumentDisc), $params, $opts, \Ophelix\Resources\SupportingDocumentDiscFile::class);
    }

    /**
     * Dire un disque remis à la caisse.
     *
     * Ses lots et leurs pièces passent à `disc_archived`, et se gardent jusqu'à `retained_until`. 409
     * si le disque est déjà remis, ou si l'un de ses lots ne l'attend plus.
     *
     * `POST /v1/supporting-document-discs/{supportingDocumentDisc}/transmit`
     *
     * @param array{transmitted_on?: string} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\SupportingDocumentDisc
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function transmit(string $supportingDocumentDisc, array $params = [], array $opts = []): \Ophelix\Resources\SupportingDocumentDisc
    {
        return $this->request('post', $this->buildPath('/v1/supporting-document-discs/%s/transmit', $supportingDocumentDisc), $params, $opts, \Ophelix\Resources\SupportingDocumentDisc::class);
    }
}
