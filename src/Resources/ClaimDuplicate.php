<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `claim_duplicate` de l'API.
 *
 * @property-read 'claim_duplicate' $object
 * @property-read string $claim
 * @property-read 'fse'|'dre' $document Ce que le duplicata double : la feuille de soins (`fse`), pour l'assuré ou sa caisse, ou la demande de remboursement (`dre`), pour l'organisme complémentaire.
 * @property-read 'DUPLICATA' $mention La mention que le feuillet doit porter.
 * @property-read string|null $reason Pourquoi la facture ne part pas : son `rejection_code`, ou celui de sa DRE quand elle seule est rejetée.
 * @property-read string|null $number Le numéro de la facture.
 * @property-read string|null $date Le jour de la signature, `AAAA-MM-JJ`.
 * @property-read array{first_name: string, last_name: string, birth_date: string|null, rank: int, nir: string|null} $beneficiary La personne soignée. `nir` : son propre numéro, clé comprise, quand la couverture le donne.
 * @property-read array{first_name: string|null, last_name: string|null, nir: string} $insured L'assuré qui ouvre droit, avec son numéro d'immatriculation entier, clé comprise. Ses nom et prénom sont null quand il est la personne soignée.
 * @property-read string|null $organism L'organisme à qui le duplicata s'adresse : régime, caisse et centre pour la feuille de soins, numéro de l'organisme complémentaire pour la DRE. Null s'il n'est pas connu.
 * @property-read array{first_name: string, last_name: string, identifier: string, billing_number: string|null, structure: string|null}|null $practitioner Le praticien qui a signé la facture.
 * @property-read 'sickness'|'maternity'|'work_accident'|'free_medical_care' $insurance_nature
 * @property-read array<string, string> $context Les dates et numéros que la nature d'assurance demande.
 * @property-read bool $third_party_amo
 * @property-read bool|null $third_party_amc
 * @property-read list<array{service_date: string, code: string, nomenclature: 'ngap'|'ccam'|'lpp'|'biology'|'medication', quantity: int, coefficient: string, amount_cents: int|null}> $lines Les prestations, dans l'ordre de la facture. Pour la DRE qui accompagne une feuille de soins, `amount_cents` est la part complémentaire.
 * @property-read int|null $amount_cents Le total que le duplicata demande, en centimes : celui de la facture, ou la part complémentaire pour la DRE qui accompagne une feuille de soins.
 * @property-read bool $livemode
 */
class ClaimDuplicate extends OphelixObject
{
    public const OBJECT_NAME = 'claim_duplicate';
}
