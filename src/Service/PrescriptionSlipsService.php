<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `prescriptionSlips` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class PrescriptionSlipsService extends AbstractService
{
    /**
     * Éditer le bordereau d'accompagnement des ordonnances.
     *
     * Pour un auxiliaire médical ou un fournisseur, qui adresse ses ordonnances à la caisse : les
     * feuilles de soins électroniques des lots envoyés sur la période, rangées par régime, par
     * organisme, par lot puis par numéro de facture, avec le nombre de feuilles et d'ordonnances de
     * chaque bordereau. Une facture dont les pièces sont parties par SCOR n'y figure pas. La réponse
     * porte le numéro d'immatriculation entier de chaque assuré : elle demande les droits de lire les
     * factures et les patients, et chaque lecture est tracée.
     *
     * `GET /v1/prescription-slips`
     *
     * @param array{practitioner?: string|\Ophelix\Resources\Practitioner, practice_situation?: string|\Ophelix\Resources\PracticeSituation, 'created[gte]'?: int, 'created[lte]'?: int, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\PrescriptionSlip
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(array $params = [], array $opts = []): \Ophelix\Resources\PrescriptionSlip
    {
        return $this->request('get', '/v1/prescription-slips', $params, $opts, \Ophelix\Resources\PrescriptionSlip::class);
    }
}
