<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `patient_erasure` de l'API.
 *
 * @property-read string $id
 * @property-read 'patient_erasure' $object
 * @property-read string $patient Le patient, `pat_…`. Effacé, il ne se lit plus.
 * @property-read 'request'|'retention' $reason À la demande du patient, ou par la purge.
 * @property-read 'completed'|'partial' $status `completed` : tout est effacé, l'identité comprise. `partial` : une part reste sous conservation, `retained` dit laquelle.
 * @property-read bool $patient_erased L'identité du patient est effacée.
 * @property-read array{claims: int, coverages: int, quotes: int, prior_agreements: int, teleservice_calls?: int, insi_batch_entries?: int, vitale_app_contexts?: int, digital_prescriptions?: int, screening_envelopes?: int} $erased Ce qui a été effacé, par type.
 * @property-read list<array{object: 'claim', id: string, reason: 'billing_retention'|'referenced', retained_until: string|null}> $retained Ce qui reste, et pourquoi : `billing_retention`, une facture signée dont le double se conserve ; `referenced`, une facture qu'une autre donnée cite encore. `retained_until` : la fin de conservation, null tant qu'aucune durée n'est réglée.
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class PatientErasure extends OphelixObject
{
    public const OBJECT_NAME = 'patient_erasure';
}
