<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `quote` de l'API.
 *
 * @property-read string $id
 * @property-read 'quote' $object
 * @property-read 'draft'|'open'|'accepted'|'declined'|'expired'|'invoiced'|'canceled' $status
 * @property-read string $practitioner
 * @property-read string|null $practice_situation
 * @property-read string $patient
 * @property-read string|null $coverage La lecture de droits qui a servi à estimer les parts.
 * @property-read 'sickness'|'maternity'|'work_accident'|'free_medical_care' $insurance_nature
 * @property-read bool $third_party_amo
 * @property-read bool $third_party_amc
 * @property-read array<string, string> $context Le contexte de la facture à venir, mêmes champs qu'une facture.
 * @property-read array{convention?: string|null, coverage_response?: array<string, mixed>|null}|null $complementary
 * @property-read string $valid_until Le dernier jour où le patient peut accepter le devis.
 * @property-read list<\Ophelix\Resources\QuoteLine> $lines
 * @property-read int|null $amount_cents Le total proposé, en centimes.
 * @property-read int|null $base_amount_cents La base de remboursement estimée, en centimes.
 * @property-read int|null $amo_amount_cents La part obligatoire estimée, en centimes. Null : pas encore calculable, par exemple sans code situation.
 * @property-read int|null $amc_amount_cents La part complémentaire estimée, en centimes. Zéro sans part complémentaire, null quand elle reste inconnue : `amc_pricing` dit pourquoi.
 * @property-read array{status: 'computed'|'not_applicable'|'unknown', reason: string, rule: string|null, diagnostics?: list<array{code: string, level: 'comment'|'warning'|'blocking'|'assistance', line: string|null, message: string}>, formulas?: list<array{line: string|null, number: string, label: string, parameters: list<array{id: int, label: string, type: 'amount'|'percent'|null, default: int|null}>}>}|null $amc_pricing L'explication de la part complémentaire, comme sur une facture.
 * @property-read int|null $patient_amount_cents Le reste à charge estimé de l'assuré, en centimes.
 * @property-read array<string, string>|null $referential_versions Référentiel => version retenue pour l'estimation.
 * @property-read string|null $claim La facture née du devis, `clm_…`, une fois facturé.
 * @property-read int|null $finalized_at
 * @property-read int|null $accepted_at
 * @property-read int|null $declined_at
 * @property-read int|null $expired_at
 * @property-read int|null $invoiced_at
 * @property-read int|null $canceled_at
 * @property-read bool $livemode
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles.
 * @property-read int|null $created
 * @property-read int|null $updated
 */
class Quote extends OphelixObject
{
    public const OBJECT_NAME = 'quote';
}
