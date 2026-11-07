<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `webhook_delivery` de l'API.
 *
 * @property-read string $id
 * @property-read 'webhook_delivery' $object
 * @property-read 'pending'|'succeeded'|'failed' $status
 * @property-read string $endpoint
 * @property-read string $event
 * @property-read string $event_type
 * @property-read int $attempt_count
 * @property-read int|null $next_attempt_at
 * @property-read list<array{id: string, object: 'webhook_attempt', response_status: int|null, duration_ms: int, response_body: string|null, error: string|null, request_body: string, created: int}> $attempts
 * @property-read int|null $created
 */
class WebhookDelivery extends OphelixObject
{
    public const OBJECT_NAME = 'webhook_delivery';
}
