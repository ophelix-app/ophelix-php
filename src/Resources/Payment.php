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
 * @property-read string|null $emitter L'organisme qui a émis le retour, tel que son fichier le nomme.
 * @property-read string|null $payout Le virement qui le verse ou le retient, `po_…`.
 * @property-read string|null $return_code Le type de retour NOEMIE : `01` liquidation, `02`, `03` paiement ponctuel, `04` et `05` régularisation.
 * @property-read array{number: string|null, date: string|null, type: string|null, batch_number: string|null, batch_date: string|null} $invoice La facture telle que le retour la cite, avec le numéro et la date de création de son lot quand le retour les donne.
 * @property-read string|null $practitioner_number Le numéro de facturation du professionnel payé.
 * @property-read array{label: string|null, accounting_date: string|null, payer: string|null} $transfer Le virement : son libellé, qui le retrouve sur le relevé, sa date comptable et l'organisme payeur.
 * @property-read string|null $debt_reference La référence de la dette d'une retenue.
 * @property-read string|null $operation_nature `CIN` constat initial, `RPR` repaiement.
 * @property-read string|null $code Le code d'un paiement ponctuel.
 * @property-read string|null $label Le libellé d'un paiement ponctuel, tel que la caisse le donne.
 * @property-read list<array{label: string|null, nir: string|null, period: string|null, period_start: string|null, period_end: string|null, invoice_count: int|null}>|null $details Le détail d'un paiement ponctuel, une ligne par personne ouvrant droit : libellé, NIR s'il est donné, période avec ses dates de début et de fin, nombre de factures.
 * @property-read string|null $comment Le commentaire de l'organisme, s'il en donne un.
 * @property-read array<string, string|null>|null $beneficiary L'assuré et le bénéficiaire tels que le retour les cite, quand il les donne : ils aident à retrouver la facture à la main, et restent une fois le retour rapproché. Donnée de santé : sa lecture est tracée.
 * @property-read string|null $nir Le numéro d'immatriculation du bénéficiaire des soins, entier, avec sa clé, s'il est connu : celui de la facture une fois le retour rapproché, celui que cite le retour sinon. Null pour un paiement ponctuel, dont `details` porte les personnes. Donnée de santé : sa lecture est tracée.
 * @property-read string|null $insured_nir Le numéro d'immatriculation de l'assuré qui ouvre le droit, entier, avec sa clé. Donnée de santé : sa lecture est tracée.
 * @property-read int|null $matched_at
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class Payment extends OphelixObject
{
    public const OBJECT_NAME = 'payment';
}
