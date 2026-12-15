<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `ccam_referential_change` de l'API.
 *
 * @property-read string $id
 * @property-read 'ccam_referential_change' $object
 * @property-read 'modified'|'cancelled' $action `modified` : une donnée a pris la valeur du praticien. `cancelled` : une donnée a repris sa valeur réglementaire.
 * @property-read string $data L'identifiant de la donnée dans le module : `CCAM-37`, `TB11`…
 * @property-read array<string, string|int> $values Les valeurs données, sous les noms de la demande.
 * @property-read string|null $effective_on La date d'effet d'une modification, `AAAA-MM-JJ` ; null pour une annulation.
 * @property-read string|null $comment
 * @property-read bool $cancelled Vrai quand une annulation a rendu sa valeur réglementaire à la donnée modifiée.
 * @property-read array<string, mixed>|null $referential La version du référentiel relue après la sauvegarde (groupe 3600) : version et révision, type (`variant`, `simulated` en mode test sans moteur), date et commentaire de la dernière modification. Null si le moteur ne l'a pas rendue.
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class CcamReferentialChange extends OphelixObject
{
    public const OBJECT_NAME = 'ccam_referential_change';
}
