<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `payouts` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class PayoutsService extends AbstractService
{
    /**
     * Lister les virements.
     *
     * Les virements que les retours de paiement annoncent, du plus récent au plus ancien, avec leur
     * rapprochement et leurs écarts.
     *
     * `GET /v1/payouts`
     *
     * @param array{status?: 'pending'|'reconciled'|'discrepancy'|\Ophelix\Enums\PayoutStatus, remittance?: string|\Ophelix\Resources\Remittance, practitioner?: string|\Ophelix\Resources\Practitioner, payer?: string, 'accounting_date[gte]'?: string, 'accounting_date[lte]'?: string, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Payout>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/payouts', $params, $opts, \Ophelix\Resources\Payout::class);
    }

    /**
     * Lire un virement.
     *
     * `GET /v1/payouts/{payout}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Payout
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $payout, array $params = [], array $opts = []): \Ophelix\Resources\Payout
    {
        return $this->request('get', $this->buildPath('/v1/payouts/%s', $payout), $params, $opts, \Ophelix\Resources\Payout::class);
    }

    /**
     * Pointer un virement à la main.
     *
     * Avec `bank_transaction`, rattache ce crédit du relevé au virement. Sans lui, pointe le virement
     * tel quel, vu sur le compte. Le virement passe à `reconciled`, ses écarts gardés.
     *
     * `POST /v1/payouts/{payout}/reconcile`
     *
     * @param array{bank_transaction?: string|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Payout
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function reconcile(string $payout, array $params = [], array $opts = []): \Ophelix\Resources\Payout
    {
        return $this->request('post', $this->buildPath('/v1/payouts/%s/reconcile', $payout), $params, $opts, \Ophelix\Resources\Payout::class);
    }
}
