<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum PairingCodeStatus: string
{
    case Pending = 'pending';
    case Paired = 'paired';
    case Expired = 'expired';
    case Cancelled = 'cancelled';
}
