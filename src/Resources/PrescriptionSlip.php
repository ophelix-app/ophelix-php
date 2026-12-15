<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `prescription_slip` de l'API.
 *
 * @property-read 'prescription_slip' $object
 * @property-read string $practitioner
 * @property-read string $practice_situation
 * @property-read string|null $billing_number Le numéro de facturation du praticien, en tête de chaque bordereau.
 * @property-read int $created
 * @property-read list<array{regime_group: 'general'|'agricultural'|'self_employed'|'local_mutual_sections'|'other', agricultural_scheme: 'msa'|'gamex'|null, regimes: list<array{regime_code: string|null, organisms: list<array{fund_code: string|null, center_code: string|null, batches: list<array{id: string, number: string, created: int|null, claims: list<array{id: string, invoice_number: string, nir: string|null, last_name: string|null, first_name: string|null, birth_date: string|null, amount_cents: int|null, payee: 'A'|'TP'|'TPO'|'TPC'|null, prescription_absence: 'PFR'|'AP'|null, prescription_enclosed: bool}>}>}>}>, claim_count: int, prescription_count: int}> $slips Un bordereau par groupe de régimes : régime général, régime agricole, indépendants, sections locales mutualistes, et un seul pour tous les autres. Le régime agricole en a deux, la MSA et le GAMEX, que `agricultural_scheme` distingue (`msa`, `gamex`, null hors du régime agricole). Dans un régime, les organismes par numéro croissant, leurs lots dans l'ordre de leur création, les factures par numéro. `payee` dit à qui va le règlement : `A` l'assuré, `TP` tiers payant sur les deux parts, `TPO` sur la part obligatoire seule, `TPC` sur la part complémentaire seule. `prescription_absence` dit pourquoi l'ordonnance n'est pas jointe : `PFR` paiement fractionné, `AP` partie avec une demande d'accord préalable. `nir` est le numéro d'immatriculation entier de l'assuré.
 */
class PrescriptionSlip extends OphelixObject
{
    public const OBJECT_NAME = 'prescription_slip';
}
