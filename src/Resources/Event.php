<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `event` de l'API.
 *
 * @property-read string $id
 * @property-read 'event' $object
 * @property-read string $type
 * @property-read bool $livemode
 * @property-read int $created
 * @property-read string $api_version
 * @property-read string|null $request
 * @property-read array{object: array<string, mixed>, previous_attributes: array<string, mixed>} $data
 */
class Event extends OphelixObject
{
    public const OBJECT_NAME = 'event';
}
