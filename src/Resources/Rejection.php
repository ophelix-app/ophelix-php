<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `rejection` de l'API.
 *
 * @property-read string $id
 * @property-read 'rejection' $object
 * @property-read 'rejected'|'deferred' $status `deferred` : la caisse n'a pas fini, un second retour viendra.
 * @property-read 'remittance'|'acknowledgment' $source
 * @property-read 'amo'|'amc'|null $part
 * @property-read string|null $code Le code du rejet, tel que l'organisme le donne.
 * @property-read string|null $label Le libellé du rejet, tel que l'organisme le donne.
 * @property-read string|null $reason Le même libellé, rendu lisible : en minuscules quand la caisse l'écrit en capitales.
 * @property-read 'invoice'|'line'|'detail'|null $level
 * @property-read int|null $line_number La place de la prestation rejetée dans la facture, à partir de 1.
 * @property-read string|null $claim_line La prestation rejetée, `cli_…`, quand la facture est rapprochée.
 * @property-read int|null $rank Le rang du code affiné dans sa prestation.
 * @property-read string|null $refined_code Le code affiné que vise un rejet de niveau `detail`, déduit de la prestation et du rang : l'acte CCAM de la ligne, son médicament, ou le code de biologie ou le produit de la LPP qui tient ce rang dans son détail. Null quand la facture n'est pas rapprochée ou que le rang ne désigne rien.
 * @property-read list<string> $editable Ce que la réémission peut corriger pour y répondre : `coverage`, `context`, `lines`, `complementary`. Vide : rien à modifier, la facture se signe à nouveau, ou la caisse n'a pas fini.
 * @property-read array<string, string|null>|null $service La prestation que vise le rejet : nature, date des soins, exécutant.
 * @property-read string|null $comment Le commentaire de l'organisme, s'il en donne un.
 * @property-read string|null $claim
 * @property-read bool $matched Rapproché d'une facture. `false` : à rapprocher à la main.
 * @property-read string|null $remittance
 * @property-read string|null $acknowledgment
 * @property-read array{number: string|null, date: string|null, type: string|null, batch_number: string|null, batch_date: string|null} $invoice La facture telle que le retour la cite, avec le numéro et la date de création de son lot quand le retour les donne.
 * @property-read array<string, string|null>|null $beneficiary L'assuré et le bénéficiaire tels que le retour les cite, quand il les donne : ils aident à retrouver la facture à la main, et restent une fois le retour rapproché. Donnée de santé : sa lecture est tracée.
 * @property-read string|null $nir Le numéro d'immatriculation du bénéficiaire des soins, entier, avec sa clé, s'il est connu : celui de la facture une fois le retour rapproché, celui que cite le retour sinon. Donnée de santé : sa lecture est tracée.
 * @property-read string|null $insured_nir Le numéro d'immatriculation de l'assuré qui ouvre le droit, entier, avec sa clé. Donnée de santé : sa lecture est tracée.
 * @property-read int|null $matched_at
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class Rejection extends OphelixObject
{
    public const OBJECT_NAME = 'rejection';
}
