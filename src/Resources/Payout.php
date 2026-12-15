<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `payout` de l'API.
 *
 * @property-read string $id
 * @property-read 'payout' $object
 * @property-read 'pending'|'reconciled'|'discrepancy' $status `pending` : en attente du relevé. `reconciled` : rapproché d'un crédit, ou pointé à la main. `discrepancy` : un écart est signalé.
 * @property-read int $amount_cents Le montant du virement, en centimes, signé : le cumul que le retour annonce.
 * @property-read 'eur' $currency
 * @property-read string|null $statement_descriptor Ce que le relevé du compte montre du virement : la ligne 2 du libellé, sinon le libellé entier.
 * @property-read array{line_1: string|null, line_2: string|null} $label Le libellé du virement, tel que le retour le donne. La ligne 1 nomme souvent le donneur d'ordre.
 * @property-read string|null $accounting_date La date d'émission du virement, pas celle de son arrivée sur le compte.
 * @property-read string|null $payer L'organisme payeur, tel que le retour le nomme.
 * @property-read string|null $practitioner_number Le numéro de facturation du professionnel payé.
 * @property-read string|null $remittance Le fichier de retours qui l'annonce, `rem_…`.
 * @property-read int $payment_count Les paiements et retenues qui le composent.
 * @property-read int $claim_count Les factures qu'il règle.
 * @property-read int $detail_cents La somme signée de ses paiements et retenues, en centimes. Elle égale `amount_cents`, sauf écart `total_mismatch`.
 * @property-read array{liquidation_cents: int, regularization_cents: int, one_off_payment_cents: int, deduction_cents: int} $breakdown Son détail par type de mouvement, en centimes signés.
 * @property-read string|null $bank_transaction Le crédit du relevé qui lui répond, `btx_…`.
 * @property-read int|null $received_cents Le montant crédité sur le compte, en centimes. Null tant qu'aucun crédit ne lui répond.
 * @property-read string|null $arrival_date Le jour où le crédit apparaît sur le relevé.
 * @property-read 'automatic'|'manual'|null $reconciliation
 * @property-read int|null $reconciled_at
 * @property-read list<array<string, string|int|null>> $discrepancies Les écarts : `amount_mismatch` (montant reçu différent), `not_received` (absent d'un relevé qui couvre sa date), `total_mismatch` (cumul du retour faux), `unmatched_payments` (paiements qui attendent leur facture).
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class Payout extends OphelixObject
{
    public const OBJECT_NAME = 'payout';
}
