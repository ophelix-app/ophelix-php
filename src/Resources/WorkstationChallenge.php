<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `workstation_challenge` de l'API.
 *
 * @property-read 'workstation_challenge' $object
 * @property-read string $challenge À remettre à l'agent du poste (`POST http://127.0.0.1:7421/attest`), puis à joindre en `Ophelix-Workstation-Proof`.
 * @property-read int|null $expires_at L'agent doit l'avoir attesté avant ce moment.
 * @property-read int $proof_ttl Une fois attesté, la preuve vaut ce nombre de secondes, pour ce poste seul.
 * @property-read bool $livemode
 */
class WorkstationChallenge extends OphelixObject
{
    public const OBJECT_NAME = 'workstation_challenge';
}
