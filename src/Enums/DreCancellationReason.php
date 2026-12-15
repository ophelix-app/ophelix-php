<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum DreCancellationReason: string
{
    case AmoRejection = 'amo_rejection';
    case WrongRecipient = 'wrong_recipient';
    case WrongMemberNumber = 'wrong_member_number';
    case Replaced = 'replaced';
}
