<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum SupportingDocumentNature: string
{
    case Prescription = 'prescription';
    case ExceptionPrescription = 'exception_prescription';
    case BizonePrescription = 'bizone_prescription';
    case ClaimForm = 'claim_form';
    case NursingCarePlan = 'nursing_care_plan';
    case Other = 'other';
    case ReferringMidwifeDeclaration = 'referring_midwife_declaration';
    case OrthopedicAppliancePrescription = 'orthopedic_appliance_prescription';
    case HearingAidQuote = 'hearing_aid_quote';
    case MedicalBedQuote = 'medical_bed_quote';
    case OrthoprosthesisQuote = 'orthoprosthesis_quote';
    case OrthosisQuote = 'orthosis_quote';
    case FootOrthosisQuote = 'foot_orthosis_quote';
    case OcularFacialProsthesisQuote = 'ocular_facial_prosthesis_quote';
    case IseikonicLensQuote = 'iseikonic_lens_quote';
    case OtherQuote = 'other_quote';
    case PerinealProbeDetailedInvoice = 'perineal_probe_detailed_invoice';
    case MedicalBedRepairDetailedInvoice = 'medical_bed_repair_detailed_invoice';
    case PhototherapyDetailedInvoice = 'phototherapy_detailed_invoice';
    case WheelchairRepairDetailedInvoice = 'wheelchair_repair_detailed_invoice';
    case OtherDetailedInvoice = 'other_detailed_invoice';
    case FootOrthosisShippingInvoice = 'foot_orthosis_shipping_invoice';
    case CochlearProcessorRepairInvoice = 'cochlear_processor_repair_invoice';
    case FacialProsthesisInvoice = 'facial_prosthesis_invoice';
    case SocketRenewalInvoice = 'socket_renewal_invoice';
    case SolidarityCoverageInvoice = 'solidarity_coverage_invoice';
    case OtherInvoice = 'other_invoice';
}
