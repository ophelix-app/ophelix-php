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
 * @property-read \Ophelix\Resources\Workstation|string|null $workstation Le poste que la page pilote : son identifiant, ou l'objet par `expand[]=workstation`. Vide tant qu'elle ne s'est pas associée.
 * @property-read list<string> $components Les composants embarqués que la page peut afficher.
 * @property-read string|null $practitioner Le praticien qui facture depuis la page, s'il a été nommé à l'ouverture.
 * @property-read list<string> $claims Les factures que la page peut lire : celles nommées à l'ouverture et celles qu'elle a créées.
 * @property-read int|null $linked_at
 * @property-read int|null $expires_at
 * @property-read int|null $created
 * @property-read bool $livemode
 */
class BrowserSession extends OphelixObject
{
    public const OBJECT_NAME = 'browser_session';
}
