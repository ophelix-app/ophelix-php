<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `insi_batch` de l'API.
 *
 * @property-read string $id
 * @property-read 'insi_batch' $object
 * @property-read 'pending'|'completed' $status `pending` : déposé, en attente de traitement. `completed` : son résultat est rendu, ou le dépôt a échoué.
 * @property-read 'verified'|'not_verified'|'fault'|'unusable'|null $outcome `verified` : toutes les vérifications ont réussi. `not_verified` : au moins une a échoué. Null tant que le lot attend.
 * @property-read int $entries_count Le nombre de vérifications déposées.
 * @property-read string|null $batch_number Le numéro du lot rendu au dépôt. Null si le dépôt a échoué.
 * @property-read list<array{patient: string|null, erased: bool}> $entries Chaque vérification, dans l'ordre du dépôt : le patient dont la fiche a donné l'INS et les traits, null pour un INS donné avec ses traits. `erased` : retirée avec le patient effacé, elle garde sa place sans aucune donnée.
 * @property-read int|null $retrieve_after Pas avant cet instant, le résultat ne se demande pas : le délai estimé par le service. Null une fois le lot traité.
 * @property-read list<array{outcome: 'verified'|'not_verified'|'unknown', patient: string|null}>|null $results Le résultat de chaque vérification, dans l'ordre du dépôt.
 * @property-read array{code: string|null, subcode: string|null, error: string|null}|null $fault
 * @property-read list<array{soap_request: string, soap_response: string, authentication: 'cps'|'certificate_auto'|'certificate_manual'|'psc'}> $exchanges Le dépôt, puis chaque demande de résultat, avec leur réponse et la façon dont chacun s'est authentifié.
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class InsiBatch extends OphelixObject
{
    public const OBJECT_NAME = 'insi_batch';
}
