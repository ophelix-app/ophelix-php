<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `status` de l'API.
 *
 * @property-read 'status' $object
 * @property-read string $status `operational`, `degraded` ou `down`.
 * @property-read list<array{id: string, status: string}> $components
 * @property-read int|null $checked_at
 * @property-read list<array{id: string, object: 'incident', title: string, component: 'api'|'background_tasks'|'webhooks'|'transmission'|'remittances'|'adri'|'insi', status: 'investigating'|'identified'|'monitoring'|'resolved', started: int, resolved: int|null, updates: list<array{status: 'investigating'|'identified'|'monitoring'|'resolved', message: string, published: int}>, postmortem: array{body: string|null, published: int}|null}> $incidents Les incidents publiés par notre équipe, en cours ou résolus depuis une semaine, du plus récent au plus ancien. `component` : `api`, `background_tasks`, `webhooks`, `transmission`, `remittances`, `adri` ou `insi`. `status` : `investigating`, `identified`, `monitoring` ou `resolved`.
 */
class Status extends OphelixObject
{
    public const OBJECT_NAME = 'status';
}
