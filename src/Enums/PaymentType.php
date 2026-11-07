<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Enums;

enum PaymentType: string
{
    case Liquidation = 'liquidation';
    case Regularization = 'regularization';
    case OneOffPayment = 'one_off_payment';
    case OneOffDeduction = 'one_off_deduction';
}
