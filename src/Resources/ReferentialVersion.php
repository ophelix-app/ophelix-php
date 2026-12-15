<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `referential_version` de l'API.
 *
 * @property-read string $id
 * @property-read 'referential_version' $object
 * @property-read 'annex_2'|'annex_2bis'|'recipient_organizations'|'complementary_correspondence'|'ngap'|'ngap_acts'|'ccam'|'ccam_terminology'|'lpp'|'biology'|'medication'|'medication_cip'|'parameters'|'specialties'|'data_dictionary'|'cog'|'dental_ceilings' $kind
 * @property-read string $label
 * @property-read string $effective_from
 * @property-read string|null $effective_to
 * @property-read int $created
 */
class ReferentialVersion extends OphelixObject
{
    public const OBJECT_NAME = 'referential_version';
}
