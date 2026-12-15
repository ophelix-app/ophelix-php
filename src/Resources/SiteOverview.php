<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `site_overview` de l'API.
 *
 * @property-read 'site_overview' $object
 * @property-read int|null $starts_at Le début de la période des factures et des lots en échec.
 * @property-read int|null $ends_at La fin de la période.
 * @property-read list<array{site: string|null, name: string|null, practitioner_count: int, workstation_count: int, claim_count: int, claim_amount_cents: int, rejected_claim_count: int, batches_awaiting_acknowledgment: int, failed_batch_count: int}> $sites Une ligne par site ouvert, rangés par nom, puis une ligne sans site (`site` null) pour ce que rien ne range, si elle n'est pas vide. Les factures comptées sont celles parties sur la période (ni brouillon, ni prête, ni annulée) ; `batches_awaiting_acknowledgment` compte les lots envoyés qui attendent leur accusé, quelle que soit leur date. Un membre limité à des sites ne voit que les siens.
 * @property-read array{practitioner_count: int, workstation_count: int, claim_count: int, claim_amount_cents: int, rejected_claim_count: int, batches_awaiting_acknowledgment: int, failed_batch_count: int} $total La somme des lignes. Un praticien qui exerce sur deux sites ne compte qu'une fois.
 */
class SiteOverview extends OphelixObject
{
    public const OBJECT_NAME = 'site_overview';
}
