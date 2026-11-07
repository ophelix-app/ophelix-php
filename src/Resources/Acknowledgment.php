<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `acknowledgment` de l'API.
 *
 * @property-read string $id
 * @property-read 'acknowledgment' $object
 * @property-read 'positive'|'negative' $result
 * @property-read string|\Ophelix\Resources\Batch|null $batch Le lot qu'il acquitte, ou l'objet avec expand[]=batch. Null : aucun lot en attente ne lui correspond.
 * @property-read bool $matched Rattaché à un lot envoyé. Sinon, il reste gardé pour analyse.
 * @property-read string|null $code Le code de traitement d'un accusé négatif, tel que l'organisme le donne.
 * @property-read string|null $label Le libellé du traitement, tel que la traduction le rend.
 * @property-read string|null $claim La facture que le code désigne, quand il en désigne une.
 * @property-read string|null $invoice_number Le numéro de cette facture, lu dans le libellé.
 * @property-read string|null $emitter L'émetteur du lot : le numéro de facturation de la situation.
 * @property-read string|null $recipient L'organisme destinataire du lot.
 * @property-read string|null $batch_number
 * @property-read string|null $batch_date La date du lot, `AAAA-MM-JJ`.
 * @property-read 'file'|'simulator' $source
 * @property-read string|null $file_name
 * @property-read int|null $received_at
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class Acknowledgment extends OphelixObject
{
    public const OBJECT_NAME = 'acknowledgment';
}
