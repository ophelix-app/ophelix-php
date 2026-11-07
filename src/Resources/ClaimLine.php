<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `claim_line` de l'API.
 *
 * @property-read string $id
 * @property-read 'claim_line' $object
 * @property-read 'ngap'|'ccam'|'lpp'|'biology'|'medication' $nomenclature
 * @property-read string $code
 * @property-read string $service_date
 * @property-read int $quantity
 * @property-read string $coefficient Le coefficient de l'acte, en chaîne décimale.
 * @property-read list<string> $modifiers Les majorations et modificateurs.
 * @property-read array<string, string|bool>|null $prescriber Le prescripteur et son ordonnance : numéros, spécialité, condition d'exercice, date, origine.
 * @property-read 'practice'|'home'|null $execution_place Où le soin a été fait. Null : au cabinet, par défaut.
 * @property-read string|null $facility_identifier L'identifiant, sur 14 chiffres, de l'établissement où le soin a été fait.
 * @property-read array<string, string>|null $technical_package L'appareil d'un forfait technique : discipline, mode de traitement, identification, installation, puissance, zone, numéro d'ordre.
 * @property-read string|null $documentary_extension Le code extension documentaire d'un acte CCAM.
 * @property-read bool|null $mandatory_child_exam Le praticien facture une consultation obligatoire de l'enfant.
 * @property-read array{response: 'favorable'|'no_answer'|'emergency'|'not_required', sent_on?: string, identifier?: string}|null $prior_agreement L'entente préalable de l'acte : la réponse de la caisse, la date d'envoi de la demande, son identification.
 * @property-read int|null $unit_price_cents Le prix unitaire demandé, en centimes. Null : le tarif s'applique.
 * @property-read int|null $base_unit_cents Le prix unitaire retenu à la date des soins, en centimes. Null : aucun tarif connu.
 * @property-read int|null $amount_cents Le montant facturé, en centimes. Null : la ligne n'a pas de prix.
 * @property-read int|null $base_amount_cents La base de remboursement, en centimes. Null : les règles ne savent pas encore la calculer.
 * @property-read int|null $amo_amount_cents Ce que rembourse l'assurance maladie obligatoire, en centimes.
 * @property-read int|null $amc_amount_cents Ce que rembourse l'organisme complémentaire, en centimes. Zéro quand la facture n'a pas de part complémentaire, null quand elle reste inconnue.
 * @property-read int|null $reimbursement_rate Le taux de remboursement de l'assurance maladie obligatoire, en pour cent.
 * @property-read string|null $exemption_code Le justificatif d'exonération du ticket modérateur, tel que la facture le transmet.
 * @property-read list<array{rule: string, step: string, value: mixed}> $pricing_steps Les étapes du calcul de la ligne, dans l'ordre, chacune avec la règle qui l'a produite.
 * @property-read bool $livemode
 */
class ClaimLine extends OphelixObject
{
    public const OBJECT_NAME = 'claim_line';
}
