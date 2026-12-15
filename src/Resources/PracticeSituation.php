<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `practice_situation` de l'API.
 *
 * @property-read string $id
 * @property-read 'practice_situation' $object
 * @property-read int $number Le numéro logique de la situation sur la carte.
 * @property-read 'holder'|'replacement'|'health_center_employee' $practice_mode
 * @property-read string|null $exercise_mode_code
 * @property-read string|null $exercise_status_code
 * @property-read string|null $activity_sector_code
 * @property-read string|null $structure_identifier_type
 * @property-read string|null $structure_identifier
 * @property-read string|null $structure_name
 * @property-read string|null $site Le site de la situation, `site_…` : celui dont le numéro de structure est celui de la carte, ou celui qu'on lui a choisi si la carte n'en nomme pas. Null hors de tout site.
 * @property-read string|null $billing_number
 * @property-read string|null $billing_key
 * @property-read string|null $replacement_number
 * @property-read string|null $replacement_key
 * @property-read string|null $convention_code
 * @property-read string|null $specialty_code
 * @property-read 'physician'|'dentist'|'midwife'|'nurse'|'physiotherapist'|'podiatrist'|'speech_therapist'|'orthoptist'|'laboratory'|'pharmacy'|'supplier'|'psychologist'|null $profession
 * @property-read string|null $price_zone_code
 * @property-read string|null $ik_zone_code
 * @property-read list<string> $approval_codes
 * @property-read bool $can_sign_invoice
 * @property-read bool $can_sign_batch
 * @property-read array<string, mixed> $settings Ce que la carte ne porte pas, renseigné par le praticien.
 * @property-read bool $billable Vrai si une facture peut partir sous cette situation.
 * @property-read int|null $withdrawn_at
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class PracticeSituation extends OphelixObject
{
    public const OBJECT_NAME = 'practice_situation';
}
