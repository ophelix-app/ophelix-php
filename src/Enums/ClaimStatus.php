<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum ClaimStatus: string
{
    case Draft = 'draft';
    case Ready = 'ready';
    case Secured = 'secured';
    case Batched = 'batched';
    case Transmitted = 'transmitted';
    case Acknowledged = 'acknowledged';
    case Paid = 'paid';
    case PartiallyPaid = 'partially_paid';
    case Adjusted = 'adjusted';
    case Rejected = 'rejected';
    case Flagged = 'flagged';
    case Canceled = 'canceled';
    case Reissued = 'reissued';
}
