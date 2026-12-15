<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;
use Ophelix\Internal\Requestor;

/**
 * Les routes `claims` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class ClaimsService extends AbstractService
{
    public readonly \Ophelix\Service\Claims\LinesService $lines;

    public function __construct(Requestor $requestor)
    {
        parent::__construct($requestor);
        $this->lines = new \Ophelix\Service\Claims\LinesService($requestor);
    }

    /**
     * Lire le suivi d'une facture.
     *
     * Où en est une facture en tiers payant d'après ses retours de paiement, part par part, et ce qui
     * peut en être fait : la refaire si elle est rejetée, tenir pour payée une part dont le retour
     * n'arrive pas, ou réclamer auprès de l'organisme.
     *
     * `GET /v1/claims/{claim}/follow_up`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ClaimFollowUp
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function followUp(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\ClaimFollowUp
    {
        return $this->request('get', $this->buildPath('/v1/claims/%s/follow_up', $claim), $params, $opts, \Ophelix\Resources\ClaimFollowUp::class);
    }

    /**
     * Tenir une facture pour payée.
     *
     * Quand le retour d'une part n'arrive pas alors que le praticien sait qu'elle a été payée : la
     * part passe à `paid` sans paiement, et la facture prend l'état que ses parts lui donnent. Une
     * part rejetée ou différée ne se force pas. Le retour, s'il arrive ensuite, fait foi. Le motif
     * (`reason`), facultatif, se lit dans le journal d'audit.
     *
     * `POST /v1/claims/{claim}/force_paid`
     *
     * @param array{part?: 'amo'|'amc'|\Ophelix\Enums\ReturnPart, reason?: string|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function forcePaid(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('post', $this->buildPath('/v1/claims/%s/force_paid', $claim), $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Annuler la part complémentaire d'une facture.
     *
     * En gestion séparée, quand la caisse rejette une facture dont l'organisme complémentaire a déjà
     * payé sa part, Ophelix prépare l'annulation de cette part et la propose
     * (`dre_cancellation.status` à `proposed`, action `cancel_dre`). Cet appel la confirme : la
     * demande d'annulation est signée sous le numéro de la facture, puis part avec le prochain lot. La
     * part est annulée dès la réponse (`amc_canceled`). Un autre motif se donne par `reason`. 409
     * quand la part n'a pas été transmise, quand son organisme n'accepte pas les annulations, ou quand
     * elle est déjà annulée.
     *
     * `POST /v1/claims/{claim}/cancel_dre`
     *
     * @param array{reason?: 'amo_rejection'|'wrong_recipient'|'wrong_member_number'|'replaced'|\Ophelix\Enums\DreCancellationReason} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ClaimFollowUp
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function cancelDre(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\ClaimFollowUp
    {
        return $this->request('post', $this->buildPath('/v1/claims/%s/cancel_dre', $claim), $params, $opts, \Ophelix\Resources\ClaimFollowUp::class);
    }

    /**
     * Lister les factures.
     *
     * Chaque facture rendue laisse une trace dans le journal d'audit.
     *
     * `GET /v1/claims`
     *
     * @param array{status?: 'draft'|'ready'|'secured'|'batched'|'transmitted'|'acknowledged'|'paid'|'partially_paid'|'adjusted'|'rejected'|'flagged'|'canceled'|'reissued'|\Ophelix\Enums\ClaimStatus, patient?: string|\Ophelix\Resources\Patient, practitioner?: string|\Ophelix\Resources\Practitioner, mode?: 'secured'|'degraded'|'sesam_sans_vitale'|\Ophelix\Enums\ClaimMode, supporting_document_status?: 'pending'|'attached'|'sent'|'acknowledged'|'rejected'|'paper'|'disc'|\Ophelix\Enums\ClaimSupportingDocumentStatus, batch?: string|\Ophelix\Resources\Batch, fund?: string, number?: string, payout?: string|\Ophelix\Resources\Payout, replaces?: string, split_from?: string, reserved_codes?: 'true'|'false'|'1'|'0'|'1'|''|'1'|'0', replacement_session?: string|\Ophelix\Resources\ReplacementSession, site?: string|\Ophelix\Resources\Site, 'created[gte]'?: int, 'created[lte]'?: int, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Claim>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/claims', $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Ouvrir un brouillon de facture.
     *
     * Un brouillon s'enregistre même incomplet. `validate` dit ce qui manque.
     *
     * `POST /v1/claims`
     *
     * @param array{practitioner: string|\Ophelix\Resources\Practitioner, patient: string|\Ophelix\Resources\Patient, kind?: 'fse'|'dre'|\Ophelix\Enums\ClaimKind, mode?: 'secured'|'degraded'|'sesam_sans_vitale'|\Ophelix\Enums\ClaimMode, insurance_nature?: 'sickness'|'maternity'|'work_accident'|'free_medical_care'|\Ophelix\Enums\ClaimInsuranceNature, third_party_amo?: bool|null, third_party_amc?: bool|null, forced_amc_total_cents?: int|null, coverage?: string|\Ophelix\Resources\Coverage, practice_situation?: string|\Ophelix\Resources\PracticeSituation, replacement_session?: string|null, context?: array{maternity_date?: string, work_accident_date?: string, work_accident_number?: string, work_accident_key?: string, work_accident_organism?: string, work_accident_support?: 'at_sheet'|'attestation'|'letter'|'statement', military_coverage_amount_cents?: int, common_law_accident?: bool, common_law_accident_date?: string, care_pathway?: 'excluded'|'emergency'|'treating_doctor'|'new_treating_doctor'|'substitute'|'recent_generalist'|'underserved_area'|'away_from_home'|'direct_access'|'outside_direct_access'|'referred_by_treating'|'referred_by_other'|'not_respected', treating_doctor_declared?: 'yes'|'no'|'unknown', referring_doctor_last_name?: string, referring_doctor_first_name?: string, treatment_series?: bool, sick_leave_days?: int, sick_leave_end_date?: string, free_care_amount_cents?: int, forced_tables?: list<string>, specific_attestation?: 'c2s'|'leaving_c2s'|'attack_victim'|null, forced_amo_service?: array{code?: string, valid_from?: string, valid_until?: string}|null, maternity_end_forced?: bool|null, anonymization_context?: 'emergency_contraception'|'thc_experiment'|'condoms'|'sexual_health'|'fictive_beneficiary'|null, anonymized?: bool|null, rights_proof?: 'none'|'attestation'|'social_security_card'|null, rights_proof_origin?: string|null, rights_label?: string|null, prescription_absence?: 'split_payment'|'prior_agreement'|null, sncf_doctor?: bool|null}, complementary?: array{patient_file?: bool, waived?: bool, coordinated_third_party?: bool, attestation?: array{issuer?: 'amo'|'amc', mutual_number?: string, amc_number?: string, convention_type?: string, secondary_criterion?: string, contract?: string, insured_identifier?: string, valid_from?: string, valid_until?: string}|null, reference_date?: 'execution'|'prescription'|'invoice'|null, forced_period?: array{valid_from?: string|null, valid_until?: string|null}|null, convention?: string|null, directory_choice?: int|null, amc_domain?: string|null, amc_formula?: array{number?: string, parameters?: list<array{id: int, value: int|float}>}|null, coverage_response?: array{reference?: string, lines?: list<array{code: string, amount_cents: int}>, amount_cents?: int}|null}|null, lines?: list<array{nomenclature: 'ngap'|'ccam'|'lpp'|'biology'|'medication'|\Ophelix\Enums\ClaimLineNomenclature, code?: string, service_date: string, quantity?: int, coefficient?: int|float, modifiers?: list<string>, unit_price_cents?: int|null, prescriber?: array{identifier?: string, key?: string, specialty_code?: string, prescribed_on?: string, exercise_condition?: 'liberal'|'salaried'|'volunteer', rpps?: string, rpps_key?: string, structure_number?: string, origin?: 'treating_doctor'|'correspondent'|'other_pathway'|'outside_pathway'|'adapted_renewal'|'identical_renewal', sncf_doctor?: bool}|null, no_prescription?: bool|null, executor?: array{identifier?: string, key?: string, specialty_code?: string, price_zone_code?: string, convention_code?: string, fund_code?: string, tariff_contract?: 'OPTAM'|'OPTAM-ACO'|'Aucun', exercise_condition?: 'liberal'|'salaried'|'volunteer', rpps?: string, rpps_key?: string, structure_number?: string, practitioner?: string|\Ophelix\Resources\Practitioner, practice_situation?: string|\Ophelix\Resources\PracticeSituation}|null, execution_place?: 'practice'|'home'|null, facility_identifier?: string|null, documentary_extension?: string|null, mandatory_child_exam?: bool|null, child_exam_tariff?: 'revalued'|'overrun'|null, child_exam_treating_doctor?: bool|null, ccam?: array{activity?: string, phase?: string, association?: string, regrouping_code?: string, exceptional_refund?: bool, teeth?: list<string>, charge_supplement?: bool}|null, technical_package?: array{discipline?: string, treatment_mode?: string, device_id?: string, installation_date?: string, power?: string, zone?: string, exam_number?: string}|null, prior_agreement?: array{response?: 'no_answer'|'favorable'|'emergency'|'not_required', sent_on?: string, identifier?: string}|null, forced_rules?: list<string>|null, forced_amo_amount_cents?: int|null, forced_amc_amount_cents?: int|null, forced_base_cents?: int|null, forced_unit_price_cents?: int|null, amc_formula?: array{number?: string, parameters?: list<array{id: int, value: int|float}>}|null, forced_rate?: int|null, surcharge?: 'night'|'holiday'|'emergency'|null, care_session?: int|null, grouped_count?: int|null, mileage_reduction_rate?: int|null, ald_related?: bool|null, ebd_related?: bool|null, expense_qualifier?: 'authorized_overrun'|'authorized_overrun_direct_agreement'|'direct_agreement'|'patient_request'|'unprescribed_travel'|'free'|'free_care_agreement'|'not_reimbursed'|null, exemption_reason?: 'exempting_treatment'|'newborn_care'|'prevention_care'|'none'|null, medicine?: array{cip?: string, prescribed_cip?: string, quantity?: int, pack_price_cents?: int, adjusted_price_cents?: int, liability_price_cents?: int, units_per_pack?: int, substitutable?: bool, indicator?: 'not_generic'|'generic'|'reference'|'reference_with_liability_price'|'generic_with_liability_price', prescription_mode?: string, prescription_mode_label?: string, unpacked?: bool, packs_used?: int, substitution?: 'refused'|'emergency', packaging?: 'standard'|'large', specific?: bool, lots?: list<array{number?: string, quantity?: int, unpacked?: bool, serial_number?: string}>}|null, lpp?: array{items?: list<array{code?: string, type?: 'purchase'|'maintenance'|'rental'|'shipping'|'repair'|'service'|'delivery', starts_on?: string, ends_on?: string, public_unit_price_cents?: int, tariff_cents?: int, billed_amount_cents?: int, units?: int, sale_limit_cents?: int}>}|null, biology?: array{codes?: list<array{code: string, order?: int}>}|null}>, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('post', '/v1/claims', $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Lire une facture.
     *
     * `GET /v1/claims/{claim}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('get', $this->buildPath('/v1/claims/%s', $claim), $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Modifier un brouillon.
     *
     * Change le contexte de facturation et retarife. Seul un brouillon se modifie.
     *
     * `PATCH /v1/claims/{claim}`
     *
     * @param array{kind?: 'fse'|'dre'|\Ophelix\Enums\ClaimKind, mode?: 'secured'|'degraded'|'sesam_sans_vitale'|\Ophelix\Enums\ClaimMode, insurance_nature?: 'sickness'|'maternity'|'work_accident'|'free_medical_care'|\Ophelix\Enums\ClaimInsuranceNature, third_party_amo?: bool|null, third_party_amc?: bool|null, forced_amc_total_cents?: int|null, coverage?: string|\Ophelix\Resources\Coverage, practice_situation?: string|\Ophelix\Resources\PracticeSituation, replacement_session?: string|null, context?: array{maternity_date?: string, work_accident_date?: string, work_accident_number?: string, work_accident_key?: string, work_accident_organism?: string, work_accident_support?: 'at_sheet'|'attestation'|'letter'|'statement', military_coverage_amount_cents?: int, common_law_accident?: bool, common_law_accident_date?: string, care_pathway?: 'excluded'|'emergency'|'treating_doctor'|'new_treating_doctor'|'substitute'|'recent_generalist'|'underserved_area'|'away_from_home'|'direct_access'|'outside_direct_access'|'referred_by_treating'|'referred_by_other'|'not_respected', treating_doctor_declared?: 'yes'|'no'|'unknown', referring_doctor_last_name?: string, referring_doctor_first_name?: string, treatment_series?: bool, sick_leave_days?: int, sick_leave_end_date?: string, free_care_amount_cents?: int, forced_tables?: list<string>, specific_attestation?: 'c2s'|'leaving_c2s'|'attack_victim'|null, forced_amo_service?: array{code?: string, valid_from?: string, valid_until?: string}|null, maternity_end_forced?: bool|null, anonymization_context?: 'emergency_contraception'|'thc_experiment'|'condoms'|'sexual_health'|'fictive_beneficiary'|null, anonymized?: bool|null, rights_proof?: 'none'|'attestation'|'social_security_card'|null, rights_proof_origin?: string|null, rights_label?: string|null, prescription_absence?: 'split_payment'|'prior_agreement'|null, sncf_doctor?: bool|null}, complementary?: array{patient_file?: bool, waived?: bool, coordinated_third_party?: bool, attestation?: array{issuer?: 'amo'|'amc', mutual_number?: string, amc_number?: string, convention_type?: string, secondary_criterion?: string, contract?: string, insured_identifier?: string, valid_from?: string, valid_until?: string}|null, reference_date?: 'execution'|'prescription'|'invoice'|null, forced_period?: array{valid_from?: string|null, valid_until?: string|null}|null, convention?: string|null, directory_choice?: int|null, amc_domain?: string|null, amc_formula?: array{number?: string, parameters?: list<array{id: int, value: int|float}>}|null, coverage_response?: array{reference?: string, lines?: list<array{code: string, amount_cents: int}>, amount_cents?: int}|null}|null, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function update(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('patch', $this->buildPath('/v1/claims/%s', $claim), $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Demander les formules de la part complémentaire.
     *
     * Interroge l'assistance du service de tarification complémentaire, à tout moment, même avant de
     * saisir un acte : les formules à choisir pour une prestation (`line`) ou pour toute la facture.
     * Rien ne change sur la facture. Sans organisme complémentaire ni mutuelle sur la facture, la
     * réponse est un 409 `conflict` sur `complementary` : renseignez-les d'abord. La liste est vide
     * quand la part complémentaire n'est pas à facturer, ou quand le service ne répond pas.
     *
     * `GET /v1/claims/{claim}/complementary-formulas`
     *
     * @param array{line?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ComplementaryFormulas
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function complementaryFormulas(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\ComplementaryFormulas
    {
        return $this->request('get', $this->buildPath('/v1/claims/%s/complementary-formulas', $claim), $params, $opts, \Ophelix\Resources\ComplementaryFormulas::class);
    }

    /**
     * Éditer un duplicata papier.
     *
     * Pour une facture rejetée qu'on ne refait pas : ce qui s'imprime sur le feuillet du praticien,
     * avec la mention « DUPLICATA ». `document` choisit la feuille de soins (`fse`) ou la demande de
     * remboursement à l'organisme complémentaire (`dre`) ; `duplicates`, sur la facture, dit lesquels
     * existent. La réponse porte le numéro d'immatriculation entier : chaque lecture est tracée. 409
     * pour une facture qui n'est pas rejetée.
     *
     * `GET /v1/claims/{claim}/duplicate`
     *
     * @param array{document?: 'fse'|'dre'|\Ophelix\Enums\DuplicateDocument, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ClaimDuplicate
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function duplicate(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\ClaimDuplicate
    {
        return $this->request('get', $this->buildPath('/v1/claims/%s/duplicate', $claim), $params, $opts, \Ophelix\Resources\ClaimDuplicate::class);
    }

    /**
     * Lire les références à porter sur l'ordonnance.
     *
     * Pour un auxiliaire médical, un pharmacien, un laboratoire ou un fournisseur : ce que le
     * professionnel imprime sur l'ordonnance papier qu'une facture signée exécute, pour la rapprocher
     * de la feuille de soins. Seule la signature reste manuscrite. La réponse porte le numéro
     * d'immatriculation entier : chaque lecture est tracée. 409 pour une facture qui n'est pas signée,
     * pour une profession qui prescrit, ou sans prestation prescrite.
     *
     * `GET /v1/claims/{claim}/prescription-references`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\PrescriptionReferences
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function prescriptionReferences(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\PrescriptionReferences
    {
        return $this->request('get', $this->buildPath('/v1/claims/%s/prescription-references', $claim), $params, $opts, \Ophelix\Resources\PrescriptionReferences::class);
    }

    /**
     * Éditer un bon d'examen.
     *
     * Pour un prélèvement adressé à un laboratoire ou à un anatomo-cytopathologiste : ce que
     * l'ordonnance ne dit pas et dont il a besoin pour facturer, tiré de la facture du praticien qui
     * prélève. L'assuré et la personne prélevée, la nature d'assurance et l'accident, la caisse et le
     * code situation au jour du prélèvement, les exonérations, la complémentaire et les tiers payants.
     * La réponse porte le numéro d'immatriculation entier : chaque lecture est tracée. 409 hors des
     * spécialités 30, 37, 39 et 40.
     *
     * `GET /v1/claims/{claim}/exam-voucher`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ExamVoucher
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function examVoucher(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\ExamVoucher
    {
        return $this->request('get', $this->buildPath('/v1/claims/%s/exam-voucher', $claim), $params, $opts, \Ophelix\Resources\ExamVoucher::class);
    }

    /**
     * Préparer le fichier du dépistage de la rétinopathie.
     *
     * Pour un orthoptiste qui a fait une rétinographie télétransmise à un ophtalmologiste (AMY 6.7) :
     * le fichier des données administratives dont l'ophtalmologiste a besoin pour facturer sa lecture
     * différée, tiré de la facture sécurisée en SESAM-Vitale ou en mode dégradé. L'identification du
     * bénéficiaire, le contexte de facturation, et le fichier XML à joindre à l'enveloppe du volet
     * CRRTN, que l'intégrateur compose et envoie par MSSanté. La réponse porte le numéro
     * d'immatriculation entier : chaque lecture est tracée. 409 sur une facture qui n'est pas
     * sécurisée ou ne porte pas l'acte.
     *
     * `GET /v1/claims/{claim}/screening-file`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ScreeningFile
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function screeningFile(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\ScreeningFile
    {
        return $this->request('get', $this->buildPath('/v1/claims/%s/screening-file', $claim), $params, $opts, \Ophelix\Resources\ScreeningFile::class);
    }

    /**
     * Valider une facture à blanc.
     *
     * Rend toutes les règles enfreintes d'un coup, avec la ligne visée, et les alertes à part. Chaque
     * constat cite l'identifiant de sa règle. Rien ne change.
     *
     * `POST /v1/claims/{claim}/validate`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ClaimValidation
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function validate(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\ClaimValidation
    {
        return $this->request('post', $this->buildPath('/v1/claims/%s/validate', $claim), $params, $opts, \Ophelix\Resources\ClaimValidation::class);
    }

    /**
     * Passer une facture à prêt.
     *
     * Un brouillon invalide répond 422 `claim_invalid`, avec les mêmes `violations` que `validate`.
     * Quand le contrôle complet des actes CCAM signale un forçage (`ccam_check.confirmation_required`
     * de `validate`), montrez-le au praticien et passez `confirm_ccam_forcings` s'il le confirme.
     *
     * `POST /v1/claims/{claim}/finalize`
     *
     * @param array{confirm_ccam_forcings?: bool} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function finalize(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('post', $this->buildPath('/v1/claims/%s/finalize', $claim), $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Rouvrir une facture prête.
     *
     * La remet en brouillon pour la corriger, par exemple après une signature refusée. Une facture
     * signée ne se rouvre pas : 409.
     *
     * `POST /v1/claims/{claim}/reopen`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function reopen(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('post', $this->buildPath('/v1/claims/%s/reopen', $claim), $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Sécuriser une facture.
     *
     * En mode test, le simulateur signe. Avec `prompt: false`, une CPS sans session carte ouverte
     * répond `card_pin_required` sans attendre la saisie du code porteur au poste. Avec l'appli carte
     * Vitale, la facture se signe sous le contexte de sa lecture ; périmé ou à bout de signatures, il
     * rend `vitale_app_context_expired` ou `vitale_app_signature_limit`, et `vitale_app_context` donne
     * le contexte d'une nouvelle authentification.
     *
     * `POST /v1/claims/{claim}/secure`
     *
     * @param array{vitale_app_context?: string|\Ophelix\Resources\VitaleAppContext, prompt?: bool} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function secure(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('post', $this->buildPath('/v1/claims/%s/secure', $claim), $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Annuler une facture.
     *
     * Possible jusqu'à la sécurisation. Une facture mise en lot ne s'annule plus.
     *
     * `POST /v1/claims/{claim}/cancel`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function cancel(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('post', $this->buildPath('/v1/claims/%s/cancel', $claim), $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Corriger et réémettre une facture rejetée.
     *
     * Copie la facture rejetée en brouillon lié à l'original (`replaces`), avec ses prestations et son
     * contexte. `editable` dit ce que les rejets laissent corriger. La copie se valide et se signe
     * comme une facture neuve, avec un nouveau numéro ; signée, elle remplace l'original, qui passe à
     * `reissued`.
     *
     * `POST /v1/claims/{claim}/reissue`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function reissue(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('post', $this->buildPath('/v1/claims/%s/reissue', $claim), $params, $opts, \Ophelix\Resources\Claim::class);
    }

    /**
     * Scinder un brouillon.
     *
     * Quand des prestations doivent se facturer séparément, la validation refuse le brouillon et
     * propose leur partage (`proposed.split`). Cet appel l'applique : le brouillon garde les
     * prestations de la première facture, les autres partent sur des brouillons nouveaux, liés à lui
     * (`split_from`, `split_into`), avec le même patient et le même contexte. Les prestations gardent
     * leur identifiant. Chaque brouillon se valide et se signe ensuite seul. Le partage est celui des
     * règles : un brouillon que rien ne fait séparer répond 409 `conflict`.
     *
     * `POST /v1/claims/{claim}/split`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function split(string $claim, array $params = [], array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('post', $this->buildPath('/v1/claims/%s/split', $claim), $params, $opts, \Ophelix\Resources\Claim::class);
    }
}
