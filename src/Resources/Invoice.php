<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `invoice` de l'API.
 *
 * @property-read string $id
 * @property-read 'invoice' $object
 * @property-read 'usage'|'entry_fee'|'late_fees' $kind `usage` : les FSE d'un mois ; `entry_fee` : les frais d'entrée des services d'une demande ; `late_fees` : les pénalités de retard d'un impayé.
 * @property-read string|null $number Le numéro légal, donné à l'émission ; null tant que la facture n'est pas émise.
 * @property-read 'draft'|'open'|'paid'|'uncollectible'|'void' $status `draft` (pas encore émise), `open` (à payer), `paid`, `uncollectible`, `void`.
 * @property-read string|null $period Le mois d'usage facturé, `2026-11` ; null pour des frais d'entrée.
 * @property-read string|null $entry_fee Les premiers frais d'entrée facturés, `ef_…` ; null pour l'usage. `entry_fees` les nomme tous.
 * @property-read list<string> $entry_fees Tous les frais d'entrée que la facture porte, un par service : ceux d'une même demande se facturent ensemble. Vide pour l'usage.
 * @property-read string $currency
 * @property-read int $fse_count Le nombre de FSE facturées.
 * @property-read list<array{description: string, specialty_code: string|null, quantity: int, unit_amount_decimal: string|null, monthly_cap: int|null, capped_amount: int, amount: int, late_fee: array{kind: string, base: int|null, rate: int|null, days: int|null}|null}> $lines Une ligne par spécialité : nombre de FSE, prix unitaire en centimes (décimal, il peut descendre sous le centime ; pour un éditeur, le prix moyen du mois que tirent ses tranches de son volume total), plafond mensuel par praticien, ce que les plafonds ont retiré, montant (toutes taxes comprises si `tax_inclusive`). Un plafond négocié sur la facture ajoute une ligne négative, « Plafond mensuel négocié ». Pour des frais de retard, `late_fee` dit le calcul : `interest` (la base TTC, le taux annuel en points de base et les jours) ou `recovery_fee`, l'indemnité forfaitaire.
 * @property-read list<array{organization: string|null, name: string|null, fse_count: int, practitioners: int, amount: int}>|null $practices Pour une facture regroupée d'une plateforme qui paie pour ses cabinets : une ligne par organisation, la plateforme comprise, avec ses FSE, ses praticiens et son montant hors taxes. Null pour une facture d'une seule organisation.
 * @property-read int $subtotal Hors taxes, en centimes.
 * @property-read int $tax_rate Le taux de TVA, en points de base : 2000 font 20 %.
 * @property-read bool $tax_inclusive Vrai pour la facture d'un cabinet : les montants des lignes comprennent la TVA, que `tax` en extrait. `subtotal` reste hors taxes.
 * @property-read int $tax
 * @property-read int $total Toutes taxes comprises, en centimes.
 * @property-read string|null $hosted_invoice_url La page de la facture chez notre prestataire de paiement : la payer, la télécharger.
 * @property-read string|null $invoice_pdf
 * @property-read int|null $issued
 * @property-read int|null $due
 * @property-read int|null $paid
 * @property-read string|null $late_fees_invoice La facture de pénalités de retard de cet impayé, `in_…` ; null sans pénalités.
 * @property-read string|null $penalized_invoice Pour une facture de pénalités, l'impayé qu'elle sanctionne, `in_…` ; null sinon.
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class Invoice extends OphelixObject
{
    public const OBJECT_NAME = 'invoice';
}
