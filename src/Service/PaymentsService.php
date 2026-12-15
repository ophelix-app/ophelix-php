<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `payments` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class PaymentsService extends AbstractService
{
    /**
     * Lister les paiements.
     *
     * Ce que les retours de paiement versent ou retiennent, du plus récent au plus ancien.
     *
     * `GET /v1/payments`
     *
     * @param array{claim?: string|\Ophelix\Resources\Claim, practitioner?: string|\Ophelix\Resources\Practitioner, remittance?: string|\Ophelix\Resources\Remittance, payout?: string|\Ophelix\Resources\Payout, matched?: 'true'|'false', type?: 'liquidation'|'regularization'|'one_off_payment'|'one_off_deduction'|\Ophelix\Enums\PaymentType, status?: 'rejected'|'deferred'|\Ophelix\Enums\RejectionStatus, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Payment>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/payments', $params, $opts, \Ophelix\Resources\Payment::class);
    }

    /**
     * Lire un paiement.
     *
     * `GET /v1/payments/{payment}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Payment
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $payment, array $params = [], array $opts = []): \Ophelix\Resources\Payment
    {
        return $this->request('get', $this->buildPath('/v1/payments/%s', $payment), $params, $opts, \Ophelix\Resources\Payment::class);
    }

    /**
     * Rapprocher un paiement à la main.
     *
     * Rattache à une facture un retour que le rapprochement automatique n'a pas reconnu : ce paiement
     * et tout ce que porte le même retour. Rend la facture, dans son nouvel état.
     *
     * `POST /v1/payments/{payment}/match`
     *
     * @param array{claim: string|\Ophelix\Resources\Claim} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function match(string $payment, array $params, array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('post', $this->buildPath('/v1/payments/%s/match', $payment), $params, $opts, \Ophelix\Resources\Claim::class);
    }
}
