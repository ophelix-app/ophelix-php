<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum InvoiceKind: string
{
    case Usage = 'usage';
    case EntryFee = 'entry_fee';
    case LateFees = 'late_fees';
}
