<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum PairingStage: string
{
    case Waiting = 'waiting';
    case Connecting = 'connecting';
    case Stalled = 'stalled';
    case AgentOutdated = 'agent_outdated';
    case AlreadyPaired = 'already_paired';
}
