<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `upcoming_batches` de l'API.
 *
 * @property-read 'upcoming_batches' $object
 * @property-read int|float $claim_count
 * @property-read null|int|float $amount_cents
 * @property-read int $fund_count
 * @property-read int|null $next_send_at
 * @property-read bool $livemode
 * @property-read list<mixed> $data
 */
class UpcomingBatches extends OphelixObject
{
    public const OBJECT_NAME = 'upcoming_batches';
}
