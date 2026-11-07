<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `transmission` de l'API.
 *
 * @property-read string $id
 * @property-read 'transmission' $object
 * @property-read int $number Le numéro du fichier, continu dans un mode.
 * @property-read string $route Par où le fichier part : `oct`, l'organisme concentrateur technique.
 * @property-read string|null $regime_code Le régime de l'organisme destinataire.
 * @property-read string|null $fund_code La caisse de l'organisme destinataire.
 * @property-read string $file_name
 * @property-read int $size_bytes
 * @property-read list<string> $batches Les lots du fichier. Chacun porte son accusé.
 * @property-read int|null $sent_at
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class Transmission extends OphelixObject
{
    public const OBJECT_NAME = 'transmission';
}
