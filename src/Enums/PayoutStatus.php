<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum PayoutStatus: string
{
    case Pending = 'pending';
    case Reconciled = 'reconciled';
    case Discrepancy = 'discrepancy';
}
