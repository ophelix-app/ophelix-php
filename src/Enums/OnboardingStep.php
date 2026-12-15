<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum OnboardingStep: string
{
    case Workstation = 'workstation';
    case Card = 'card';
    case Situation = 'situation';
    case Control = 'control';
    case Transmission = 'transmission';
    case Done = 'done';
}
