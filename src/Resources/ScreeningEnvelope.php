<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `screening_envelope` de l'API.
 *
 * @property-read string $id
 * @property-read 'screening_envelope' $object
 * @property-read 'outgoing'|'incoming' $direction `outgoing` : composée et envoyée par l'orthoptiste. `incoming` : reçue par l'ophtalmologiste.
 * @property-read 'draft'|'sending'|'sent'|'acknowledged'|'failed'|'received'|'purged' $status `draft`, `sending`, `sent`, `acknowledged`, `failed` chez l'orthoptiste ; `received` ou `failed` (illisible) chez l'ophtalmologiste ; `purged` une fois effacée à son terme.
 * @property-read string|null $practitioner
 * @property-read string|null $claim La facture de la rétinographie de l'orthoptiste dont l'enveloppe est tirée. Null pour une enveloppe reçue.
 * @property-read string|null $reading_claim La facture de la lecture différée (BGQP140) de l'ophtalmologiste, rattachée à l'enveloppe reçue.
 * @property-read string|null $rights_coverage La couverture qu'ADRi a rendue pour le bénéficiaire de l'enveloppe reçue (`POST …/rights`) : la feuille de la lecture s'appuie sur elle. Null tant qu'ADRi n'a pas répondu, ou hors maladie et maternité.
 * @property-read string|null $recipient L'adresse MSSanté de l'ophtalmologiste destinataire.
 * @property-read string|null $sender L'adresse MSSanté de l'orthoptiste expéditeur, pour une enveloppe relevée dans la boîte.
 * @property-read string|null $sequence L'identifiant du courriel du dispositif, sur cinq chiffres, une fois l'enveloppe partie ou reçue.
 * @property-read string|null $subject L'objet du courriel, `[CRRTN][id] …`.
 * @property-read int $image_count
 * @property-read bool $has_clinical_data
 * @property-read bool $has_report
 * @property-read string|null $rejection_code Pourquoi une enveloppe reçue ne se lit pas : `archive_missing`, `archive_unreadable`, `metadata_missing`, `document_missing`, `administrative_file_missing`, `administrative_file_invalid`, `patient_missing`, `prescriber_missing`, `images_missing`, `attachment_unreadable`… L'ophtalmologiste se tourne vers l'orthoptiste.
 * @property-read string|null $failure_code Pourquoi une enveloppe n'est pas partie ou pas arrivée : `undelivered`, `recipient_refused`, `mailbox_unreachable`… Elle se renvoie.
 * @property-read int|null $sent_at
 * @property-read int|null $acknowledged_at
 * @property-read int|null $failed_at
 * @property-read int|null $received_at
 * @property-read int|null $archive_deleted_at L'archive reçue s'efface dès ses éléments extraits.
 * @property-read int|null $purge_after Le terme de la conservation : trente jours après l'envoi chez l'orthoptiste, quatre-vingt-dix jours après la réception chez l'ophtalmologiste.
 * @property-read int|null $purged_at
 * @property-read bool $livemode
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles.
 * @property-read int|null $created
 */
class ScreeningEnvelope extends OphelixObject
{
    public const OBJECT_NAME = 'screening_envelope';
}
