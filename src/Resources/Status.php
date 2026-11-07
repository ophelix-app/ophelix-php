<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `status` de l'API.
 *
 * @property-read 'status' $object
 * @property-read string $status `operational`, `degraded` ou `down`.
 * @property-read list<array{id: string, status: string}> $components
 * @property-read int|null $checked_at
 */
class Status extends OphelixObject
{
    public const OBJECT_NAME = 'status';
}
