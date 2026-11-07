<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `remittances` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class RemittancesService extends AbstractService
{
    /**
     * Lister les retours de paiement.
     *
     * Les fichiers de retours reçus, du plus récent au plus ancien, avec leurs écarts.
     *
     * `GET /v1/remittances`
     *
     * @param array{with_discrepancies?: 'true'|'false', limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Remittance>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/remittances', $params, $opts, \Ophelix\Resources\Remittance::class);
    }

    /**
     * Déposer un fichier de retours de paiement.
     *
     * Lit un fichier NOEMIE 580, rapproche chaque retour de sa facture, crée ses paiements et ses
     * rejets, et fait passer chaque facture rapprochée à l'état que ses parts lui donnent. Un retour
     * sans facture reste à rapprocher à la main. Les écarts relevés sont dans `discrepancies`.
     *
     * `POST /v1/remittances`
     *
     * @param array{contents: string, file_name?: string} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Remittance
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\Remittance
    {
        return $this->request('post', '/v1/remittances', $params, $opts, \Ophelix\Resources\Remittance::class);
    }

    /**
     * Lire un retour de paiement.
     *
     * `GET /v1/remittances/{remittance}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Remittance
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $remittance, array $params = [], array $opts = []): \Ophelix\Resources\Remittance
    {
        return $this->request('get', $this->buildPath('/v1/remittances/%s', $remittance), $params, $opts, \Ophelix\Resources\Remittance::class);
    }
}
