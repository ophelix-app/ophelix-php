<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum BillingSessionStatus: string
{
    case Open = 'open';
    case Complete = 'complete';
    case Abandoned = 'abandoned';
    case Failed = 'failed';
    case Expired = 'expired';
}
