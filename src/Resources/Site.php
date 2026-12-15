<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `site` de l'API.
 *
 * @property-read string $id
 * @property-read 'site' $object
 * @property-read string $name Le nom affiché du site.
 * @property-read 'cabinet_adeli'|'finess'|'siren'|'siret'|'cabinet_rpps'|null $structure_identifier_type
 * @property-read string|null $structure_identifier Le numéro de structure que les cartes CPS portent dans les situations de ce site : FINESS géographique, SIRET, numéro de cabinet. Une situation de ce numéro est de ce site, d'office.
 * @property-read string|null $address_line
 * @property-read string|null $postal_code
 * @property-read string|null $city
 * @property-read bool $archived Vrai une fois le site archivé : il ne prend plus de situation ni de poste.
 * @property-read int|null $archived_at
 * @property-read bool $livemode
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles.
 * @property-read int|null $created
 */
class Site extends OphelixObject
{
    public const OBJECT_NAME = 'site';
}
