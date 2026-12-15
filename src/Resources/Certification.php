<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `certification` de l'API.
 *
 * @property-read 'certification' $object
 * @property-read string $service Le service, comme `x-ophelix-certifications` le nomme : `sesam_vitale`, `vitale_app`, `adri`, `insi`, `dmti`, `imti`, `aldi`.
 * @property-read bool $requested Si l'organisation l'a demandé dans son dossier.
 * @property-read string $integration_mode `hosted` (mode apparent, page hébergée par Ophelix), `components` (mode semi-masqué, composants embarqués) ou `api` (mode masqué, API seule). Vide s'il n'est pas demandé.
 * @property-read string $status `testing`, `tests_validated`, `certified`, `open` ou `closed`. Vide s'il n'est pas demandé.
 * @property-read array{total: int, validated: int} $tests Tests du plan : leur nombre, et combien sont validés.
 * @property-read string $opened Quand le service s'est ouvert en production.
 * @property-read string $closed Quand il s'est fermé, et pourquoi.
 * @property-read string $close_reason
 */
class Certification extends OphelixObject
{
    public const OBJECT_NAME = 'certification';
}
