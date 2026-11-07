<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `browser_session` de l'API.
 *
 * @property-read string $id
 * @property-read 'browser_session' $object
 * @property-read string|null $client_secret À passer à la page, qui le donne au composant navigateur. Rendu seulement à la création.
 * @property-read string $origin La seule origine d'où la page peut s'en servir.
 * @property-read string|null $workstation Le poste que la page pilote : son identifiant, ou l'objet par `expand[]=workstation`. Vide tant qu'elle ne s'est pas associée.
 * @property-read int|null $linked_at
 * @property-read int|null $expires_at
 * @property-read int|null $created
 * @property-read bool $livemode
 */
class BrowserSession extends OphelixObject
{
    public const OBJECT_NAME = 'browser_session';
}
