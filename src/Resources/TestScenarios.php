<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `test_scenarios` de l'API.
 *
 * @property-read 'test_scenarios' $object
 * @property-read list<mixed> $vitale_cards
 * @property-read list<mixed> $vitale_apps Les applis carte Vitale, pour `POST /v1/vitale_app_contexts`.
 * @property-read list<mixed> $cps_cards
 * @property-read list<mixed> $returns
 * @property-read list<mixed> $adri Les réponses du double d'ADRi, pour `source: adri` (`adri.scenario`).
 * @property-read list<mixed> $imti Les réponses des doubles d'IMTi et de DMTi (`imti.scenario`, `dmti.scenario`).
 * @property-read list<mixed> $dmti
 * @property-read list<mixed> $insi Les réponses du double d'INSi, pour `POST /v1/insi_calls` et `/v1/insi_batches` (`insi.scenario`).
 * @property-read list<mixed> $digital_prescriptions Les réponses du double du téléservice de l'ordonnance numérique (`scenario` de `POST /v1/digital_prescriptions`).
 * @property-read list<mixed> $aldi Les réponses du double d'ALDi, pour `POST /v1/aldi_calls` (`aldi.scenario`).
 */
class TestScenarios extends OphelixObject
{
    public const OBJECT_NAME = 'test_scenarios';
}
