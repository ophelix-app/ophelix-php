<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `supporting_document_batch` de l'API.
 *
 * @property-read string $id
 * @property-read 'supporting_document_batch' $object
 * @property-read 'created'|'sent'|'acknowledged'|'failed'|'disc_saved'|'disc_archived' $status `created` : préparé, pas encore parti ; `sent` ; `acknowledged` ; `failed` : refusé, ses pièces repartent, sont redemandées, ou attendent le traitement manuel (`manually_handleable`) ; `disc_saved` : gardé pour le disque que le praticien grave ; `disc_archived` : son disque est remis à la caisse.
 * @property-read string $name Le nom du lot, `<numéro de facturation>-<compostage>`, que l'accusé cite.
 * @property-read string|null $batch Le lot de factures que ces pièces suivent.
 * @property-read string $practitioner
 * @property-read int $sequence Son rang parmi les lots de pièces de ce lot de factures, et leur nombre.
 * @property-read int $sequence_count
 * @property-read int $dossier_count
 * @property-read int $document_count
 * @property-read string|null $recipient La boîte du point d'accueil destinataire.
 * @property-read string|null $file_name
 * @property-read int|null $size_bytes
 * @property-read bool $retransmission Second envoi de ses dossiers : dans un lot reconstitué après un refus, ou du même lot resté sans réponse.
 * @property-read int|null $resend_requested_at À retransmettre : resté sans réponse ou refusé par le réseau, le lot repart tel quel au passage suivant. Vide une fois reparti.
 * @property-read bool $manually_handleable Le lot ne peut plus repartir, ses pièces attendent l'acceptation du praticien : `POST /v1/supporting-document-batches/{id}/handle_manually`.
 * @property-read int|null $manually_handled_at L'acceptation du praticien : les pièces du lot sont à adresser sur papier.
 * @property-read string|null $failure_code Le code de l'accusé négatif.
 * @property-read string|null $failure_label
 * @property-read int|null $sent_at Le dernier envoi : celui du renvoi quand `retransmission` est vrai sous le même nom.
 * @property-read int|null $provisional_at Le réseau garde le lot pendant une indisponibilité de la caisse : il attend son accusé, sans renvoi.
 * @property-read int|null $acknowledged_at
 * @property-read string|null $disc Le dernier disque construit avec ce lot, `sdd_…`.
 * @property-read int|null $retained_until Le terme de la conservation du lot sur le poste : après son accusé, ou après la remise de son disque.
 * @property-read int|null $failed_at
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class SupportingDocumentBatch extends OphelixObject
{
    public const OBJECT_NAME = 'supporting_document_batch';
}
