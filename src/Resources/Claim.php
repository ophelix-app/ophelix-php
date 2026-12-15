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
 * @property-read string|null $split_from La facture dont celle-ci est née, quand ses prestations ont dû se facturer séparément (`split`).
 * @property-read list<string> $split_into Les factures nées de celle-ci par `split`, dans l'ordre de leur naissance.
 * @property-read list<string> $digital_prescriptions Les ordonnances numériques que la facture exécute, `dpr_…` : rattachées avant la signature, leur exécution se déclare à la signature.
 * @property-read list<string> $reissue_chain La chaîne des réémissions, de la première facture à la dernière, celle-ci comprise.
 * @property-read list<string>|null $editable Pour une copie : ce que les rejets de la facture remplacée laissent corriger (`coverage`, `context`, `lines`, `complementary`). Vide : rien à modifier, elle se signe à nouveau.
 * @property-read 'fse'|'dre' $kind
 * @property-read 'secured'|'degraded'|'sesam_sans_vitale' $mode Le mode de sécurisation : demandé sur un brouillon, retenu par les règles dès que la facture est prête. `degraded` : la CPS seule signe, Vitale absente ou illisible ; `sesam_sans_vitale` : la CPS seule, pour un acte à distance.
 * @property-read 'pending'|'attached'|'sent'|'acknowledged'|'rejected'|'paper'|'disc'|null $supporting_document_status
 * @property-read string|\Ophelix\Resources\Practitioner $practitioner L'identifiant du praticien, ou l'objet avec expand[]=practitioner.
 * @property-read string|null $practice_situation
 * @property-read bool $reserved_codes Vrai quand une prestation au moins a été saisie sous un code réservé au praticien : sa ligne porte `transmitted_code`.
 * @property-read string|null $replacement_session La session de remplacement sous laquelle la facture part, `rps_…` : `practitioner` est alors le remplaçant qui signe, et `practice_situation` une situation du titulaire. Null hors remplacement.
 * @property-read string|\Ophelix\Resources\Patient $patient L'identifiant du patient, ou l'objet avec expand[]=patient.
 * @property-read string|\Ophelix\Resources\Coverage|null $coverage L'identifiant de la lecture de droits, ou l'objet avec expand[]=coverage.
 * @property-read string|\Ophelix\Resources\Batch|null $batch Le lot qui l'a emportée, ou l'objet avec expand[]=batch. Null avant la mise en lot.
 * @property-read array{batch: string|null, rejected_at: int|null, rejection_code: string|null}|null $dre La demande de remboursement (DRE) signée avec la facture, pour la part complémentaire en gestion séparée. Null sans DRE. `batch` : le lot de DRE qui l'emporte, à part de celui de la feuille de soins. `rejected_at` et `rejection_code` : la DRE seule est rejetée, par l'accusé négatif de son lot (`arl_negative`) ou parce que son lot est traité à la main (`batch_handled_manually`) ; la facture garde l'état de sa feuille de soins.
 * @property-read array{status: 'sent'|'on_hold'|'acknowledged'|'rejected', rejected_at: int|null, rejection_code: string|null}|null $dre_oct La part complémentaire envoyée par l'OCT d'Ophelix, quand il éclate la facture pour l'organisme complémentaire. Null quand la facture n'a pas été éclatée. `status` : `sent`, elle attend l'accusé de l'organisme complémentaire ; `on_hold`, le réseau la garde pendant une indisponibilité de l'organisme ; `acknowledged`, l'organisme l'a acquittée ; `rejected`, elle est refusée et se remet sur papier (`duplicates` contient alors `dre`). `rejected_at` et `rejection_code` : quand et pourquoi (`arl_negative`, `undelivered`, `unacknowledged`, `acknowledgment_wait_expired`, ou le code du rejet du fichier). La facture garde l'état de sa feuille de soins.
 * @property-read list<'fse'|'dre'> $duplicates Les duplicatas papier que la facture laisse éditer par `GET /v1/claims/{id}/duplicate` : `fse` pour une feuille de soins rejetée, `dre` quand sa demande de remboursement l'est. Vide tant que rien n'est rejeté.
 * @property-read string|null $quote Le devis dont la facture est née, `qt_…`. Null pour une facture saisie directement.
 * @property-read 'sickness'|'maternity'|'work_accident'|'free_medical_care' $insurance_nature
 * @property-read bool $third_party_amo
 * @property-read bool|null $third_party_amc Le tiers payant sur la part complémentaire. Null : le praticien n'a pas choisi, et la part complémentaire ne se tarife pas.
 * @property-read int|null $forced_amc_total_cents Le total de la part complémentaire que le praticien impose à la facture, en centimes. Null : le total est celui que la facture calcule.
 * @property-read array{amo: array{applied: bool, source: 'practitioner'|'rules'|'default', proposed: bool|null, reason: 'c2s'|'leaving_c2s'|'state_medical_aid'|'attack_victim'|'free_care'|'rights_expired'|'work_accident'|'maternity'|'on_call_care'|'health_center'|'emergency_contraception'|'long_term_condition'|'sexual_health'|'child_mandatory_visit'|'abortion'|'anonymized'|'permanent_migrant'|'no_vitale_card'|'remote_monitoring'|'vitale_card'|'setting_off'|null, mandatory: bool, forced: bool}, amc: array{applied: bool|null, proposed: bool|null, reason: 'c2s'|'state_medical_aid'|'no_processing_indicator'|null, open_service: 'third_party'|'no_third_party'|'both'|'none'|null, convention_agreement: 'third_party'|'no_third_party'|null}}|null $third_party_decision Le tiers payant de chaque part, tel que les règles le décident, et pourquoi. Null tant que la facture n'a pas été tarifée. `amo.applied` vaut `third_party_amo`. `amo.source` dit d'où il vient : `practitioner` (le champ a été donné), `rules` (les règles ont décidé) ou `default` (elles ne concluent pas : pas de tiers payant). `amo.proposed` et `amo.reason` : ce que les règles retiennent et leur motif, même quand le praticien a choisi autrement. `amo.mandatory` : le motif impose le tiers payant, que le patient peut seul refuser. `amo.forced` : le tiers payant est gardé malgré des droits échus, la facture part avec un forçage. `amc.applied` vaut `third_party_amc`, toujours un choix : null tant que le praticien n'a pas choisi. `amc.proposed` et `amc.reason` : ce que les règles proposent. `amc.open_service` : ce que l'organisme complémentaire ouvre au bénéficiaire. `amc.convention_agreement` : le type d'accord de la convention retenue.
 * @property-read array<string, string> $context Les dates et numéros que la nature d'assurance demande.
 * @property-read array{convention?: string|null, directory_choice?: int|null, amc_domain?: string|null, coverage_response?: array{reference?: string, lines?: list<array{code: string, amount_cents: int}>, amount_cents?: int}|null, attestation?: array{issuer: 'amo'|'amc', mutual_number?: string, amc_number?: string, convention_type?: string, contract?: string, insured_identifier?: string, valid_from?: string, valid_until?: string, secondary_criterion?: string}|null, waived?: bool, coordinated_third_party?: bool, patient_file?: bool, reference_date?: 'execution'|'prescription'|'invoice'|null, forced_period?: array{valid_from?: string|null, valid_until?: string|null}|null}|null $complementary Ce que le praticien dit de la complémentaire : la fiche du patient qu'il prend pour support, la convention qu'il retient, la réponse de prise en charge qu'il a reçue, l'attestation que le patient présente, s'il renonce à la part complémentaire, le tiers payant coordonné, la date à laquelle les droits se jugent, la période de droits qu'il corrige et le domaine conventionnel qu'il choisit pour chercher l'adresse de la part complémentaire.
 * @property-read list<\Ophelix\Resources\ClaimLine> $lines
 * @property-read int|null $amount_cents Le total facturé, en centimes. Null tant qu'une ligne n'a pas de prix.
 * @property-read int|null $base_amount_cents La base de remboursement totale, en centimes.
 * @property-read int|null $amo_amount_cents La part obligatoire, en centimes, calculée par les règles de valorisation. Null : pas encore calculable.
 * @property-read int|null $amc_amount_cents La part complémentaire, en centimes. Zéro quand la facture n'en porte pas, null quand elle reste inconnue : `amc_pricing` dit pourquoi.
 * @property-read array{status: 'computed'|'not_applicable'|'unknown', reason: 'coverage_response'|'entered_amounts'|'pricing_service'|'rules'|'no_complementary'|'single_management_without_third_party'|'insurance_nature'|'apias'|'attack_victim'|'waived'|'amo_unknown'|'complementary_undescribed'|'convention_not_selected'|'entered_amounts_required'|'pricing_service_required'|'pricing_service_blocked', rule: string|null, convention?: string|null, conventions?: list<string>, diagnostics?: list<array{code: string, level: 'comment'|'warning'|'blocking'|'assistance', line: string|null, message: string}>, formulas?: list<array{line: string|null, number: string, label: string, parameters: list<array{id: int, label: string, type: 'amount'|'percent'|null, default: int|float|null}>}>, applied_formulas?: list<array{line: string|null, number: string, label: string|null, parameters: list<array{id: int, value: int|float|null}>}>, directory?: array{status: 'answered'|'several'|'too_many'|'unknown_convention_type'|'failed', calls: int, called_at: int|null, answers: list<array{position: int, convention_type?: string, secondary_criterion?: string, network?: string}>}, domain_proposals?: list<array{code: string, label: string|null}>, domain?: string|null}|null $amc_pricing L'explication de la part complémentaire. `status` : `computed`, `not_applicable` (zéro) ou `unknown` (null). `reason` : d'où vient le montant, ou pourquoi il n'y en a pas. `rule` : la règle du cahier des charges qui en décide. `conventions` et `convention` : les conventions trouvées dans la table du praticien, et celle qu'il a retenue. `diagnostics` : ce que le service de tarification complémentaire signale, par prestation (`line`) ou pour la facture (`line` null) ; `blocking` et `assistance` laissent la part inconnue (`pricing_service_blocked`). `formulas` : les formules de calcul que le service laisse choisir pour une prestation (`lines[].amc_formula`), avec leurs paramètres : `amount` en centimes, `percent` en pour cent. Un commentaire (`comment`) ne figure pas quand la situation les masque (`settings.hide_comment_diagnostics`). `applied_formulas` : la formule que le service a appliquée, par prestation ou pour la facture (`line` null), ses paramètres valorisés (centimes pour un montant, pour cent pour un taux), et son libellé avec ces valeurs, null quand la situation le masque (réglage d'affichage des libellés de formule). `directory` : en gestion séparée, la dernière réponse de l'Annuaire des complémentaires, qui adresse la part avant toute convention. `status` : `answered` (une adresse), `several` (à choisir par `complementary.directory_choice`), `too_many` et `unknown_convention_type` (critères de l'attestation à revoir), `failed` (la table des conventions prend le relais). `calls` : le nombre d’appels de la facture, `called_at` : l’instant du dernier. Absent quand l'Annuaire n'a pas été appelé. `domain_proposals` : en gestion séparée, les domaines conventionnels (code et libellé) qui conviennent au praticien quand il y en a plusieurs ; l'Annuaire n'est appelé qu'une fois l'un d'eux choisi (`complementary.amc_domain`) ou réglé sur la situation. `domain` : celui qui est retenu, null tant que rien n'est choisi. Absents quand un seul domaine convient.
 * @property-read int|null $patient_amount_cents Le reste à charge de l'assuré, en centimes.
 * @property-read int|null $paid_amount_cents Ce qui a été réglé par les organismes, en centimes : la somme signée de ses paiements, régularisations comprises.
 * @property-read array{amo: 'paid'|'rejected'|'deferred'|null, amc: 'paid'|'rejected'|'deferred'|null} $returns L'état de chaque part dans les retours de paiement : `paid`, `rejected`, `deferred`, ou null tant qu'aucun retour ne l'a dit.
 * @property-read list<'amo'|'amc'> $forced_paid_parts Les parts tenues pour payées à la main, sans retour de paiement.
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
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles.
 * @property-read int|null $created
 * @property-read int|null $updated
 */
class Claim extends OphelixObject
{
    public const OBJECT_NAME = 'claim';
}
