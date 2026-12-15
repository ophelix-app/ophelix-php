<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `claim_validation` de l'API.
 *
 * @property-read 'claim_validation' $object
 * @property-read string $claim
 * @property-read bool $valid
 * @property-read list<array{rule: string, message: string, param: string, line: string|null}> $violations
 * @property-read list<array{rule: string, message: string, param: string, line: string|null}> $warnings Ce qui n'empêche pas la facture de partir, mais que le praticien doit savoir.
 * @property-read array{third_party_amo: bool|null, mode: 'secured'|'degraded'|'sesam_sans_vitale'|null, split: list<list<string>>} $proposed Ce que les règles proposent au praticien, sans rien changer à la facture. `third_party_amo` : le tiers payant sur la part obligatoire qu'elles retiennent d'après la situation du patient, la nature d'assurance et les réglages du praticien. Null : elles ne concluent pas. `mode` : le mode de sécurisation que `finalize` retiendra, qui peut s'écarter de celui du brouillon (un acte à distance sans carte Vitale part en `sesam_sans_vitale`). Null : elles ne concluent pas, ou le mode demandé est refusé. `split` : quand des prestations doivent se facturer séparément, les prestations de chaque facture à faire, `cli_…`, la première restant sur ce brouillon ; `split` les répartit. Vide : rien à séparer.
 * @property-read array{source: string, confirmation_required: bool, forcings: list<array{line: string, indicator: string}>, diagnostics: list<array{rule: string, reference: string, overridable: bool, lines: list<string>, message: string}>}|null $ccam_check Le contrôle complet des actes CCAM, passé quand plus rien d'autre ne refuse le brouillon. `source` : `module` (le service de tarification de la CCAM) ou `simulator` (mode test). `forcings` : l'indicateur de forçage que chaque acte transmettra. `diagnostics` : chaque règle enfreinte, sa référence, si le praticien peut l'outrepasser, les prestations visées et le message à lui montrer ; celles qu'il ne peut pas outrepasser sont aussi dans `violations`. `confirmation_required` : un forçage ou une règle outrepassable est signalé, et `finalize` attend `confirm_ccam_forcings`. Null : aucun contrôle, faute d'acte CCAM ou parce que la facture est refusée par ailleurs.
 */
class ClaimValidation extends OphelixObject
{
    public const OBJECT_NAME = 'claim_validation';
}
