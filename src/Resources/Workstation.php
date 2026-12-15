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
 * @property-read string|null $site Le site où se trouve le poste, `site_…`. Null hors de tout site.
 * @property-read 'macos'|'windows'|'linux' $platform
 * @property-read string|null $os_version
 * @property-read string $agent_version
 * @property-read 'up_to_date'|'update_available'|'outdated' $agent_status
 * @property-read 'stable'|'beta' $update_channel Le canal de mise à jour de l'agent : `stable`, ou `beta` pour recevoir aussi les préversions. L'agent se met à jour seul, quand aucune carte n'est dans un lecteur.
 * @property-read bool $online Le poste a remonté son état il y a moins de 45 secondes, et n'est pas révoqué.
 * @property-read 'online'|'offline'|'revoked' $status
 * @property-read list<array{name: string, slots: list<array{index: int, reader_name: string, card: array{kind: 'cps'|'vitale'|'unknown', scenario?: string, insertion?: int, card_type?: string, profession?: string}|null}>}> $readers Le dernier état remonté : pour chaque lecteur, ses fentes et le genre de la carte. `insertion` change à chaque insertion : deux valeurs différentes pour une même fente disent que la carte a été retirée, puis qu'une carte y est revenue. Une carte de professionnel déjà lue porte son type (`card_type`) et la profession de son titulaire.
 * @property-read int|null $last_seen_at
 * @property-read int|null $state_reported_at Le dernier état remonté. Vide juste après l'appairage : `readers` ne dit encore rien.
 * @property-read int|null $last_card_at
 * @property-read int|null $certificate_expires_at
 * @property-read int|null $revoked_at
 * @property-read int|null $created
 * @property-read bool $livemode
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles.
 */
class Workstation extends OphelixObject
{
    public const OBJECT_NAME = 'workstation';
}
