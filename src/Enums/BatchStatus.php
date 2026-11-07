<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum BatchStatus: string
{
    case Created = 'created';
    case Sent = 'sent';
    case Acknowledged = 'acknowledged';
    case Failed = 'failed';
}
