<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `workstation_pairing_code` de l'API.
 *
 * @property-read string $id
 * @property-read 'workstation_pairing_code' $object
 * @property-read string|null $code À saisir dans l'agent. Rendu seulement à la création.
 * @property-read 'pending'|'paired'|'expired'|'cancelled' $status
 * @property-read 'waiting'|'connecting'|'stalled'|'agent_outdated'|'already_paired'|null $stage
 * @property-read int|null $previewed_at
 * @property-read array{name: string|null, platform: string|null, os_version: string|null, version: string|null, status: 'up_to_date'|'update_available'|'outdated'|null, minimum_version: string, latest_version: string}|null $agent Ce que l'agent a dit de lui en présentant le code. Vide avant.
 * @property-read string|null $current_organization L'organisation que le poste quitterait, tant que `stage` vaut `already_paired`.
 * @property-read int|null $expires_at
 * @property-read \Ophelix\Resources\Workstation|string|null $workstation Le poste appairé par ce code : son identifiant, ou l'objet par `expand[]=workstation`.
 * @property-read int|null $created
 * @property-read bool $livemode
 */
class WorkstationPairingCode extends OphelixObject
{
    public const OBJECT_NAME = 'workstation_pairing_code';
}
