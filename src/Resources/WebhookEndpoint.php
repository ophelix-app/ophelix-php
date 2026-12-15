<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `webhook_endpoint` de l'API.
 *
 * @property-read string $id
 * @property-read 'webhook_endpoint' $object
 * @property-read string $url
 * @property-read string|null $description
 * @property-read list<string> $enabled_events
 * @property-read 'enabled'|'disabled' $status
 * @property-read bool $livemode
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles.
 * @property-read int|null $disabled_at
 * @property-read int|null $created
 * @property-read string|null $secret Le secret de signature. Il n'apparaît qu'à la création et au renouvellement.
 */
class WebhookEndpoint extends OphelixObject
{
    public const OBJECT_NAME = 'webhook_endpoint';
}
