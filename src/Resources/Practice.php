<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `practice` de l'API.
 *
 * @property-read string $id L'identifiant de l'organisation du cabinet.
 * @property-read 'practice' $object
 * @property-read string $name
 * @property-read int|null $attached_at Quand le cabinet s'est rattaché. Vide une fois le lien défait.
 * @property-read 'platform'|'practice' $billed_to Qui règle Ophelix pour les FSE du cabinet ce mois-ci : `platform`, la plateforme sur sa facture regroupée, ou `practice`, le cabinet lui-même à la grille de la plateforme. Le choix est celui de la plateforme, pour tous ses cabinets.
 */
class Practice extends OphelixObject
{
    public const OBJECT_NAME = 'practice';
}
