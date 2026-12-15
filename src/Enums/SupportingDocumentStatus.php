<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum SupportingDocumentStatus: string
{
    case Draft = 'draft';
    case Attached = 'attached';
    case Sent = 'sent';
    case Acknowledged = 'acknowledged';
    case Rejected = 'rejected';
    case Paper = 'paper';
    case DiscSaved = 'disc_saved';
    case DiscArchived = 'disc_archived';
}
