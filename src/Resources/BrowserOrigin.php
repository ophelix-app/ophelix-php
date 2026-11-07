<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `browser_origin` de l'API.
 *
 * @property-read string $id
 * @property-read 'browser_origin' $object
 * @property-read string $origin Schéma, hôte et port, comme l'en-tête `Origin` du navigateur : `https://app.exemple.fr`.
 * @property-read int|null $created
 * @property-read bool $livemode
 */
class BrowserOrigin extends OphelixObject
{
    public const OBJECT_NAME = 'browser_origin';
}
