<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `sites` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class SitesService extends AbstractService
{
    /**
     * Lister les sites.
     *
     * `GET /v1/sites`
     *
     * @param array{archived?: 'true'|'false'|'1'|'0', limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Site>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/sites', $params, $opts, \Ophelix\Resources\Site::class);
    }

    /**
     * Créer un site.
     *
     * Un lieu de la structure : centre de santé, maison de santé, cabinet de groupe. Son numéro de
     * structure range sous lui, d'office, les situations d'exercice dont la carte CPS porte ce numéro,
     * avec leurs factures et leurs lots. Deux sites ouverts ne portent pas le même numéro.
     *
     * `POST /v1/sites`
     *
     * @param array{name: string, structure_identifier_type?: 'cabinet_adeli'|'finess'|'siren'|'siret'|'cabinet_rpps'|\Ophelix\Enums\StructureIdentifierType|null, structure_identifier?: string|null, address_line?: string|null, postal_code?: string|null, city?: string|null, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Site
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\Site
    {
        return $this->request('post', '/v1/sites', $params, $opts, \Ophelix\Resources\Site::class);
    }

    /**
     * Le tableau consolidé des sites.
     *
     * Pour chaque site : ses praticiens, ses postes, et sur la période ses factures parties, leur
     * montant, ses rejets et ses lots. Que des comptes, aucune facture ni aucun patient.
     *
     * `GET /v1/sites/overview`
     *
     * @param array{'created[gte]'?: int, 'created[lte]'?: int, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\SiteOverview
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function overview(array $params = [], array $opts = []): \Ophelix\Resources\SiteOverview
    {
        return $this->request('get', '/v1/sites/overview', $params, $opts, \Ophelix\Resources\SiteOverview::class);
    }

    /**
     * Lire un site.
     *
     * `GET /v1/sites/{site}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Site
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $site, array $params = [], array $opts = []): \Ophelix\Resources\Site
    {
        return $this->request('get', $this->buildPath('/v1/sites/%s', $site), $params, $opts, \Ophelix\Resources\Site::class);
    }

    /**
     * Modifier un site.
     *
     * Changer son numéro de structure range à nouveau les situations : celles du nouveau numéro le
     * rejoignent, celles de l'ancien le quittent. Un site archivé ne se modifie plus.
     *
     * `POST /v1/sites/{site}`
     *
     * @param array{name: string, structure_identifier_type?: 'cabinet_adeli'|'finess'|'siren'|'siret'|'cabinet_rpps'|\Ophelix\Enums\StructureIdentifierType|null, structure_identifier?: string|null, address_line?: string|null, postal_code?: string|null, city?: string|null, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Site
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function update(string $site, array $params, array $opts = []): \Ophelix\Resources\Site
    {
        return $this->request('post', $this->buildPath('/v1/sites/%s', $site), $params, $opts, \Ophelix\Resources\Site::class);
    }

    /**
     * Archiver un site.
     *
     * Il ne prend plus de situation ni de poste : les siens le quittent. Les factures et les lots déjà
     * faits restent. Un site archivé ne se rouvre pas.
     *
     * `POST /v1/sites/{site}/archive`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Site
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function archive(string $site, array $params = [], array $opts = []): \Ophelix\Resources\Site
    {
        return $this->request('post', $this->buildPath('/v1/sites/%s/archive', $site), $params, $opts, \Ophelix\Resources\Site::class);
    }
}
