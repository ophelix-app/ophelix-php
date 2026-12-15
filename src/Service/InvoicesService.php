<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `invoices` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class InvoicesService extends AbstractService
{
    /**
     * Lister les factures d'Ophelix.
     *
     * `GET /v1/invoices`
     *
     * @param array{status?: 'draft'|'open'|'paid'|'uncollectible'|'void'|\Ophelix\Enums\InvoiceStatus, kind?: 'usage'|'entry_fee'|'late_fees'|\Ophelix\Enums\InvoiceKind, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Invoice>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/invoices', $params, $opts, \Ophelix\Resources\Invoice::class);
    }

    /**
     * Lire une facture d'Ophelix.
     *
     * `GET /v1/invoices/{invoice}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Invoice
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $invoice, array $params = [], array $opts = []): \Ophelix\Resources\Invoice
    {
        return $this->request('get', $this->buildPath('/v1/invoices/%s', $invoice), $params, $opts, \Ophelix\Resources\Invoice::class);
    }
}
