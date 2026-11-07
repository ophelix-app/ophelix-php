<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `workstation` de l'API.
 *
 * @property-read string $id
 * @property-read 'workstation' $object
 * @property-read string $name
 * @property-read 'macos'|'windows'|'linux' $platform
 * @property-read string|null $os_version
 * @property-read string $agent_version
 * @property-read 'up_to_date'|'update_available'|'outdated' $agent_status
 * @property-read bool $online Le poste a remonté son état il y a moins de 45 secondes, et n'est pas révoqué.
 * @property-read 'online'|'offline'|'revoked' $status
 * @property-read list<array{name: string, slots: list<array{index: int, reader_name: string, card: array{kind: 'cps'|'vitale'|'unknown'}|null}>}> $readers Le dernier état remonté : pour chaque lecteur, ses fentes et le genre de la carte.
 * @property-read int|null $last_seen_at
 * @property-read int|null $state_reported_at Le dernier état remonté. Vide juste après l'appairage : `readers` ne dit encore rien.
 * @property-read int|null $last_card_at
 * @property-read int|null $certificate_expires_at
 * @property-read int|null $revoked_at
 * @property-read int|null $created
 * @property-read bool $livemode
 */
class Workstation extends OphelixObject
{
    public const OBJECT_NAME = 'workstation';
}
