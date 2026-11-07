<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `quote_line` de l'API.
 *
 * @property-read string $id
 * @property-read 'quote_line' $object
 * @property-read 'ngap'|'ccam'|'lpp'|'biology'|'medication' $nomenclature
 * @property-read string $code
 * @property-read string $service_date La date prévue des soins, qui donne le tarif. La facture prendra celle du soin.
 * @property-read int $quantity
 * @property-read string $coefficient Le coefficient de l'acte, en chaîne décimale.
 * @property-read list<string> $modifiers
 * @property-read array<string, string|bool>|null $prescriber
 * @property-read array<string, mixed> $details Les détails d'une ligne de facture que la ligne porte déjà : lieu, établissement, forfait technique, extension documentaire.
 * @property-read int|null $unit_price_cents Le prix unitaire demandé, en centimes. Null : le tarif s'applique.
 * @property-read int|null $base_unit_cents Le prix unitaire retenu à la date prévue, en centimes.
 * @property-read int|null $amount_cents Le montant proposé, en centimes.
 * @property-read int|null $base_amount_cents La base de remboursement estimée, en centimes.
 * @property-read int|null $amo_amount_cents La part obligatoire estimée, en centimes. Null : pas encore calculable.
 * @property-read int|null $amc_amount_cents La part complémentaire estimée, en centimes. Zéro sans part complémentaire, null quand elle reste inconnue.
 * @property-read int|null $reimbursement_rate
 * @property-read string|null $exemption_code
 * @property-read list<array{rule: string, step: string, value: mixed}> $pricing_steps Les étapes de l'estimation, chacune avec la règle qui l'a produite.
 * @property-read bool $livemode
 */
class QuoteLine extends OphelixObject
{
    public const OBJECT_NAME = 'quote_line';
}
