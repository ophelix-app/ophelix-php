<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `billingSystem` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class BillingSystemService extends AbstractService
{
    /**
     * Lire le système de facturation.
     *
     * Ce que le praticien doit pouvoir consulter à tout moment : le socle fonctionnel de référence, la
     * version de la base CCAM en service, la référence de la liste d'opposition des cartes Vitale et
     * les fournitures SESAM-Vitale. Toute clé le lit, sans droit particulier. `supplies` vaut `null`
     * quand le moteur ne répond pas : jamais une erreur.
     *
     * `GET /v1/billing-system`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\BillingSystem
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(array $params = [], array $opts = []): \Ophelix\Resources\BillingSystem
    {
        return $this->request('get', '/v1/billing-system', $params, $opts, \Ophelix\Resources\BillingSystem::class);
    }
}
