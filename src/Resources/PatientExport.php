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
 * @property-read int $created Le moment de l'export, en secondes Unix.
 * @property-read bool $livemode
 */
class PatientExport extends OphelixObject
{
    public const OBJECT_NAME = 'patient_export';
}
