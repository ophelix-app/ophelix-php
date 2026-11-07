<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `coverage` de l'API.
 *
 * @property-read string $id
 * @property-read 'coverage' $object
 * @property-read string|\Ophelix\Resources\Patient $patient L'identifiant du patient, ou l'objet avec expand[]=patient.
 * @property-read 'vitale_card'|'vitale_app'|'adri'|'manual' $source
 * @property-read 'open'|'closed' $rights
 * @property-read string|null $regime_code
 * @property-read string|null $fund_code
 * @property-read string|null $center_code
 * @property-read list<string> $exemptions
 * @property-read string|null $coverage_code Le code situation de la période de droits, quatre chiffres, tel que la carte ou ADRi le donne. Il fixe le taux de remboursement. Null : inconnu, et les parts de la facture ne se calculent pas.
 * @property-read array{management?: 'single'|'separate', organization?: string, contract?: string, processing_indicator?: string, convention_type?: string, secondary_criterion?: string, valid_from?: string, valid_until?: string}|null $complementary La complémentaire que porte le support. Son mode de gestion (`management`) décide de la part complémentaire : sans lui, elle reste inconnue.
 * @property-read int|null $read_at
 * @property-read string|null $valid_until
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class Coverage extends OphelixObject
{
    public const OBJECT_NAME = 'coverage';
}
