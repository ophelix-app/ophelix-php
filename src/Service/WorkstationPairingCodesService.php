<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `workstationPairingCodes` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class WorkstationPairingCodesService extends AbstractService
{
    /**
     * Lire un code d'appairage.
     *
     * `GET /v1/workstation-pairing-codes/{code}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\WorkstationPairingCode
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $code, array $params = [], array $opts = []): \Ophelix\Resources\WorkstationPairingCode
    {
        return $this->request('get', $this->buildPath('/v1/workstation-pairing-codes/%s', $code), $params, $opts, \Ophelix\Resources\WorkstationPairingCode::class);
    }

    /**
     * Créer un code d'appairage.
     *
     * Valable dix minutes et une seule fois, dans le mode de la requête. `code` ne se rend qu'ici.
     * Cette route ignore `Idempotency-Key` : un rejeu devrait garder le code en clair.
     *
     * `POST /v1/workstation-pairing-codes`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\WorkstationPairingCode
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params = [], array $opts = []): \Ophelix\Resources\WorkstationPairingCode
    {
        return $this->request('post', '/v1/workstation-pairing-codes', $params, $opts, \Ophelix\Resources\WorkstationPairingCode::class);
    }

    /**
     * Confirmer le rattachement d'un poste déjà appairé.
     *
     * Quand `stage` vaut `already_paired`. Le poste quitte son organisation au moment où l'agent
     * termine l'appairage.
     *
     * `POST /v1/workstation-pairing-codes/{code}/confirm-transfer`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\WorkstationPairingCode
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function confirmTransfer(string $code, array $params = [], array $opts = []): \Ophelix\Resources\WorkstationPairingCode
    {
        return $this->request('post', $this->buildPath('/v1/workstation-pairing-codes/%s/confirm-transfer', $code), $params, $opts, \Ophelix\Resources\WorkstationPairingCode::class);
    }

    /**
     * Annuler un code d'appairage.
     *
     * `POST /v1/workstation-pairing-codes/{code}/cancel`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\WorkstationPairingCode
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function cancel(string $code, array $params = [], array $opts = []): \Ophelix\Resources\WorkstationPairingCode
    {
        return $this->request('post', $this->buildPath('/v1/workstation-pairing-codes/%s/cancel', $code), $params, $opts, \Ophelix\Resources\WorkstationPairingCode::class);
    }
}
