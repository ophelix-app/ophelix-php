<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `request` de l'API.
 *
 * @property-read string $id
 * @property-read 'request' $object
 * @property-read string $method
 * @property-read string $path
 * @property-read string|null $route
 * @property-read int $status
 * @property-read int $duration_ms
 * @property-read string|null $api_version
 * @property-read string|null $api_key
 * @property-read string|null $idempotency_key
 * @property-read bool $livemode
 * @property-read list<mixed>|null $request_body
 * @property-read list<mixed>|null $response_body
 * @property-read int $created
 */
class ApiRequest extends OphelixObject
{
    public const OBJECT_NAME = 'request';
}
