<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `claim_follow_up` de l'API.
 *
 * @property-read 'claim_follow_up' $object
 * @property-read string $claim
 * @property-read 'paid'|'rejected'|'pending'|'anomaly'|null $billing_state L'état de la facturation d'après ses retours : payée, rejetée, en cours tant qu'un retour manque ou qu'une part est différée, en anomalie quand une part est payée moins que demandé. Null pour une facture qui n'est pas partie, ou hors tiers payant.
 * @property-read array{amo: 'paid'|'rejected'|'deferred'|'awaiting'|'anomaly'|null, amc: 'paid'|'rejected'|'deferred'|'awaiting'|'anomaly'|null} $parts L'état de chaque part. `awaiting` : son retour n'est pas arrivé. `anomaly` : payée moins que demandé, régularisations comprises (elle figure aussi dans `underpaid_parts`). Null : la facture ne la demande pas en tiers payant.
 * @property-read string|null $pending_since Le jour depuis lequel la facturation est en cours, `AAAA-MM-JJ`.
 * @property-read list<'reissue'|'force_paid'|'cancel_dre'|'complaint_report'> $actions Ce que le praticien peut faire : `reissue` refaire la facture rejetée, `force_paid` tenir pour payée une part sans retour, `cancel_dre` annuler la part complémentaire auprès de son organisme, `complaint_report` réclamer sur une part de `complaint_reports` (`POST /v1/complaint_reports`).
 * @property-read list<'amo'|'amc'> $force_paid_parts Les parts qui attendent leur retour et peuvent être tenues pour payées.
 * @property-read list<'amo'|'amc'> $complaint_reports Les parts sur lesquelles un rapport de réclamation est ouvert.
 * @property-read list<'amo'|'amc'> $underpaid_parts Les parts payées moins que demandé, régularisations comprises : elles mettent la facturation en anomalie.
 * @property-read list<'amo'|'amc'> $forced_paid_parts Les parts tenues pour payées à la main, sans retour.
 * @property-read string|null $nir Le numéro d'immatriculation du bénéficiaire des soins, entier, avec sa clé, quand la carte le donne. Null pour une facture sans suivi. Donnée de santé : sa lecture est tracée.
 * @property-read string|null $insured_nir Le numéro d'immatriculation de l'assuré qui ouvre le droit, entier, avec sa clé. Null pour une facture sans suivi. Donnée de santé : sa lecture est tracée.
 * @property-read int|null $forced_paid_at
 * @property-read bool $amc_canceled La part complémentaire est annulée : sa demande d'annulation est signée. Elle ne compte plus dans l'état de la facturation.
 * @property-read array{status: 'proposed'|'secured'|'batched'|'sent', reason: 'amo_rejection'|'wrong_recipient'|'wrong_member_number'|'replaced'|null, batch: string|null, proposed_at: int|null, canceled_at: int|null}|null $dre_cancellation L'annulation de la part complémentaire auprès de son organisme, en gestion séparée. Null tant que rien ne la propose ni ne la demande. `status` : `proposed` quand elle attend la confirmation du praticien, `secured` une fois signée, `batched` dans son lot, `sent` quand ce lot est parti.
 * @property-read list<'amo_rejection'|'wrong_recipient'|'wrong_member_number'|'replaced'> $dre_cancellation_reasons Les motifs pour lesquels la part complémentaire peut s'annuler aujourd'hui. Vide : rien à annuler.
 * @property-read bool $livemode
 */
class ClaimFollowUp extends OphelixObject
{
    public const OBJECT_NAME = 'claim_follow_up';
}
