<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `upcoming_batches` de l'API.
 *
 * @property-read 'upcoming_batches' $object
 * @property-read int $claim_count
 * @property-read int|null $amount_cents
 * @property-read int $fund_count
 * @property-read int|null $next_send_at
 * @property-read bool $livemode
 * @property-read list<array{object: 'upcoming_batch', practitioner: string, practice_situation: string|null, kind: 'fse'|'dre', mode: 'secured'|'degraded'|'sesam_sans_vitale', third_party: bool, regime_code: string|null, fund_code: string|null, claim_count: int, amount_cents: int|null, scheduled_for: int}> $data
 */
class UpcomingBatches extends OphelixObject
{
    public const OBJECT_NAME = 'upcoming_batches';
}
