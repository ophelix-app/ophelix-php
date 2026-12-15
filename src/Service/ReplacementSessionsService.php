<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `replacementSessions` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class ReplacementSessionsService extends AbstractService
{
    /**
     * Lister les sessions de remplacement.
     *
     * `GET /v1/replacement-sessions`
     *
     * @param array{status?: 'open'|'closed'|\Ophelix\Enums\ReplacementSessionStatus, holder?: string, replacement?: string, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\ReplacementSession>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/replacement-sessions', $params, $opts, \Ophelix\Resources\ReplacementSession::class);
    }

    /**
     * Ouvrir une session de remplacement.
     *
     * Le titulaire déclare son remplaçant, par son identifiant national saisi ou par le praticien que
     * la lecture de sa carte a créé. Tant que la session est ouverte, le remplaçant facture sous une
     * situation du titulaire, avec sa propre carte. Une session close du même titulaire pour le même
     * remplaçant se rouvre : l'appel rend alors la même session. `card` est la CPS de qui agit, lue à
     * l'appel : seule celle du titulaire prépare une session.
     *
     * `POST /v1/replacement-sessions`
     *
     * @param array{holder: string, replacement?: string, replacement_identifier_type?: 'rpps'|'adeli', replacement_identifier?: string, schedule?: array{periods?: list<array{starts_on: string, ends_on: string}>, weekdays?: list<int>}|null, card: string, acting_practitioner?: string, prompt?: bool, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ReplacementSession
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\ReplacementSession
    {
        return $this->request('post', '/v1/replacement-sessions', $params, $opts, \Ophelix\Resources\ReplacementSession::class);
    }

    /**
     * Lire une session de remplacement.
     *
     * `GET /v1/replacement-sessions/{session}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ReplacementSession
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $session, array $params = [], array $opts = []): \Ophelix\Resources\ReplacementSession
    {
        return $this->request('get', $this->buildPath('/v1/replacement-sessions/%s', $session), $params, $opts, \Ophelix\Resources\ReplacementSession::class);
    }

    /**
     * Modifier une session de remplacement.
     *
     * Le titulaire mémorise ou corrige le rythme du remplacement : ses périodes, et les jours de la
     * semaine d'un remplacement régulier. Seul le titulaire modifie : `card` est la CPS de qui agit,
     * et toute autre carte que la sienne, celle du remplaçant comprise, est refusée.
     *
     * `POST /v1/replacement-sessions/{session}`
     *
     * @param array{schedule?: array{periods?: list<array{starts_on: string, ends_on: string}>, weekdays?: list<int>}|null, card: string, acting_practitioner?: string, prompt?: bool, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ReplacementSession
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function update(string $session, array $params, array $opts = []): \Ophelix\Resources\ReplacementSession
    {
        return $this->request('post', $this->buildPath('/v1/replacement-sessions/%s', $session), $params, $opts, \Ophelix\Resources\ReplacementSession::class);
    }

    /**
     * Clore une session de remplacement.
     *
     * Le remplaçant ne facture plus au nom du titulaire. `pending_claim_count` dit les factures de la
     * session qui ne sont pas encore en lot. Avec `purge`, l'identifiant déclaré du remplaçant et le
     * rythme mémorisé sont supprimés et la session ne se rouvre plus. Seul le titulaire clôt et
     * supprime : `card` est la CPS de qui agit, et toute autre carte que la sienne est refusée.
     *
     * `POST /v1/replacement-sessions/{session}/close`
     *
     * @param array{purge?: bool, card: string, acting_practitioner?: string, prompt?: bool} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ReplacementSession
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function close(string $session, array $params, array $opts = []): \Ophelix\Resources\ReplacementSession
    {
        return $this->request('post', $this->buildPath('/v1/replacement-sessions/%s/close', $session), $params, $opts, \Ophelix\Resources\ReplacementSession::class);
    }
}
