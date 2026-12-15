<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum InsiOutcome: string
{
    case Found = 'found';
    case NotFound = 'not_found';
    case Multiple = 'multiple';
    case Verified = 'verified';
    case NotVerified = 'not_verified';
    case Fault = 'fault';
    case Unusable = 'unusable';
}
