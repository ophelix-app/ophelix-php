<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `supporting_document_disc_file` de l'API.
 *
 * @property-read 'supporting_document_disc_file' $object
 * @property-read string $supporting_document_disc Le disque, `sdd_…`.
 * @property-read 'application/zip' $content_type Toujours `application/zip`.
 * @property-read string $file_name
 * @property-read int $size_bytes
 * @property-read string $contents L'archive, encodée en base 64 : à extraire à la racine du disque.
 */
class SupportingDocumentDiscFile extends OphelixObject
{
    public const OBJECT_NAME = 'supporting_document_disc_file';
}
