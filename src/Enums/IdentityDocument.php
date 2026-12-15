<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum IdentityDocument: string
{
    case IdentityCard = 'identity_card';
    case Passport = 'passport';
    case ResidencePermit = 'residence_permit';
    case ElectronicIdentity = 'electronic_identity';
    case TrustedThirdParty = 'trusted_third_party';
    case VitaleApp = 'vitale_app';
    case FamilyRecordBook = 'family_record_book';
    case None = 'none';
}
