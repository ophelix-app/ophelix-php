<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `practitioner` de l'API.
 *
 * @property-read string $id
 * @property-read 'practitioner' $object
 * @property-read 'rpps'|'adeli' $identifier_type
 * @property-read string $identifier
 * @property-read string|null $card_type
 * @property-read string $first_name
 * @property-read string $last_name
 * @property-read string $profession
 * @property-read string|null $specialty_code La spécialité de sa première situation. Chaque situation porte la sienne.
 * @property-read string|null $convention_code La convention de sa première situation. Chaque situation porte la sienne.
 * @property-read 'incomplete'|'ready'|'suspended' $status
 * @property-read list<\Ophelix\Resources\PracticeSituation> $situations
 * @property-read string $batch_cutoff L'heure de l'envoi quotidien de ses lots, `HH:MM` à l'heure de Paris.
 * @property-read int|null $onboarded_at
 * @property-read int|null $last_transmitted_at La dernière facture transmise. Null tant qu'aucune n'est partie.
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class Practitioner extends OphelixObject
{
    public const OBJECT_NAME = 'practitioner';
}
