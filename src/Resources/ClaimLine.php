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
 * @property-read string|null $transmitted_code Le code de remplacement transmis à la caisse quand `code` est un code réservé au praticien, que la table des codes prestation remplace. Null : `code` part tel quel.
 * @property-read bool $generated La prestation est ajoutée par Ophelix, d'après les règles de la facture : un supplément, un honoraire ou un complément. Elle se recalcule à chaque modification et ne se modifie pas.
 * @property-read string|null $generated_for La prestation que celle-ci complète, quand elle en suit une. Null pour une prestation saisie, ou générée en fin de facture.
 * @property-read string $service_date
 * @property-read int $quantity
 * @property-read 'flat_rate'|'mileage'|null $travel_kind La sorte d'indemnité de déplacement que porte la ligne, d'après les référentiels, à la dernière tarification : un forfait de déplacement, ou une indemnité kilométrique, dont la quantité compte des kilomètres (999 au plus). Null : toute autre prestation, dont la quantité tient en deux chiffres (99 au plus).
 * @property-read string $coefficient Le coefficient de l'acte, en chaîne décimale.
 * @property-read list<string> $modifiers Les majorations et modificateurs.
 * @property-read array<string, string|bool>|null $prescriber Le prescripteur et son ordonnance : numéros, spécialité, condition d'exercice, date, origine.
 * @property-read bool|null $no_prescription L'acte est fait sans ordonnance : la facture part avec le numéro de prescripteur fictif de la situation d'exercice. Null : le praticien ne le dit pas.
 * @property-read array{identifier?: string, key?: string, specialty_code?: string, price_zone_code?: string, convention_code?: string, fund_code?: string, tariff_contract?: string, exercise_condition?: string, rpps?: string, rpps_key?: string, structure_number?: string, practitioner?: string, practice_situation?: string, exercise_mode_code?: string}|null $executor Le salarié du praticien qui a exécuté la prestation. Nommé par sa carte (`practitioner`), il porte la copie de ce qu'elle dit, dont son mode d'exercice. Null : le praticien qui facture.
 * @property-read 'practice'|'home'|null $execution_place Où le soin a été fait. Null : au cabinet, par défaut.
 * @property-read string|null $facility_identifier L'identifiant, sur 14 chiffres, de l'établissement où le soin a été fait.
 * @property-read array<string, string>|null $technical_package L'appareil d'un forfait technique : discipline, mode de traitement, identification, installation, puissance, zone, numéro d'ordre.
 * @property-read string|null $documentary_extension Le code extension documentaire d'un acte CCAM.
 * @property-read array{activity?: string, phase?: string, association?: string, regrouping_code?: string, exceptional_refund?: bool, teeth?: list<string>, charge_supplement?: bool}|null $ccam Ce qu'un acte CCAM dit de plus que son code : activité, phase de traitement, code d'association, code de regroupement d'un acte créé, demande de remboursement exceptionnel, dents traitées, supplément de charges en cabinet. Null : l'activité 1 et la phase 0, sans association.
 * @property-read bool|null $mandatory_child_exam Le praticien facture une consultation obligatoire de l'enfant.
 * @property-read 'revalued'|'overrun'|null $child_exam_tariff Le tarif que le praticien choisit pour une consultation obligatoire de l'enfant : revalorisé sans dépassement, ou non revalorisé avec dépassement possible.
 * @property-read bool|null $child_exam_treating_doctor Le praticien est le médecin traitant de l'enfant qu'il examine.
 * @property-read array{response: 'favorable'|'no_answer'|'emergency'|'not_required', sent_on?: string, identifier?: string}|null $prior_agreement L'entente préalable de l'acte : la réponse de la caisse, la date d'envoi de la demande, son identification.
 * @property-read 'night'|'holiday'|'emergency'|null $surcharge La majoration de l'acte : nuit, dimanche ou jour férié, urgence.
 * @property-read int|null $care_session Le rang de la séance dans la journée. Null : la seule séance de sa date.
 * @property-read int|null $grouped_count Le nombre d'actes identiques du même jour que la ligne regroupe. Null : un seul.
 * @property-read int|null $mileage_reduction_rate Le taux d'abattement d'une indemnité kilométrique de l'infirmier, en pour cent. Null : le praticien ne l'a pas dit.
 * @property-read bool|null $ald_related La réponse à la question de l'ALD : l'acte est en rapport avec le protocole. Null : sans réponse.
 * @property-read bool|null $ebd_related Le soin est en lien avec un examen bucco-dentaire de prévention : fait pendant l'examen, ou dans sa suite. Null : le praticien ne le dit pas.
 * @property-read 'authorized_overrun'|'authorized_overrun_direct_agreement'|'direct_agreement'|'patient_request'|'unprescribed_travel'|'free'|'free_care_agreement'|'not_reimbursed'|null $expense_qualifier Le qualificatif de la dépense.
 * @property-read 'exempting_treatment'|'newborn_care'|'prevention_care'|'none'|null $exemption_reason Le motif médical d'exonération que le praticien donne à la prestation, ou `none` s'il retire celui qu'une facture anonymisée pose d'office. Null : il n'en dit rien.
 * @property-read list<string> $forced_rules Les contrôles que le praticien outrepasse sur cette ligne, par l'identifiant de règle que rend la validation.
 * @property-read int|null $forced_base_cents La base de remboursement que le praticien impose à un acte CCAM, en centimes.
 * @property-read int|null $forced_unit_price_cents Le prix unitaire que le praticien impose à un acte CCAM, en centimes.
 * @property-read int|null $forced_amo_amount_cents Le montant remboursable par l'assurance maladie obligatoire que le praticien impose, en centimes.
 * @property-read int|null $forced_amc_amount_cents Le montant remboursable par l'organisme complémentaire que le praticien saisit pour la prestation, en centimes. Null : il n'en saisit pas.
 * @property-read array{number: string, parameters?: list<array{id: int, value: int|float}>}|null $amc_formula La formule de calcul de la part complémentaire que le praticien choisit pour la prestation, et ses paramètres. Null : il n'en choisit pas.
 * @property-read array{cip?: string, prescribed_cip?: string, quantity?: int, pack_price_cents?: int, adjusted_price_cents?: int, liability_price_cents?: int, units_per_pack?: int, substitutable?: bool, indicator?: 'not_generic'|'generic'|'reference'|'reference_with_liability_price'|'generic_with_liability_price', prescription_mode?: string, prescription_mode_label?: string, unpacked?: bool, packs_used?: int, substitution?: 'refused'|'emergency', packaging?: 'standard'|'large', specific?: bool, lots?: list<array{number?: string, quantity?: int, unpacked?: bool, serial_number?: string}>}|null $medicine Le médicament délivré : son code CIP, la quantité, le prix de la boîte, la substitution, le déconditionnement, le conditionnement et les lots. Null : la ligne n'est pas un médicament codé.
 * @property-read array{items: list<array{code?: string, type?: 'purchase'|'maintenance'|'rental'|'shipping'|'repair'|'service'|'delivery', starts_on?: string, ends_on?: string, public_unit_price_cents?: int, tariff_cents?: int, units?: int, billed_amount_cents?: int, sale_limit_cents?: int}>}|null $lpp Les produits et prestations de la LPP facturés sous le code de la ligne : code, type, dates, prix public, tarif, unités, montant facturé, prix limite de vente. Null : la ligne n'en porte pas.
 * @property-read array{codes: list<array{code: string, order?: int}>}|null $biology Les analyses de biologie facturées sous le code de la ligne, par leur code affiné et leur numéro d'ordre dans la journée. Null : la ligne n'en porte pas.
 * @property-read int|null $forced_rate Le taux de remboursement théorique que le praticien impose, en pour cent.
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
