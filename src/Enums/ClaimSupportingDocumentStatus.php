<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum ClaimSupportingDocumentStatus: string
{
    case Pending = 'pending';
    case Attached = 'attached';
    case Sent = 'sent';
    case Acknowledged = 'acknowledged';
    case Rejected = 'rejected';
    case Paper = 'paper';
    case Disc = 'disc';
}
