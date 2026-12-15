<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `complaint_report_contents` de l'API.
 *
 * @property-read 'complaint_report_contents' $object
 * @property-read string $complaint_report
 * @property-read string $file_name
 * @property-read int $size_bytes
 * @property-read string|null $contents Le fichier chiffré, en base64.
 * @property-read bool $livemode
 */
class ComplaintReportContents extends OphelixObject
{
    public const OBJECT_NAME = 'complaint_report_contents';
}
