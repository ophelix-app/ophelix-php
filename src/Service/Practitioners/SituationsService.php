<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service\Practitioners;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `practitioners.situations` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class SituationsService extends AbstractService
{
    /**
     * Ranger une situation sous un site.
     *
     * Seulement pour une situation dont la carte ne nomme pas de structure : les autres sont du site
     * de leur numéro, d'office (409 sinon).
     *
     * `POST /v1/practitioners/{practitioner}/situations/{situation}/site`
     *
     * @param array{site: string|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\PracticeSituation
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function site(string $practitioner, string $situation, array $params, array $opts = []): \Ophelix\Resources\PracticeSituation
    {
        return $this->request('post', $this->buildPath('/v1/practitioners/%s/situations/%s/site', $practitioner, $situation), $params, $opts, \Ophelix\Resources\PracticeSituation::class);
    }
}
