<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `webhookEndpoints` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class WebhookEndpointsService extends AbstractService
{
    /**
     * Lister les points de terminaison.
     *
     * `GET /v1/webhook-endpoints`
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\WebhookEndpoint>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/webhook-endpoints', $params, $opts, \Ophelix\Resources\WebhookEndpoint::class);
    }

    /**
     * Créer un point de terminaison.
     *
     * Le secret de signature n'apparaît que dans cette réponse, sous `secret`.
     *
     * `POST /v1/webhook-endpoints`
     *
     * @param array{url: string, description?: string|null, enabled_events: list<string>, metadata?: array<string, string>|null, status?: 'enabled'|'disabled'|\Ophelix\Enums\WebhookEndpointStatus} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\WebhookEndpoint
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\WebhookEndpoint
    {
        return $this->request('post', '/v1/webhook-endpoints', $params, $opts, \Ophelix\Resources\WebhookEndpoint::class);
    }

    /**
     * Lire un point de terminaison.
     *
     * `GET /v1/webhook-endpoints/{webhookEndpoint}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\WebhookEndpoint
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $webhookEndpoint, array $params = [], array $opts = []): \Ophelix\Resources\WebhookEndpoint
    {
        return $this->request('get', $this->buildPath('/v1/webhook-endpoints/%s', $webhookEndpoint), $params, $opts, \Ophelix\Resources\WebhookEndpoint::class);
    }

    /**
     * Modifier un point de terminaison.
     *
     * Passer `status` à `enabled` réactive un point désactivé après trois jours d'échecs.
     *
     * `PATCH /v1/webhook-endpoints/{webhookEndpoint}`
     *
     * @param array{url?: string, description?: string|null, enabled_events?: list<string>, status?: 'enabled'|'disabled'|\Ophelix\Enums\WebhookEndpointStatus, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\WebhookEndpoint
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function update(string $webhookEndpoint, array $params = [], array $opts = []): \Ophelix\Resources\WebhookEndpoint
    {
        return $this->request('patch', $this->buildPath('/v1/webhook-endpoints/%s', $webhookEndpoint), $params, $opts, \Ophelix\Resources\WebhookEndpoint::class);
    }

    /**
     * Supprimer un point de terminaison.
     *
     * `DELETE /v1/webhook-endpoints/{webhookEndpoint}`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\DeletedObject
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function delete(string $webhookEndpoint, array $params = [], array $opts = []): \Ophelix\Resources\DeletedObject
    {
        return $this->request('delete', $this->buildPath('/v1/webhook-endpoints/%s', $webhookEndpoint), $params, $opts, \Ophelix\Resources\DeletedObject::class);
    }

    /**
     * Lister les livraisons d'un point de terminaison.
     *
     * `GET /v1/webhook-endpoints/{webhookEndpoint}/deliveries`
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\WebhookDelivery>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function deliveries(string $webhookEndpoint, array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection($this->buildPath('/v1/webhook-endpoints/%s/deliveries', $webhookEndpoint), $params, $opts, \Ophelix\Resources\WebhookDelivery::class);
    }

    /**
     * Renouveler le secret de signature.
     *
     * L'ancien secret cesse de signer aussitôt. Le nouveau n'apparaît que dans cette réponse.
     *
     * `POST /v1/webhook-endpoints/{webhookEndpoint}/rotate-secret`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\WebhookEndpoint
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function rotateSecret(string $webhookEndpoint, array $params = [], array $opts = []): \Ophelix\Resources\WebhookEndpoint
    {
        return $this->request('post', $this->buildPath('/v1/webhook-endpoints/%s/rotate-secret', $webhookEndpoint), $params, $opts, \Ophelix\Resources\WebhookEndpoint::class);
    }

    /**
     * Envoyer un événement de test.
     *
     * Produit un événement `webhook_endpoint.test`, livré à ce seul point.
     *
     * `POST /v1/webhook-endpoints/{webhookEndpoint}/test`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\WebhookDelivery
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function test(string $webhookEndpoint, array $params = [], array $opts = []): \Ophelix\Resources\WebhookDelivery
    {
        return $this->request('post', $this->buildPath('/v1/webhook-endpoints/%s/test', $webhookEndpoint), $params, $opts, \Ophelix\Resources\WebhookDelivery::class);
    }

    /**
     * Renvoyer un événement à un point de terminaison.
     *
     * `POST /v1/webhook-endpoints/{webhookEndpoint}/resend`
     *
     * @param array{event: string|\Ophelix\Resources\Event} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\WebhookDelivery
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function resend(string $webhookEndpoint, array $params, array $opts = []): \Ophelix\Resources\WebhookDelivery
    {
        return $this->request('post', $this->buildPath('/v1/webhook-endpoints/%s/resend', $webhookEndpoint), $params, $opts, \Ophelix\Resources\WebhookDelivery::class);
    }
}
