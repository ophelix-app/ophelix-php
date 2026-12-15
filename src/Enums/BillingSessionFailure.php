<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum BillingSessionFailure: string
{
    case PractitionerNotReady = 'practitioner_not_ready';
    case PractitionerSuspended = 'practitioner_suspended';
    case OrganizationSuspended = 'organization_suspended';
}
