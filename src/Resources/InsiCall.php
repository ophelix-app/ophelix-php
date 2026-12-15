<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `insi_call` de l'API.
 *
 * @property-read string $id
 * @property-read 'insi_call' $object
 * @property-read 'search_with_card'|'search_with_traits'|'verify'|'batch_deposit'|'batch_retrieval' $operation `search_with_card` : recherche avec la carte Vitale. `search_with_traits` : recherche par les traits d'identité. `verify` : vérification d'un INS et de ses traits.
 * @property-read 'found'|'not_found'|'multiple'|'verified'|'not_verified'|'fault'|'unusable' $outcome `found` : une identité trouvée. `not_found` : aucune, le patient est inconnu. `multiple` : plusieurs identités, à départager. `verified` et `not_verified` : la vérification a réussi ou échoué. `fault` : le service a répondu par une erreur. `unusable` : la réponse n'a pas servi.
 * @property-read array{ins: array{value: null, last4: string, oid: string, kind: 'nir'|'nia', provisional: bool}, history: list<array{value: null, last4: string, oid: string, kind: 'nir'|'nia', provisional: bool}>, traits: array{birth_name: string|null, first_names: string|null, sex: string|null, birth_date: string|null, birth_place: string|null}}|null $identity L'identité trouvée : l'INS actif, les INS historisés, et les traits de référence. Null sans identité trouvée. Le matricule entier ne sort que de la fiche d'un patient à l'identité qualifiée.
 * @property-read array{code: string|null, subcode: string|null, error: string|null}|null $fault L'erreur que le service a rendue. Null sans erreur.
 * @property-read 'unreadable'|'report'|'ins'|'traits'|null $unusable_reason Ce qui a fait écarter la réponse.
 * @property-read list<array{soap_request: string, soap_response: string, authentication: 'cps'|'certificate_auto'|'certificate_manual'|'psc'}> $exchanges Chaque requête envoyée au service, sans l'en-tête de sécurité que le moteur ajoute, et sa réponse, dans l'ordre, avec la façon dont l'appel s'est authentifié. Une recherche en fait parfois plusieurs.
 * @property-read string|null $patient Le patient, `pat_…`.
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class InsiCall extends OphelixObject
{
    public const OBJECT_NAME = 'insi_call';
}
