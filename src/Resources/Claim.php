<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `claim` de l'API.
 *
 * @property-read string $id
 * @property-read 'claim' $object
 * @property-read 'draft'|'ready'|'secured'|'batched'|'transmitted'|'acknowledged'|'paid'|'partially_paid'|'adjusted'|'rejected'|'flagged'|'canceled'|'reissued' $status
 * @property-read string|null $number Le numéro de la facture, attribué à la signature (neuf chiffres). Les retours de l'Assurance Maladie le citent.
 * @property-read string|null $replaces La facture rejetée que celle-ci corrige et remplace.
 * @property-read string|null $replaced_by La copie qui corrige celle-ci, si elle a été réémise.
 * @property-read list<string> $reissue_chain La chaîne des réémissions, de la première facture à la dernière, celle-ci comprise.
 * @property-read list<string>|null $editable Pour une copie : ce que les rejets de la facture remplacée laissent corriger (`coverage`, `context`, `lines`, `complementary`). Vide : rien à modifier, elle se signe à nouveau.
 * @property-read 'fse'|'dre' $kind
 * @property-read 'secured'|'degraded'|'sesam_sans_vitale' $mode
 * @property-read string|\Ophelix\Resources\Practitioner $practitioner L'identifiant du praticien, ou l'objet avec expand[]=practitioner.
 * @property-read string|null $practice_situation
 * @property-read string|\Ophelix\Resources\Patient $patient L'identifiant du patient, ou l'objet avec expand[]=patient.
 * @property-read string|\Ophelix\Resources\Coverage|null $coverage L'identifiant de la lecture de droits, ou l'objet avec expand[]=coverage.
 * @property-read string|\Ophelix\Resources\Batch|null $batch Le lot qui l'a emportée, ou l'objet avec expand[]=batch. Null avant la mise en lot.
 * @property-read string|null $quote Le devis dont la facture est née, `qt_…`. Null pour une facture saisie directement.
 * @property-read 'sickness'|'maternity'|'work_accident'|'free_medical_care' $insurance_nature
 * @property-read bool $third_party_amo
 * @property-read bool $third_party_amc
 * @property-read array<string, string> $context Les dates et numéros que la nature d'assurance demande.
 * @property-read array{convention?: string|null, coverage_response?: array{reference?: string, lines?: list<array{code: string, amount_cents: int}>, amount_cents?: int}|null}|null $complementary Ce que le praticien dit de la complémentaire : la convention qu'il retient, la réponse de prise en charge qu'il a reçue.
 * @property-read list<\Ophelix\Resources\ClaimLine> $lines
 * @property-read int|null $amount_cents Le total facturé, en centimes. Null tant qu'une ligne n'a pas de prix.
 * @property-read int|null $base_amount_cents La base de remboursement totale, en centimes.
 * @property-read int|null $amo_amount_cents La part obligatoire, en centimes, calculée par les règles de valorisation. Null : pas encore calculable.
 * @property-read int|null $amc_amount_cents La part complémentaire, en centimes. Zéro quand la facture n'en porte pas, null quand elle reste inconnue : `amc_pricing` dit pourquoi.
 * @property-read array{status: 'computed'|'not_applicable'|'unknown', reason: 'coverage_response'|'entered_amounts'|'pricing_service'|'rules'|'no_complementary'|'single_management_without_third_party'|'insurance_nature'|'apias'|'attack_victim'|'amo_unknown'|'complementary_undescribed'|'convention_not_selected'|'pricing_service_required', rule: string|null, convention?: string|null, conventions?: list<string>}|null $amc_pricing L'explication de la part complémentaire. `status` : `computed`, `not_applicable` (zéro) ou `unknown` (null). `reason` : d'où vient le montant, ou pourquoi il n'y en a pas. `rule` : la règle du cahier des charges qui en décide. `conventions` et `convention` : les conventions trouvées dans la table du praticien, et celle qu'il a retenue.
 * @property-read int|null $patient_amount_cents Le reste à charge de l'assuré, en centimes.
 * @property-read int|null $paid_amount_cents Ce qui a été réglé par les organismes, en centimes : la somme signée de ses paiements, régularisations comprises.
 * @property-read array{amo: 'paid'|'rejected'|'deferred'|null, amc: 'paid'|'rejected'|'deferred'|null} $returns L'état de chaque part dans les retours de paiement : `paid`, `rejected`, `deferred`, ou null tant qu'aucun retour ne l'a dit.
 * @property-read int|null $regularized_at La caisse a régularisé la facture après l'avoir payée ou rejetée.
 * @property-read string|null $rejection_code
 * @property-read array<string, string>|null $referential_versions Référentiel => version retenue pour le calcul.
 * @property-read int|null $ready_at
 * @property-read int|null $secured_at
 * @property-read int|null $transmitted_at
 * @property-read int|null $acknowledged_at
 * @property-read int|null $settled_at
 * @property-read int|null $canceled_at
 * @property-read bool $livemode
 * @property-read int|null $created
 * @property-read int|null $updated
 */
class Claim extends OphelixObject
{
    public const OBJECT_NAME = 'claim';
}
