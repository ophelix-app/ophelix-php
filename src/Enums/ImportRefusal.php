<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum ImportRefusal: string
{
    case PatientNotFound = 'patient_not_found';
    case PatientAmbiguous = 'patient_ambiguous';
    case PatientUnidentified = 'patient_unidentified';
    case InsuranceNatureUnknown = 'insurance_nature_unknown';
    case ServiceDateInvalid = 'service_date_invalid';
    case IncompleteRequest = 'incomplete_request';
    case NoBillableLine = 'no_billable_line';
    case AmountOnly = 'amount_only';
    case ModifierNotSupported = 'modifier_not_supported';
    case CatalogueNotSupported = 'catalogue_not_supported';
    case LineInvalid = 'line_invalid';
    case OutOfPlace = 'out_of_place';
}
