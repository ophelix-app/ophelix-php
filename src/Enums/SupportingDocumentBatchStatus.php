<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum SupportingDocumentBatchStatus: string
{
    case Created = 'created';
    case Sent = 'sent';
    case Acknowledged = 'acknowledged';
    case Failed = 'failed';
    case DiscSaved = 'disc_saved';
    case DiscArchived = 'disc_archived';
}
