<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `screening_envelope_contents` de l'API.
 *
 * @property-read 'screening_envelope_contents' $object
 * @property-read string $screening_envelope
 * @property-read list<array{media_type: string, data: string}> $images Les quatre clichés des yeux, en base64.
 * @property-read array{media_type: string, data: string}|null $clinical_data Les données cliniques d'orientation numérisées, quand le prescripteur en a fourni.
 * @property-read string|null $report Le compte rendu de l'orthoptiste (commentaire général), facultatif.
 * @property-read array{last_name: string|null, first_name: string|null, rpps: string|null, birth_date: string|null, address: array{line: string|null, postal_code: string|null, city: string|null}|null, phone: string|null, email: string|null} $patient Les coordonnées du patient.
 * @property-read array{last_name: string|null, first_name: string|null, rpps: string|null, birth_date: string|null, address: array{line: string|null, postal_code: string|null, city: string|null}|null, phone: string|null, email: string|null} $prescriber Les coordonnées du médecin prescripteur, à qui l'ophtalmologiste adresse son compte rendu de lecture.
 * @property-read \Ophelix\Resources\ScreeningFile $administrative Le fichier des données administratives, sous la forme d'un `screening_file` lu : identification, contexte de facturation, et ce qui sert à facturer.
 * @property-read string|null $archive Le volet CRRTN tel qu'il part, `IHE_XDM.zip` en base64. Null pour une enveloppe reçue : l'archive s'efface dès ses éléments extraits.
 * @property-read 'IHE_XDM.zip'|null $archive_file_name
 * @property-read bool $livemode
 */
class ScreeningEnvelopeContents extends OphelixObject
{
    public const OBJECT_NAME = 'screening_envelope_contents';
}
