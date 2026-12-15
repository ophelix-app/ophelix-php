<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `workstation_action` de l'API.
 *
 * @property-read string $id
 * @property-read 'workstation_action' $object
 * @property-read 'read_vitale'|'read_cps'|'secure_claim' $type
 * @property-read 'pending'|'in_progress'|'succeeded'|'failed'|'canceled'|'expired' $status `pending` tant que l'agent ne l'a pas prise, `in_progress` pendant la lecture, puis `succeeded`, `failed`, `canceled`, ou `expired` si personne ne l'a prise à temps.
 * @property-read string $workstation
 * @property-read string|null $browser_session La session de la page qui l'a demandée, vide si c'est un serveur.
 * @property-read string|null $scenario Le scénario du simulateur, en mode test. Sans lui, `vitale_ok` ou `cps_doctor`.
 * @property-read string|null $claim La facture à sécuriser, pour `secure_claim`.
 * @property-read array{coverage?: string, patient?: string, practitioner?: string, claim?: string}|null $result Ce que la demande a produit, par identifiant : `coverage` et `patient` pour une carte Vitale, `practitioner` pour une CPS, `claim` pour une signature. À relire avec la clé secrète : la demande ne porte aucune donnée de la carte.
 * @property-read string|null $failure_code `card_absent`, `declined`, ou le code d'erreur du moteur (`card_unreadable`, `engine_unavailable`…).
 * @property-read string|null $failure_message
 * @property-read int|null $expires_at
 * @property-read int|null $started_at
 * @property-read int|null $completed_at
 * @property-read int|null $created
 * @property-read bool $livemode
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles.
 */
class WorkstationAction extends OphelixObject
{
    public const OBJECT_NAME = 'workstation_action';
}
