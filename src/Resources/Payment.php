<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `payment` de l'API.
 *
 * @property-read string $id
 * @property-read 'payment' $object
 * @property-read 'liquidation'|'regularization'|'one_off_payment'|'one_off_deduction' $type
 * @property-read 'amo'|'amc'|null $part
 * @property-read int $amount_cents Le montant, en centimes, signé : négatif pour une retenue ou un indu.
 * @property-read int|null $requested_cents Ce que la facture demandait pour cette part, en centimes.
 * @property-read string|null $claim La facture qu'il règle. Null s'il n'en suit aucune, ou s'il attend un rapprochement à la main.
 * @property-read bool $matched Rapproché d'une facture, ou ponctuel. `false` : à rapprocher à la main.
 * @property-read string $remittance
 * @property-read string|null $return_code Le type de retour NOEMIE : `01` liquidation, `02`, `03` paiement ponctuel, `04` et `05` régularisation.
 * @property-read array{number: string|null, date: string|null, type: string|null} $invoice La facture telle que le retour la cite.
 * @property-read string|null $practitioner_number Le numéro de facturation du professionnel payé.
 * @property-read array{label: string|null, accounting_date: string|null, payer: string|null} $transfer Le virement : son libellé, qui le retrouve sur le relevé, sa date comptable et l'organisme payeur.
 * @property-read string|null $debt_reference La référence de la dette d'une retenue.
 * @property-read string|null $operation_nature `CIN` constat initial, `RPR` repaiement.
 * @property-read string|null $code Le code d'un paiement ponctuel.
 * @property-read string|null $label Le libellé d'un paiement ponctuel, tel que la caisse le donne.
 * @property-read array<string, string|null>|null $beneficiary L'assuré et le bénéficiaire lus dans un retour non rapproché, pour retrouver la facture à la main. Null une fois rapproché.
 * @property-read int|null $matched_at
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class Payment extends OphelixObject
{
    public const OBJECT_NAME = 'payment';
}
