<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `usage` de l'API.
 *
 * @property-read 'usage' $object
 * @property-read string $period Le mois, à l'heure de Paris : `2026-11`.
 * @property-read bool $simulated Vrai en mode test : la consommation et la facture sont simulées sur la grille, rien ne se facture.
 * @property-read bool $open Vrai tant que le mois n'est pas clos : `total` est alors une facture prévisionnelle.
 * @property-read int $fse_count
 * @property-read list<array{specialty_code: string|null, specialty_name: string|null, fse: int, practitioners: int, unit_amount_decimal: string, average_amount_decimal: string, tier_amounts_decimal: list<string>|null, monthly_cap: int|null, capped_amount: int, amount: int}> $specialties Par spécialité : FSE, praticiens, prix unitaire en centimes décimaux (pour un éditeur, celui de la première tranche ; `tier_amounts_decimal`, ceux des trois tranches de volume ; `average_amount_decimal`, le prix moyen du mois que tirent ces tranches du volume total), plafond mensuel par praticien, ce que les plafonds retirent, montant (hors taxes pour un éditeur, toutes taxes comprises pour un cabinet). `specialty_code` null : une situation sans spécialité ; `specialty_name`, son nom en toutes lettres (« Infirmier »).
 * @property-read list<array{practitioner: string, organization: string, specialty_code: string|null, specialty_name: string|null, fse: int, amount: int, capped: bool}> $practitioners Par praticien et par spécialité : `capped` vrai quand son plafond borne son montant ; `organization`, celle du praticien, un cabinet pour une plateforme qui paie pour eux.
 * @property-read list<array{organization: string, name: string|null, fse_count: int, practitioners: int, amount: int}>|null $practices Pour une plateforme qui paie pour ses cabinets : le détail par organisation, elle comprise. Null quand la consommation est celle d'une seule organisation.
 * @property-read 'eur' $currency
 * @property-read bool $tax_inclusive Vrai pour un cabinet qui paie lui-même : ses prix et ses montants s'entendent toutes taxes comprises, et la TVA s'en extrait. Faux pour un éditeur, qui paie hors taxes.
 * @property-read int|null $invoice_cap Le plafond négocié de la facture du mois, en centimes, dans la monnaie des montants ; null sans plafond.
 * @property-read int $invoice_capped_amount Ce que le plafond de la facture retire de la somme des montants, en centimes.
 * @property-read int $subtotal
 * @property-read int $tax_rate
 * @property-read int $tax
 * @property-read int $total
 * @property-read bool $livemode
 */
class Usage extends OphelixObject
{
    public const OBJECT_NAME = 'usage';
}
