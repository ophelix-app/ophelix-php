<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum QuoteStatus: string
{
    case Draft = 'draft';
    case Open = 'open';
    case Accepted = 'accepted';
    case Declined = 'declined';
    case Expired = 'expired';
    case Invoiced = 'invoiced';
    case Canceled = 'canceled';
}
