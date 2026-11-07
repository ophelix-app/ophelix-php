<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `acts` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class ActsService extends AbstractService
{
    /**
     * Chercher un acte.
     *
     * L'aide à la cotation : les actes NGAP et CCAM qu'un code ou un libellé désigne, dans les
     * référentiels chargés à la date des soins. Le code exact vient d'abord, puis les codes qui
     * commencent par la recherche, puis les libellés qui la contiennent. Une liste courte, sans page
     * suivante : `has_more` dit qu'il faut préciser.
     *
     * `GET /v1/acts`
     *
     * @param array{query?: string, service_date?: string, limit?: int, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ActList
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Resources\ActList
    {
        return $this->request('get', '/v1/acts', $params, $opts, \Ophelix\Resources\ActList::class);
    }
}
