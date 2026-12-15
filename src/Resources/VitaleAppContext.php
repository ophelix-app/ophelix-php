<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `vitale_app_context` de l'API.
 *
 * @property-read string $id
 * @property-read 'vitale_app_context' $object
 * @property-read 'real'|'test'|'demo' $kind `test` : une appli de test, pour le mode test. `demo` : une appli de démonstration, dont les flux sont des flux de démonstration ; à dire au praticien. `real` : une appli réelle, en production.
 * @property-read string|null $serial_number Le numéro de série de l'appli, tel que le service le rend, à montrer au praticien avec le reste du contexte. Null quand le service ne le donne pas.
 * @property-read string $service_context L'identifiant que le service d'authentification donne au contexte, à montrer tel quel.
 * @property-read 'active'|'expired'|'destroyed' $status `active` : le contexte sert, jusqu'à `valid_until`. `expired` : passé `valid_until`, il ne sert plus ; authentifiez de nouveau l'appli. `destroyed` : détruit, à la demande ou parce que le patient a présenté un autre support.
 * @property-read int $valid_until L'instant (secondes Unix) jusqu'auquel le contexte sert : aux droits en ligne comme à la signature des factures.
 * @property-read list<array{rank: int, first_name: string|null, usage_name: string|null, family_name: string|null, birth_date: string|null, quality: string|null, nir_last4: string, individual_nir_last4: string|null, organism: array{regime_code: string|null, fund_code: string|null, center_code: string|null}}> $beneficiaries Les bénéficiaires inscrits dans l'appli, dans l'ordre où le service les rend, à montrer dans cet ordre. `rank` est leur place (1 pour le premier), que `beneficiary_rank` désigne. Un nom absent n'est pas rendu : montrez celui qui l'est, et le prénom seul quand aucun ne l'est. `nir_last4` est celui de l'assuré.
 * @property-read int $signatures Le nombre de factures signées avec ce contexte.
 * @property-read int|null $destroyed_at L'instant de la destruction, secondes Unix. Null tant que le contexte n'est pas détruit.
 * @property-read array{outcome: 'destroyed'|'fault'|'unanswered', fault?: array{code: string|null, subcode: string|null, message: string|null, detail: string|null}}|null $destruction Ce que le service a répondu à la destruction, à montrer tel quel : `fault` porte son erreur. Quelle que soit la réponse, le contexte ne sert plus et la facture se poursuit sur l'autre support.
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class VitaleAppContext extends OphelixObject
{
    public const OBJECT_NAME = 'vitale_app_context';
}
