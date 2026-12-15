<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `supporting_document` de l'API.
 *
 * @property-read string $id
 * @property-read 'supporting_document' $object
 * @property-read 'draft'|'attached'|'sent'|'acknowledged'|'rejected'|'paper'|'disc_saved'|'disc_archived' $status `draft` : à qualifier et joindre ; `attached` : part avec le lot de pièces qui suit le lot de ses feuilles ; `sent`, puis `acknowledged`, ou `rejected` (à numériser à nouveau) ; `paper` : à adresser sur papier.
 * @property-read 'prescription'|'exception_prescription'|'bizone_prescription'|'claim_form'|'nursing_care_plan'|'other'|'referring_midwife_declaration'|'orthopedic_appliance_prescription'|'hearing_aid_quote'|'medical_bed_quote'|'orthoprosthesis_quote'|'orthosis_quote'|'foot_orthosis_quote'|'ocular_facial_prosthesis_quote'|'iseikonic_lens_quote'|'other_quote'|'perineal_probe_detailed_invoice'|'medical_bed_repair_detailed_invoice'|'phototherapy_detailed_invoice'|'wheelchair_repair_detailed_invoice'|'other_detailed_invoice'|'foot_orthosis_shipping_invoice'|'cochlear_processor_repair_invoice'|'facial_prosthesis_invoice'|'socket_renewal_invoice'|'solidarity_coverage_invoice'|'other_invoice'|null $nature
 * @property-read list<string> $claims Les feuilles qu'elle justifie, `clm_…`, la première la porte.
 * @property-read string|null $practitioner
 * @property-read string|null $identifier L'identifiant SCOR de la pièce, posé quand elle est jointe.
 * @property-read string|null $file_name Le nom du fichier déposé.
 * @property-read string $source_type Ce qui a été déposé : `pdf`, `jpeg` ou `png`. La pièce gardée est toujours un PDF/A-1b.
 * @property-read int $size_bytes La taille du PDF transmis, 250 Ko au plus.
 * @property-read int $page_count
 * @property-read string|null $prescriber Le numéro de facturation du prescripteur d'une ordonnance.
 * @property-read string|null $prescribed_on La date de la prescription, `AAAA-MM-JJ`.
 * @property-read string|null $batch Le lot de pièces qui l'a portée, `sdb_…`.
 * @property-read string|null $rejection_code Le code du point d'accueil quand la pièce est refusée (`5380` : numérisation non conforme).
 * @property-read string|null $rejection_label
 * @property-read int|null $digitized_at
 * @property-read int|null $attached_at
 * @property-read int|null $sent_at
 * @property-read int|null $acknowledged_at
 * @property-read bool $livemode
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles.
 * @property-read int|null $created
 */
class SupportingDocument extends OphelixObject
{
    public const OBJECT_NAME = 'supporting_document';
}
