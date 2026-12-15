<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `billing_session` de l'API.
 *
 * @property-read string $id
 * @property-read 'billing_session' $object
 * @property-read string|null $url La page hébergée où envoyer le professionnel. Rendue seulement à la création : elle sert à une seule feuille et s'ouvre dans le quart d'heure.
 * @property-read 'new_claim'|'claims' $page La page que le lien ouvre : `new_claim`, faire une feuille de soins, ou `claims`, relire les feuilles du praticien. | | |---| | `new_claim` <br/> Faire une feuille de soins, de la carte à la signature : les écrans de Facturer. | | `claims` <br/> Les feuilles du praticien, ses rejets et ses paiements, en lecture : les écrans du tableau de bord. |
 * @property-read 'open'|'complete'|'abandoned'|'failed'|'expired' $status `open` tant que la feuille n'est pas faite et que le lien vaut ; `complete` quand elle est signée ; `abandoned` quand le professionnel est revenu sans la signer ; `failed` quand la page n'a pas pu facturer (voir `failure_code`) ; `expired` ensuite.
 * @property-read string $practitioner Le praticien qui facture, `prac_…`.
 * @property-read string|null $claim La feuille faite sur la page, `clm_…`, dès qu'elle existe.
 * @property-read bool $prefilled Vrai si le lien annonce un patient ou des actes. Ils ne se relisent pas : ce sont des données de santé.
 * @property-read bool $allow_replacement Un remplaçant du praticien peut-il facturer sur la page.
 * @property-read string $return_url Où la page renvoie le professionnel, à la fin comme en cas d'échec ou d'abandon, avec `billing_session` en paramètre.
 * @property-read string|null $refresh_url Où la page renvoie le professionnel si le lien a expiré : votre serveur y crée un autre lien.
 * @property-read 'practitioner_not_ready'|'practitioner_suspended'|'organization_suspended'|null $failure_code
 * @property-read int|null $opened_at
 * @property-read int|null $completed_at
 * @property-read int|null $abandoned_at
 * @property-read int|null $failed_at
 * @property-read int|null $expires_at
 * @property-read int|null $created
 * @property-read bool $livemode
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles. Elles reviennent dans chaque événement du lien.
 */
class BillingSession extends OphelixObject
{
    public const OBJECT_NAME = 'billing_session';
}
