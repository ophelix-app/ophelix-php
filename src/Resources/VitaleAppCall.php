<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `vitale_app_call` de l'API.
 *
 * @property-read string $id
 * @property-read 'vitale_app_call' $object
 * @property-read 'authenticate'|'restore'|'destroy'|'sign' $operation `authenticate` : l'authentification de l'utilisateur de l'appli. `restore` : le contexte redemandé. `destroy` : sa destruction. `sign` : la signature d'une facture.
 * @property-read 'answered'|'fault'|'signature_limit' $outcome `answered` : le service a rendu ce qui était demandé. `fault` : il a répondu par une erreur. `signature_limit` : le contexte avait donné toutes ses signatures.
 * @property-read array{code: string|null, subcode: string|null}|null $fault Les codes de l'erreur que le service a rendue ; son texte et son détail sont dans `soap_response`. Null sans erreur.
 * @property-read string $soap_request La requête envoyée au service, en XML, en-tête de sécurité compris.
 * @property-read string $soap_response La réponse reçue, en XML.
 * @property-read string|null $vitale_app_context Le contexte de l'appli, `vac_…`. Null pour une authentification refusée.
 * @property-read string|null $claim La facture signée, ou dont la signature a été refusée, `clm_…`. Null hors signature.
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class VitaleAppCall extends OphelixObject
{
    public const OBJECT_NAME = 'vitale_app_call';
}
