<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `test_feed` de l'API.
 *
 * @property-read 'test_feed' $object
 * @property-read list<array{id: string, type: string, created: int, body: string}> $events
 * @property-read list<array{id: string, method: string, path: string, status: int, duration_ms: int, error_code: string|null, api_key: string|null, created: int}> $requests
 * @property-read string $events_cursor
 * @property-read string $requests_cursor
 * @property-read string $signing_secret
 * @property-read int $poll_interval
 */
class TestFeed extends OphelixObject
{
    public const OBJECT_NAME = 'test_feed';
}
