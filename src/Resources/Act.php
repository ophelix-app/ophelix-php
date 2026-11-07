<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `act` de l'API.
 *
 * @property-read 'act' $object
 * @property-read 'ngap'|'ccam' $nomenclature La nomenclature, celle que prend une ligne de facture.
 * @property-read string $code Le code à poser sur la ligne : une lettre clé NGAP, un code CCAM.
 * @property-read string|null $label Le libellé du référentiel. Null quand la source n'en donne pas.
 * @property-read int|null $unit_price_cents Le prix unitaire qui vaut pour tous, en centimes. Null quand il dépend de la profession, de la spécialité, de la zone ou de la grille : la ligne posée sur la facture le calcule.
 * @property-read string $service_date La date des soins à laquelle l'acte a été lu, `AAAA-MM-JJ`.
 */
class Act extends OphelixObject
{
    public const OBJECT_NAME = 'act';
}
