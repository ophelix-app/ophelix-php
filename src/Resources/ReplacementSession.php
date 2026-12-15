<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `replacement_session` de l'API.
 *
 * @property-read string $id
 * @property-read 'replacement_session' $object
 * @property-read 'open'|'closed' $status `open` : le remplaçant peut facturer sous une situation du titulaire. `closed` : il ne le peut plus.
 * @property-read string $holder Le praticien titulaire qui se fait remplacer, `prac_…`.
 * @property-read list<\Ophelix\Resources\PracticeSituation> $holder_situations Les situations de titulaire copiées de sa carte : celles sous lesquelles le remplaçant peut facturer.
 * @property-read 'rpps'|'adeli'|'cabinet_adeli_employee'|'finess_employee'|'siren_employee'|'siret_employee'|'cabinet_rpps_employee'|null $replacement_identifier_type
 * @property-read string|null $replacement_identifier L'identifiant national du remplaçant, tel que le titulaire l'a déclaré. Null une fois la session close avec suppression.
 * @property-read string|null $replacement Le praticien remplaçant, `prac_…`, quand son identifiant a été lu dans sa carte.
 * @property-read array{periods: list<array{starts_on: string, ends_on: string}>, weekdays: list<int>}|null $schedule Le rythme du remplacement que le titulaire a mémorisé : ses périodes et, pour un remplacement régulier, ses jours de la semaine, de 1 (lundi) à 7. Il informe : la session s'ouvre et se clôt par vos appels. Null sans rythme, et une fois la session close avec suppression.
 * @property-read int $pending_claim_count Les factures de la session qui ne sont pas encore en lot. À vérifier avant de la clore.
 * @property-read bool $purged Vrai une fois l'identifiant déclaré et le rythme supprimés : la session ne se rouvre plus.
 * @property-read int|null $opened_at
 * @property-read int|null $closed_at
 * @property-read bool $livemode
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles.
 * @property-read int|null $created
 */
class ReplacementSession extends OphelixObject
{
    public const OBJECT_NAME = 'replacement_session';
}
