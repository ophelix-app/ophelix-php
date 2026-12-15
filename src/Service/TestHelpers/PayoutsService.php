<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service\TestHelpers;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `testHelpers.payouts` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class PayoutsService extends AbstractService
{
    /**
     * Simuler l'arrivée d'un virement.
     *
     * Le simulateur écrit le relevé camt.053 du compte, qui suit le chemin d'un relevé déposé.
     * `received` crédite le virement, `amount_mismatch` le crédite de 9,00 € de moins, `not_received`
     * rend un relevé qui couvre sa date sans le montrer. Mode test seulement.
     *
     * `POST /v1/test-helpers/payouts/{payout}/arrival`
     *
     * @param array{scenario?: 'received'|'amount_mismatch'|'not_received'} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Payout
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function arrival(string $payout, array $params = [], array $opts = []): \Ophelix\Resources\Payout
    {
        return $this->request('post', $this->buildPath('/v1/test-helpers/payouts/%s/arrival', $payout), $params, $opts, \Ophelix\Resources\Payout::class);
    }
}
