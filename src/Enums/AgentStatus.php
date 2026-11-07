<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum AgentStatus: string
{
    case UpToDate = 'up_to_date';
    case UpdateAvailable = 'update_available';
    case Outdated = 'outdated';
}
