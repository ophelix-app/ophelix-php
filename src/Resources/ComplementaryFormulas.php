<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `complementary_formulas` de l'API.
 *
 * @property-read 'complementary_formulas' $object
 * @property-read string $claim
 * @property-read string|null $line La prestation demandée. Null : la demande vaut pour toute la facture.
 * @property-read list<array{code: string, level: 'comment'|'warning'|'blocking'|'assistance', line: string|null, message: string}> $diagnostics Ce que le service signale en répondant, comme `amc_pricing.diagnostics`.
 * @property-read list<array{line: string|null, number: string, label: string, parameters: list<array{id: int, label: string, type: 'amount'|'percent'|null, default: int|float|null}>}> $formulas Les formules de calcul à choisir (`lines[].amc_formula`), avec leurs paramètres : `amount` en centimes, `percent` en pour cent.
 */
class ComplementaryFormulas extends OphelixObject
{
    public const OBJECT_NAME = 'complementary_formulas';
}
