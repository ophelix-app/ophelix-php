<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `rejections` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class RejectionsService extends AbstractService
{
    /**
     * Lister les rejets.
     *
     * Ce que les organismes refusent ou diffèrent, avec le motif qu'ils donnent et ce qui se corrige,
     * du plus récent au plus ancien.
     *
     * `GET /v1/rejections`
     *
     * @param array{claim?: string|\Ophelix\Resources\Claim, practitioner?: string|\Ophelix\Resources\Practitioner, remittance?: string|\Ophelix\Resources\Remittance, payout?: string|\Ophelix\Resources\Payout, matched?: 'true'|'false', type?: 'liquidation'|'regularization'|'one_off_payment'|'one_off_deduction'|\Ophelix\Enums\PaymentType, status?: 'rejected'|'deferred'|\Ophelix\Enums\RejectionStatus, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Rejection>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/rejections', $params, $opts, \Ophelix\Resources\Rejection::class);
    }

    /**
     * Lire un rejet.
     *
     * `GET /v1/rejections/{rejection}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Rejection
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $rejection, array $params = [], array $opts = []): \Ophelix\Resources\Rejection
    {
        return $this->request('get', $this->buildPath('/v1/rejections/%s', $rejection), $params, $opts, \Ophelix\Resources\Rejection::class);
    }

    /**
     * Rapprocher un rejet à la main.
     *
     * Rattache à une facture un retour que le rapprochement automatique n'a pas reconnu : ce rejet et
     * tout ce que porte le même retour. Rend la facture, dans son nouvel état.
     *
     * `POST /v1/rejections/{rejection}/match`
     *
     * @param array{claim: string|\Ophelix\Resources\Claim} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Claim
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function match(string $rejection, array $params, array $opts = []): \Ophelix\Resources\Claim
    {
        return $this->request('post', $this->buildPath('/v1/rejections/%s/match', $rejection), $params, $opts, \Ophelix\Resources\Claim::class);
    }
}
