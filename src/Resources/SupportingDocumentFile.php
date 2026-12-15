<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `supporting_document_file` de l'API.
 *
 * @property-read 'supporting_document_file' $object
 * @property-read string $supporting_document La pièce, `sdoc_…`.
 * @property-read 'application/pdf' $content_type Toujours `application/pdf`.
 * @property-read int $size_bytes
 * @property-read string $contents Le PDF, encodé en base 64.
 */
class SupportingDocumentFile extends OphelixObject
{
    public const OBJECT_NAME = 'supporting_document_file';
}
