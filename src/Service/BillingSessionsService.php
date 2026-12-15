<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `billingSessions` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class BillingSessionsService extends AbstractService
{
    /**
     * Lister les liens de facturation hébergée.
     *
     * `GET /v1/billing-sessions`
     *
     * @param array{status?: 'open'|'complete'|'abandoned'|'failed'|'expired'|\Ophelix\Enums\BillingSessionStatus, practitioner?: string|\Ophelix\Resources\Practitioner, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\BillingSession>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/billing-sessions', $params, $opts, \Ophelix\Resources\BillingSession::class);
    }

    /**
     * Créer un lien de facturation hébergée.
     *
     * Rend `url`, la page d'Ophelix où envoyer le professionnel faire une feuille de soins (mode
     * apparent) : il y lit la carte Vitale, choisit ses actes, vérifie et signe avec sa carte CPS,
     * dans les écrans de facturation d'Ophelix, à votre marque. La page le renvoie ensuite vers
     * `return_url`, que la feuille soit signée ou non ; votre serveur apprend le résultat par
     * `billing_session.completed`, `billing_session.abandoned` ou `billing_session.failed`. Un lien
     * sert à une seule feuille et s'ouvre dans le quart d'heure. `url` ne se rend qu'ici. Mode test
     * seulement pour l'instant.
     *
     * `POST /v1/billing-sessions`
     *
     * @param array{practitioner: string|\Ophelix\Resources\Practitioner, page?: 'new_claim'|'claims'|\Ophelix\Enums\BillingSessionPage, return_url?: string, refresh_url?: string|null, prefill?: array{patient?: array{first_name?: string, last_name?: string, birth_date?: string}, lines?: list<array{nomenclature: 'ngap'|'ccam'|'lpp'|'biology'|'medication'|\Ophelix\Enums\ClaimLineNomenclature, code: string, quantity?: int, coefficient?: int|float, modifiers?: list<string>}>}, allow_replacement?: bool, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\BillingSession
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\BillingSession
    {
        return $this->request('post', '/v1/billing-sessions', $params, $opts, \Ophelix\Resources\BillingSession::class);
    }

    /**
     * Lire un lien de facturation hébergée.
     *
     * Dit où en est la feuille : `status`, la feuille faite (`claim`), et pourquoi la page a échoué.
     *
     * `GET /v1/billing-sessions/{session}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\BillingSession
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $session, array $params = [], array $opts = []): \Ophelix\Resources\BillingSession
    {
        return $this->request('get', $this->buildPath('/v1/billing-sessions/%s', $session), $params, $opts, \Ophelix\Resources\BillingSession::class);
    }

    /**
     * Expirer un lien de facturation hébergée.
     *
     * Le lien ne s'ouvre plus et la page ouverte se ferme : le professionnel repart vers
     * `refresh_url`. Un lien fini ne s'expire pas.
     *
     * `POST /v1/billing-sessions/{session}/expire`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\BillingSession
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function expire(string $session, array $params = [], array $opts = []): \Ophelix\Resources\BillingSession
    {
        return $this->request('post', $this->buildPath('/v1/billing-sessions/%s/expire', $session), $params, $opts, \Ophelix\Resources\BillingSession::class);
    }
}
