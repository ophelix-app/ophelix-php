<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `claim_validation` de l'API.
 *
 * @property-read 'claim_validation' $object
 * @property-read string $claim
 * @property-read bool $valid
 * @property-read list<array{rule: string, message: string, param: string, line: string|null}> $violations
 * @property-read list<array{rule: string, message: string, param: string, line: string|null}> $warnings Ce qui n'empêche pas la facture de partir, mais que le praticien doit savoir.
 */
class ClaimValidation extends OphelixObject
{
    public const OBJECT_NAME = 'claim_validation';
}
