<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `claim_import` de l'API.
 *
 * @property-read string $id
 * @property-read 'claim_import' $object
 * @property-read 'hprim' $format
 * @property-read string $practitioner
 * @property-read list<array{claim: string, patient: string, line: int, file_number: string|null, request_number: string|null, lines: int}> $claims Les factures ouvertes en brouillon, une par segment FAC : la facture, son patient, la ligne du message où commence la FAC, ses numéros de dossier (20.3) et de demande (20.4), et son nombre de prestations.
 * @property-read list<array{line: int, segment: string, rank: string|null, field: string|null, reason: 'patient_not_found'|'patient_ambiguous'|'patient_unidentified'|'insurance_nature_unknown'|'service_date_invalid'|'incomplete_request'|'no_billable_line'|'amount_only'|'modifier_not_supported'|'catalogue_not_supported'|'line_invalid'|'out_of_place'}> $refusals Ce qui n'a pas donné de facture ou de prestation, adressé comme un segment ERR : ligne du message, type et rang du segment, champ en cause, et la raison.
 * @property-read list<array{line: int, segment: string, rank: string|null, field: string|null, reason: 'segment_ignored'|'biology_codes_not_carried'}> $warnings Ce qui est passé, mais pas tout entier : segment ignoré, codes détaillés de biologie non repris.
 * @property-read int $claims_count
 * @property-read int $lines_count
 * @property-read int $refusals_count
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class ClaimImport extends OphelixObject
{
    public const OBJECT_NAME = 'claim_import';
}
