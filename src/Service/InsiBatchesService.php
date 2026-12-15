<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `insiBatches` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class InsiBatchesService extends AbstractService
{
    /**
     * Lire un lot d'INS à vérifier.
     *
     * `GET /v1/insi_batches/{insiBatch}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\InsiBatch
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $insiBatch, array $params = [], array $opts = []): \Ophelix\Resources\InsiBatch
    {
        return $this->request('get', $this->buildPath('/v1/insi_batches/%s', $insiBatch), $params, $opts, \Ophelix\Resources\InsiBatch::class);
    }

    /**
     * Lister les lots d'INS à vérifier.
     *
     * Les lots déposés, du plus récent au plus ancien, avec l'état et le résultat de chacun.
     *
     * `GET /v1/insi_batches`
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\InsiBatch>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/insi_batches', $params, $opts, \Ophelix\Resources\InsiBatch::class);
    }

    /**
     * Déposer un lot d'INS à vérifier.
     *
     * Chaque vérification porte un patient dont la fiche garde l'INS, ou un INS et ses traits. Le
     * service rend une estimation du délai de traitement : le résultat se demande après
     * `retrieve_after`, jamais avant.
     *
     * `POST /v1/insi_batches`
     *
     * @param array{entries: list<array{patient?: string|\Ophelix\Resources\Patient, ins?: array{number?: string, key?: string, oid?: '1.2.250.1.213.1.4.8'|'1.2.250.1.213.1.4.9'}, traits?: array{birth_name?: string, first_names?: list<string>, sex?: 'M'|'F', birth_date?: string, birth_place?: string|null}}>, authentication?: 'cps'|'certificate_auto'|'certificate_manual'|'psc'|\Ophelix\Enums\InsiAuthentication, practice_situation?: string|\Ophelix\Resources\PracticeSituation, workstation?: string|\Ophelix\Resources\Workstation, insi?: array{scenario?: 'insi_found'|'insi_history'|'insi_nia'|'insi_not_found'|'insi_multiple'|'insi_not_verified'|'insi_fault'|'insi_batch_pending'|'insi_batch_one_failed'|'insi_cps_removed'|'insi_vitale_changed'}, prompt?: bool} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\InsiBatch
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\InsiBatch
    {
        return $this->request('post', '/v1/insi_batches', $params, $opts, \Ophelix\Resources\InsiBatch::class);
    }

    /**
     * Demander le résultat d'un lot.
     *
     * Avant `retrieve_after`, la demande répond `insi_batch_not_ready`. Un lot que le service n'a pas
     * encore traité reste `pending`, avec un nouveau `retrieve_after`. Traité, il rend le résultat de
     * chaque vérification, et la fiche de chaque patient du lot le garde.
     *
     * `POST /v1/insi_batches/{insiBatch}/retrieve`
     *
     * @param array{authentication?: 'cps'|'certificate_auto'|'certificate_manual'|'psc'|\Ophelix\Enums\InsiAuthentication, practice_situation?: string|\Ophelix\Resources\PracticeSituation, workstation?: string|\Ophelix\Resources\Workstation, insi?: array{response?: string}, prompt?: bool} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\InsiBatch
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function collectResults(string $insiBatch, array $params = [], array $opts = []): \Ophelix\Resources\InsiBatch
    {
        return $this->request('post', $this->buildPath('/v1/insi_batches/%s/retrieve', $insiBatch), $params, $opts, \Ophelix\Resources\InsiBatch::class);
    }
}
