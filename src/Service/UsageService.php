<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `usage` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class UsageService extends AbstractService
{
    /**
     * Lire la consommation d'un mois.
     *
     * Les FSE transmises du mois, par spécialité et par praticien, au prix de la grille appliquée à
     * l'organisation et sous le plafond mensuel de chaque praticien. Tant que le mois court, `total`
     * est la facture prévisionnelle. En mode test, une simulation sur la même grille, jamais facturée.
     *
     * `GET /v1/usage`
     *
     * @param array{period?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Usage
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(array $params = [], array $opts = []): \Ophelix\Resources\Usage
    {
        return $this->request('get', '/v1/usage', $params, $opts, \Ophelix\Resources\Usage::class);
    }
}
