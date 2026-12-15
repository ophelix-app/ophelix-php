<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `bank_transaction` de l'API.
 *
 * @property-read string $id
 * @property-read 'bank_transaction' $object
 * @property-read 'matched'|'unmatched' $status `matched` : rattaché à un virement. `unmatched` : aucun virement annoncé ne lui répond encore.
 * @property-read int $amount_cents Le montant crédité, en centimes.
 * @property-read 'eur' $currency
 * @property-read string $booked_on Le jour de comptabilisation sur le relevé.
 * @property-read string $label Le libellé du relevé.
 * @property-read string|null $counterparty Le donneur d'ordre, quand le relevé le donne.
 * @property-read string|null $reference La référence de bout en bout, ou celle de la banque.
 * @property-read string|null $account_last4 Les quatre derniers chiffres du compte crédité.
 * @property-read 'statement'|'manual' $source
 * @property-read string|null $payout Le virement qu'il règle, `po_…`.
 * @property-read string|null $bank_statement Le relevé qui l'a apporté, `bst_…`. Null pour une saisie à la main.
 * @property-read int|null $matched_at
 * @property-read bool $livemode
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles.
 * @property-read int|null $created
 */
class BankTransaction extends OphelixObject
{
    public const OBJECT_NAME = 'bank_transaction';
}
