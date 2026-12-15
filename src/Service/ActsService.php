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
     * Les actes NGAP et CCAM qu'un code ou un libellé désigne, dans les référentiels chargés à la date
     * des soins. Sans `search_type`, l'aide à la cotation : le code exact vient d'abord, puis les
     * codes qui commencent par la recherche, puis les libellés qui la contiennent. Une liste courte,
     * sans page suivante : `has_more` dit qu'il faut préciser. Avec `search_type`, la recherche
     * complète, rangée par code : `keyword` cherche un mot dans les libellés, `code` les actes dont le
     * code commence par `query`, et tous les actes quand `query` est vide. Elle se pagine par curseur,
     * comme les autres listes : `starting_after` et `ending_before` prennent le code d'un acte.
     *
     * `GET /v1/acts`
     *
     * @param array{query?: string|null, search_type?: 'keyword'|'code'|\Ophelix\Enums\ActSearchType, 'fields[]'?: list<'short_label'|'label'|'general_conditions'|'excluding_notes'|'comprising_notes'|'with_or_without_notes'|'definition_notes'|'example_notes'|'code_also_notes'|'implicit_modifier_notes'|'including_notes'|'unstructured_notes'|'notes'|\Ophelix\Enums\ActSearchField>, nomenclature?: 'ngap'|'ccam', service_date?: string, limit?: int, starting_after?: string, ending_before?: string, practice_situation?: string|\Ophelix\Resources\PracticeSituation, expand?: list<string>} $params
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
