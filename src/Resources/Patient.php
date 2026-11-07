<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `patient` de l'API.
 *
 * @property-read string $id
 * @property-read 'patient' $object
 * @property-read string $first_name
 * @property-read string $last_name
 * @property-read string $birth_date
 * @property-read int $rank Le rang du bénéficiaire sur la carte.
 * @property-read 'insured'|'spouse'|'child'|'other' $quality
 * @property-read string|null $insured_first_name L'assuré qui ouvre droit, quand ce n'est pas le patient lui-même.
 * @property-read string|null $insured_last_name
 * @property-read string $nir_last4
 * @property-read string|array<string, mixed>|null $latest_coverage La dernière lecture de droits, ou l'objet avec expand[]=latest_coverage. Null : aucune lecture.
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class Patient extends OphelixObject
{
    public const OBJECT_NAME = 'patient';
}
