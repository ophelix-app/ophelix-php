<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `bankTransactions` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class BankTransactionsService extends AbstractService
{
    /**
     * Lister les crédits du relevé.
     *
     * Les crédits lus sur les relevés ou saisis à la main. `status=unmatched` : ceux qu'aucun virement
     * annoncé n'explique encore.
     *
     * `GET /v1/bank-transactions`
     *
     * @param array{status?: 'matched'|'unmatched'|\Ophelix\Enums\BankTransactionStatus, bank_statement?: string|\Ophelix\Resources\BankStatement, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\BankTransaction>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/bank-transactions', $params, $opts, \Ophelix\Resources\BankTransaction::class);
    }

    /**
     * Saisir un virement reçu.
     *
     * Enregistre un crédit lu sur le relevé, sans fichier, et le rapproche du virement annoncé qu'il
     * règle.
     *
     * `POST /v1/bank-transactions`
     *
     * @param array{booked_on: string, amount_cents: int, label: string, counterparty?: string|null, reference?: string|null, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\BankTransaction
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\BankTransaction
    {
        return $this->request('post', '/v1/bank-transactions', $params, $opts, \Ophelix\Resources\BankTransaction::class);
    }

    /**
     * Lire un crédit du relevé.
     *
     * `GET /v1/bank-transactions/{transaction}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\BankTransaction
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $transaction, array $params = [], array $opts = []): \Ophelix\Resources\BankTransaction
    {
        return $this->request('get', $this->buildPath('/v1/bank-transactions/%s', $transaction), $params, $opts, \Ophelix\Resources\BankTransaction::class);
    }
}
