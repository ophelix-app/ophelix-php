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
 * @property-read list<string> $editable Ce que la réémission peut corriger pour y répondre : `coverage`, `context`, `lines`, `complementary`. Vide : rien à modifier, la facture se signe à nouveau, ou la caisse n'a pas fini.
 * @property-read array<string, string|null>|null $service La prestation que vise le rejet : nature, date des soins, exécutant.
 * @property-read string|null $comment Le commentaire de l'organisme, s'il en donne un.
 * @property-read string|null $claim
 * @property-read bool $matched Rapproché d'une facture. `false` : à rapprocher à la main.
 * @property-read string|null $remittance
 * @property-read string|null $acknowledgment
 * @property-read array{number: string|null, date: string|null, type: string|null} $invoice La facture telle que le retour la cite.
 * @property-read array<string, string|null>|null $beneficiary L'assuré et le bénéficiaire lus dans un retour non rapproché, pour retrouver la facture à la main. Null une fois rapproché.
 * @property-read int|null $matched_at
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class Rejection extends OphelixObject
{
    public const OBJECT_NAME = 'rejection';
}
