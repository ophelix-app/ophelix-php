<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `patient_export` de l'API.
 *
 * @property-read 'patient_export' $object
 * @property-read \Ophelix\Resources\Patient $patient
 * @property-read list<\Ophelix\Resources\Coverage> $coverages Chaque lecture de droits, de la plus ancienne à la plus récente.
 * @property-read list<\Ophelix\Resources\Claim> $claims Chaque facture, avec ses prestations.
 * @property-read list<\Ophelix\Resources\Quote> $quotes
 * @property-read list<\Ophelix\Resources\PriorAgreement> $prior_agreements
 * @property-read list<\Ophelix\Resources\Payment> $payments Les paiements des caisses sur ses factures.
 * @property-read list<\Ophelix\Resources\Rejection> $rejections Les rejets de ses factures.
 * @property-read list<\Ophelix\Resources\AdriCall> $adri_calls Chaque appel au service des droits en ligne fait pour lui, fautes comprises.
 * @property-read list<\Ophelix\Resources\AldiCall> $aldi_calls Chaque appel au service des affections de longue durée fait pour lui.
 * @property-read list<\Ophelix\Resources\InsiCall> $insi_calls Chaque recherche ou vérification de son identité nationale de santé.
 * @property-read list<\Ophelix\Resources\InsiBatch> $insi_batches Les lots de vérification qui portent la sienne : son seul résultat, sans les échanges, qui portent aussi les autres.
 * @property-read list<\Ophelix\Resources\TreatingDoctorLookup> $treating_doctor_lookups Chaque consultation de son médecin traitant.
 * @property-read list<\Ophelix\Resources\TreatingDoctorDeclaration> $treating_doctor_declarations Chaque déclaration de son médecin traitant, celles faites avant que la fiche existe comprises.
 * @property-read list<\Ophelix\Resources\VitaleAppContext> $vitale_app_contexts Les contextes de l'appli carte Vitale nés de ses lectures : ses seules places, chacune à son rang.
 * @property-read list<\Ophelix\Resources\DigitalPrescription> $digital_prescriptions Les ordonnances numériques exécutées par ses factures.
 * @property-read list<\Ophelix\Resources\ComplaintReport> $complaint_reports Les rapports de réclamation de ses factures.
 * @property-read list<\Ophelix\Resources\ScreeningEnvelope> $screening_envelopes Les enveloppes de dépistage de la rétinopathie qui le concernent.
 * @property-read int $created Le moment de l'export, en secondes Unix.
 * @property-read bool $livemode
 */
class PatientExport extends OphelixObject
{
    public const OBJECT_NAME = 'patient_export';
}
