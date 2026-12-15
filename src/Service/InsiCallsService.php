<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `insiCalls` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class InsiCallsService extends AbstractService
{
    /**
     * Lire un appel à INSi.
     *
     * L'opération, ce qu'elle a donné, l'identité trouvée, et chaque requête envoyée au service avec
     * sa réponse. Une erreur `insi_fault` ou `insi_response_unusable` cite l'appel sous `insi_call`.
     *
     * `GET /v1/insi_calls/{insiCall}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\InsiCall
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $insiCall, array $params = [], array $opts = []): \Ophelix\Resources\InsiCall
    {
        return $this->request('get', $this->buildPath('/v1/insi_calls/%s', $insiCall), $params, $opts, \Ophelix\Resources\InsiCall::class);
    }

    /**
     * Appeler INSi.
     *
     * `search` cherche l'INS d'un patient avec sa carte Vitale (`card`, et `beneficiary_rank` quand
     * elle porte plusieurs bénéficiaires) ou par ses traits (`traits`). Une recherche fait parfois
     * plusieurs requêtes : avec le nom de naissance puis le nom usuel, avec chaque prénom puis tous,
     * avec le lieu de naissance quand plusieurs identités répondent. Trouvée, l'identité se garde sur
     * la fiche du patient, qui passe à `retrieved`. `verify` vérifie l'INS et les traits de la fiche
     * d'un patient, ou ceux donnés. Un patient inconnu du service rend `not_found`, sans erreur.
     *
     * `POST /v1/insi_calls`
     *
     * @param array{operation: 'search'|'verify', card?: string, beneficiary_rank?: int, patient?: string|\Ophelix\Resources\Patient, traits?: array{birth_name?: string, first_names?: list<string>, sex?: 'M'|'F', birth_date?: string, birth_place?: string|null}, ins?: array{number?: string, key?: string, oid?: '1.2.250.1.213.1.4.8'|'1.2.250.1.213.1.4.9'}, insi?: array{scenario?: 'insi_found'|'insi_history'|'insi_nia'|'insi_not_found'|'insi_multiple'|'insi_not_verified'|'insi_fault'|'insi_batch_pending'|'insi_batch_one_failed'|'insi_cps_removed'|'insi_vitale_changed', responses?: list<string>}, authentication?: 'cps'|'certificate_auto'|'certificate_manual'|'psc'|\Ophelix\Enums\InsiAuthentication, practice_situation?: string|\Ophelix\Resources\PracticeSituation, workstation?: string|\Ophelix\Resources\Workstation, prompt?: bool} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\InsiCall
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\InsiCall
    {
        return $this->request('post', '/v1/insi_calls', $params, $opts, \Ophelix\Resources\InsiCall::class);
    }
}
