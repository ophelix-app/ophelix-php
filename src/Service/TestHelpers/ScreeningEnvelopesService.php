<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service\TestHelpers;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `testHelpers.screeningEnvelopes` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class ScreeningEnvelopesService extends AbstractService
{
    /**
     * Simuler l'accusé ou la non-remise d'une enveloppe.
     *
     * Ce que la boîte MSSanté de l'orthoptiste relèverait. `mssante_acknowledged` : l'accusé de
     * réception de l'ophtalmologiste. `mssante_undelivered` : l'avis de non-remise. `mssante_received`
     * : un ophtalmologiste de l'organisation (`practitioner`) la reçoit, comme si sa boîte MSSanté
     * l'avait relevée, puis l'accusé revient. Mode test seulement.
     *
     * `POST /v1/test-helpers/screening_envelopes/{envelope}/delivery`
     *
     * @param array{scenario: 'mssante_acknowledged'|'mssante_undelivered'|'mssante_received', practitioner?: string|\Ophelix\Resources\Practitioner} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ScreeningEnvelope
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function delivery(string $envelope, array $params, array $opts = []): \Ophelix\Resources\ScreeningEnvelope
    {
        return $this->request('post', $this->buildPath('/v1/test-helpers/screening_envelopes/%s/delivery', $envelope), $params, $opts, \Ophelix\Resources\ScreeningEnvelope::class);
    }
}
