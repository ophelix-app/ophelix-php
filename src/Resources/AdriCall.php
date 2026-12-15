<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `adri_call` de l'API.
 *
 * @property-read string $id
 * @property-read 'adri_call' $object
 * @property-read 'answered'|'fault'|'unusable' $outcome `answered` : les droits rendus ont fait une couverture. `fault` : le service a répondu par une erreur. `unusable` : la réponse portait une valeur inconnue, et n'a pas servi.
 * @property-read 'vitale_card'|'vitale_app'|'entered' $source D'où vient la requête : la carte Vitale lue, l'appli carte Vitale, ou un bénéficiaire saisi sans carte.
 * @property-read string $reference_date La date des soins sur laquelle le service a jugé les droits, `AAAA-MM-JJ`.
 * @property-read array{code: string|null, subcode: string|null, error: string|null, severity: string|null}|null $fault L'erreur que le service a rendue. Null sans erreur.
 * @property-read 'unreadable'|'diagnostic'|'amo_service'|'ald_code'|'coverage_code'|'complementary_management'|'quality'|null $unusable_reason Ce qui a fait écarter la réponse. Null quand elle a servi, ou pour une erreur.
 * @property-read string $soap_request La requête envoyée au service, en XML, sans l'en-tête de sécurité que le moteur ajoute.
 * @property-read string $soap_response La réponse reçue, en XML.
 * @property-read string|null $coverage La couverture née de l'appel, `cov_…`. Null pour une erreur ou une réponse écartée.
 * @property-read string|null $patient Le patient, `pat_…`. Null quand l'appel n'a fait aucune couverture.
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class AdriCall extends OphelixObject
{
    public const OBJECT_NAME = 'adri_call';
}
