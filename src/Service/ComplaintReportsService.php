<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `complaintReports` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class ComplaintReportsService extends AbstractService
{
    /**
     * Lister les rapports de réclamation.
     *
     * Le tableau de suivi des réclamations : chaque rapport transmis, avec ce que le service d'accueil
     * en a dit.
     *
     * `GET /v1/complaint_reports`
     *
     * @param array{status?: 'queued'|'sent'|'accepted'|'rejected'|'failed'|\Ophelix\Enums\ComplaintReportStatus, claim?: string|\Ophelix\Resources\Claim, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\ComplaintReport>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/complaint_reports', $params, $opts, \Ophelix\Resources\ComplaintReport::class);
    }

    /**
     * Créer et transmettre un rapport de réclamation.
     *
     * Pour une facture en tiers payant rejetée, en anomalie, ou en cours depuis assez longtemps, sur
     * une part que son suivi nomme dans `complaint_reports`. Le praticien dit l'objet de sa
     * réclamation (`reason`) ; Ophelix écrit le rapport d'après la facture et ses retours, le chiffre
     * pour son destinataire et le fait partir par la boîte aux lettres du praticien. L'appel vaut
     * confirmation de l'envoi. Le rapport passe `sent`, puis `accepted` ou `rejected` au retour du
     * service d'accueil. 409 quand aucun rapport n'est ouvert sur la part, quand un rapport sur cette
     * part attend déjà son retour, ou, en production, quand la boîte du praticien ou le département de
     * son lieu d'exercice manque. En mode test sans boîte, le simulateur le tient pour parti.
     *
     * `POST /v1/complaint_reports`
     *
     * @param array{claim: string|\Ophelix\Resources\Claim, part: 'amo'|'amc'|\Ophelix\Enums\ReturnPart, reason: string, phone?: string|null, email?: string|null, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ComplaintReport
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\ComplaintReport
    {
        return $this->request('post', '/v1/complaint_reports', $params, $opts, \Ophelix\Resources\ComplaintReport::class);
    }

    /**
     * Lire un rapport de réclamation.
     *
     * `GET /v1/complaint_reports/{report}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ComplaintReport
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $report, array $params = [], array $opts = []): \Ophelix\Resources\ComplaintReport
    {
        return $this->request('get', $this->buildPath('/v1/complaint_reports/%s', $report), $params, $opts, \Ophelix\Resources\ComplaintReport::class);
    }

    /**
     * Lire le fichier d'un rapport de réclamation.
     *
     * Le fichier tel qu'il est parti : compressé, puis chiffré pour son destinataire, que lui seul
     * déchiffre.
     *
     * `GET /v1/complaint_reports/{report}/contents`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ComplaintReportContents
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function contents(string $report, array $params = [], array $opts = []): \Ophelix\Resources\ComplaintReportContents
    {
        return $this->request('get', $this->buildPath('/v1/complaint_reports/%s/contents', $report), $params, $opts, \Ophelix\Resources\ComplaintReportContents::class);
    }
}
