<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service\TestHelpers;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `testHelpers.complaintReports` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class ComplaintReportsService extends AbstractService
{
    /**
     * Simuler le retour d'un rapport de réclamation.
     *
     * Ce que la boîte du praticien relèverait après l'envoi. `complaint_accepted` : l'accusé de
     * réception. `complaint_rejected` : un message de service de rejet. `complaint_undelivered` :
     * l'avis de non-remise. Mode test seulement.
     *
     * `POST /v1/test-helpers/complaint_reports/{report}/return`
     *
     * @param array{scenario: 'complaint_accepted'|'complaint_rejected'|'complaint_undelivered'} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ComplaintReport
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function return(string $report, array $params, array $opts = []): \Ophelix\Resources\ComplaintReport
    {
        return $this->request('post', $this->buildPath('/v1/test-helpers/complaint_reports/%s/return', $report), $params, $opts, \Ophelix\Resources\ComplaintReport::class);
    }
}
