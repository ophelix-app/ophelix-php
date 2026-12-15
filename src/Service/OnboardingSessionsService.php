<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `onboardingSessions` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class OnboardingSessionsService extends AbstractService
{
    /**
     * Lister les sessions d'embarquement.
     *
     * `GET /v1/onboarding-sessions`
     *
     * @param array{status?: 'open'|'complete'|'expired'|\Ophelix\Enums\OnboardingSessionStatus, practitioner?: string|\Ophelix\Resources\Practitioner, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\OnboardingSession>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/onboarding-sessions', $params, $opts, \Ophelix\Resources\OnboardingSession::class);
    }

    /**
     * Ouvrir une session d'embarquement.
     *
     * Rend `url`, la page hébergée par Ophelix où envoyer le praticien : il y installe l'agent sur le
     * poste du cabinet, lit sa carte CPS, choisit sa situation d'exercice et voit si sa
     * télétransmission est prête, puis la page le renvoie vers `return_url`. Le lien vaut une journée
     * et se rouvre autant de fois qu'il faut : la progression est gardée. `url` ne se rend qu'ici.
     *
     * `POST /v1/onboarding-sessions`
     *
     * @param array{return_url: string, refresh_url?: string|null, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\OnboardingSession
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\OnboardingSession
    {
        return $this->request('post', '/v1/onboarding-sessions', $params, $opts, \Ophelix\Resources\OnboardingSession::class);
    }

    /**
     * Lire une session d'embarquement.
     *
     * Dit où en est le praticien : `current_step`, le poste, le praticien et la situation retenus.
     *
     * `GET /v1/onboarding-sessions/{session}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\OnboardingSession
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $session, array $params = [], array $opts = []): \Ophelix\Resources\OnboardingSession
    {
        return $this->request('get', $this->buildPath('/v1/onboarding-sessions/%s', $session), $params, $opts, \Ophelix\Resources\OnboardingSession::class);
    }

    /**
     * Expirer une session d'embarquement.
     *
     * Le lien ne s'ouvre plus : la page renvoie vers `refresh_url`. Une session terminée ne s'expire
     * pas.
     *
     * `POST /v1/onboarding-sessions/{session}/expire`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\OnboardingSession
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function expire(string $session, array $params = [], array $opts = []): \Ophelix\Resources\OnboardingSession
    {
        return $this->request('post', $this->buildPath('/v1/onboarding-sessions/%s/expire', $session), $params, $opts, \Ophelix\Resources\OnboardingSession::class);
    }
}
