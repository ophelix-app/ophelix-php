<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `bankStatements` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class BankStatementsService extends AbstractService
{
    /**
     * Lister les relevés déposés.
     *
     * `GET /v1/bank-statements`
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\BankStatement>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/bank-statements', $params, $opts, \Ophelix\Resources\BankStatement::class);
    }

    /**
     * Déposer un relevé de compte.
     *
     * Lit le relevé du compte du praticien, CSV exporté de la banque ou camt.053, garde ses crédits et
     * les rapproche des virements annoncés par les retours. Les débits ne se gardent pas. Un virement
     * qu'un relevé couvrant sa date ne montre pas est signalé `not_received`.
     *
     * `POST /v1/bank-statements`
     *
     * @param array{contents: string, file_name?: string, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\BankStatement
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\BankStatement
    {
        return $this->request('post', '/v1/bank-statements', $params, $opts, \Ophelix\Resources\BankStatement::class);
    }

    /**
     * Lire un relevé déposé.
     *
     * `GET /v1/bank-statements/{statement}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\BankStatement
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $statement, array $params = [], array $opts = []): \Ophelix\Resources\BankStatement
    {
        return $this->request('get', $this->buildPath('/v1/bank-statements/%s', $statement), $params, $opts, \Ophelix\Resources\BankStatement::class);
    }
}
