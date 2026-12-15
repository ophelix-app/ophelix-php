<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `ccamReferential` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class CcamReferentialService extends AbstractService
{
    /**
     * Lister les changements du référentiel de la CCAM.
     *
     * Les modifications du référentiel de la CCAM du module que vous avez faites, et leurs
     * annulations, les plus récentes d'abord. Une modification annulée porte `cancelled`.
     *
     * `GET /v1/ccam-referential/changes`
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\CcamReferentialChange>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function changes(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/ccam-referential/changes', $params, $opts, \Ophelix\Resources\CcamReferentialChange::class);
    }

    /**
     * Modifier une donnée du référentiel de la CCAM.
     *
     * Le module de tarification de la CCAM des fournitures laisse le praticien modifier certaines
     * données de son référentiel : prix de base d'un acte, supplément de charge, code regroupement,
     * forfaits et taux. La modification est contrôlée (type et longueur de chaque valeur), puis
     * enregistrée, et la réponse porte la version du référentiel relue. En mode test sans moteur qui
     * le permette, le simulateur la retient sans rien tarifer d'après elle ; en production, elle n'est
     * ouverte que sur un moteur qui ne sert que votre organisation (`409` sinon).
     *
     * `POST /v1/ccam-referential/modifications`
     *
     * @param array{data: 'CCAM-37'|'CCAM-39'|'CCAM-42'|'CCAM-47a'|'TB02-1'|'TB07-1'|'TB11-1'|'TB11-2'|'TB12-1'|'TB12-2'|'TB13-1', effective_on: string, comment?: string|null, values: array<string, string|int>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\CcamReferentialChange
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function modify(array $params, array $opts = []): \Ophelix\Resources\CcamReferentialChange
    {
        return $this->request('post', '/v1/ccam-referential/modifications', $params, $opts, \Ophelix\Resources\CcamReferentialChange::class);
    }

    /**
     * Annuler une modification du référentiel de la CCAM.
     *
     * Rend sa valeur réglementaire à une donnée que vous avez modifiée. Une donnée sans modification
     * répond `claim_refused` : rien n'est à annuler.
     *
     * `POST /v1/ccam-referential/cancellations`
     *
     * @param array{data: 'CCAM-37'|'CCAM-39'|'CCAM-42'|'CCAM-47a'|'TB02-1'|'TB07-1'|'TB11'|'TB12'|'TB13-1', comment?: string|null, values?: array<string, string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\CcamReferentialChange
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function cancel(array $params, array $opts = []): \Ophelix\Resources\CcamReferentialChange
    {
        return $this->request('post', '/v1/ccam-referential/cancellations', $params, $opts, \Ophelix\Resources\CcamReferentialChange::class);
    }
}
