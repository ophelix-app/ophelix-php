<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `supportingDocuments` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class SupportingDocumentsService extends AbstractService
{
    /**
     * Lister les pièces justificatives.
     *
     * Du plus récent au plus ancien. Chaque lecture d'une pièce est tracée.
     *
     * `GET /v1/supporting-documents`
     *
     * @param array{status?: 'draft'|'attached'|'sent'|'acknowledged'|'rejected'|'paper'|'disc_saved'|'disc_archived'|\Ophelix\Enums\SupportingDocumentStatus, claim?: string|\Ophelix\Resources\Claim, batch?: string|\Ophelix\Resources\Batch, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\SupportingDocument>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/supporting-documents', $params, $opts, \Ophelix\Resources\SupportingDocument::class);
    }

    /**
     * Déposer une pièce justificative.
     *
     * Reçoit une ordonnance ou la feuille de soins papier d'une feuille dégradée, en PDF ou en images,
     * et la convertit au format SCOR : PDF/A-1b en noir et blanc, 200 points par pouce, 250 Ko au
     * plus. Une page blanche, trop sombre ou en double est refusée. Avec `nature` et `claims`, la
     * pièce est jointe et partira avec le lot de pièces qui suit le lot de ses feuilles. Trop lourde,
     * elle se numérise à nouveau à une définition plus basse (`resolution`), ou s'abandonne pour le
     * papier (`send_on_paper`).
     *
     * `POST /v1/supporting-documents`
     *
     * @param array{contents?: string, pages?: list<string>, file_name?: string, nature?: 'prescription'|'exception_prescription'|'bizone_prescription'|'claim_form'|'nursing_care_plan'|'other'|'referring_midwife_declaration'|'orthopedic_appliance_prescription'|'hearing_aid_quote'|'medical_bed_quote'|'orthoprosthesis_quote'|'orthosis_quote'|'foot_orthosis_quote'|'ocular_facial_prosthesis_quote'|'iseikonic_lens_quote'|'other_quote'|'perineal_probe_detailed_invoice'|'medical_bed_repair_detailed_invoice'|'phototherapy_detailed_invoice'|'wheelchair_repair_detailed_invoice'|'other_detailed_invoice'|'foot_orthosis_shipping_invoice'|'cochlear_processor_repair_invoice'|'facial_prosthesis_invoice'|'socket_renewal_invoice'|'solidarity_coverage_invoice'|'other_invoice'|\Ophelix\Enums\SupportingDocumentNature, claims?: list<string>, prescriber?: string|null, prescribed_on?: string|null, resolution?: int, send_on_paper?: bool, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\SupportingDocument
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params = [], array $opts = []): \Ophelix\Resources\SupportingDocument
    {
        return $this->request('post', '/v1/supporting-documents', $params, $opts, \Ophelix\Resources\SupportingDocument::class);
    }

    /**
     * Lire une pièce justificative.
     *
     * `GET /v1/supporting-documents/{supportingDocument}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\SupportingDocument
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $supportingDocument, array $params = [], array $opts = []): \Ophelix\Resources\SupportingDocument
    {
        return $this->request('get', $this->buildPath('/v1/supporting-documents/%s', $supportingDocument), $params, $opts, \Ophelix\Resources\SupportingDocument::class);
    }

    /**
     * Qualifier une pièce justificative.
     *
     * Sa nature, son prescripteur, la date de la prescription. Une pièce partie ne se modifie plus.
     *
     * `PATCH /v1/supporting-documents/{supportingDocument}`
     *
     * @param array{nature?: 'prescription'|'exception_prescription'|'bizone_prescription'|'claim_form'|'nursing_care_plan'|'other'|'referring_midwife_declaration'|'orthopedic_appliance_prescription'|'hearing_aid_quote'|'medical_bed_quote'|'orthoprosthesis_quote'|'orthosis_quote'|'foot_orthosis_quote'|'ocular_facial_prosthesis_quote'|'iseikonic_lens_quote'|'other_quote'|'perineal_probe_detailed_invoice'|'medical_bed_repair_detailed_invoice'|'phototherapy_detailed_invoice'|'wheelchair_repair_detailed_invoice'|'other_detailed_invoice'|'foot_orthosis_shipping_invoice'|'cochlear_processor_repair_invoice'|'facial_prosthesis_invoice'|'socket_renewal_invoice'|'solidarity_coverage_invoice'|'other_invoice'|\Ophelix\Enums\SupportingDocumentNature, prescriber?: string|null, prescribed_on?: string|null, file_name?: string|null, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\SupportingDocument
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function update(string $supportingDocument, array $params = [], array $opts = []): \Ophelix\Resources\SupportingDocument
    {
        return $this->request('patch', $this->buildPath('/v1/supporting-documents/%s', $supportingDocument), $params, $opts, \Ophelix\Resources\SupportingDocument::class);
    }

    /**
     * Retirer une pièce justificative.
     *
     * Seulement avant son départ, et avec `confirmed` : votre logiciel demande au praticien de
     * confirmer toute suppression d'une pièce avant de l'envoyer. Ses feuilles retrouvent leur état
     * d'avant.
     *
     * `DELETE /v1/supporting-documents/{supportingDocument}`
     *
     * @param array{confirmed: bool} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\DeletedObject
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function delete(string $supportingDocument, array $params, array $opts = []): \Ophelix\Resources\DeletedObject
    {
        return $this->request('delete', $this->buildPath('/v1/supporting-documents/%s', $supportingDocument), $params, $opts, \Ophelix\Resources\DeletedObject::class);
    }

    /**
     * Lire le fichier d'une pièce.
     *
     * Le PDF/A-1b que SCOR transmet, encodé en base 64. La lecture est tracée.
     *
     * `GET /v1/supporting-documents/{supportingDocument}/file`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\SupportingDocumentFile
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function file(string $supportingDocument, array $params = [], array $opts = []): \Ophelix\Resources\SupportingDocumentFile
    {
        return $this->request('get', $this->buildPath('/v1/supporting-documents/%s/file', $supportingDocument), $params, $opts, \Ophelix\Resources\SupportingDocumentFile::class);
    }

    /**
     * Joindre une pièce à ses feuilles.
     *
     * La première feuille porte la pièce dans son dossier ; les suivantes la citeront par son
     * identifiant une fois accusée. Les feuilles sont signées, du même praticien, signées il y a
     * trente jours au plus.
     *
     * `POST /v1/supporting-documents/{supportingDocument}/attach`
     *
     * @param array{claims: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\SupportingDocument
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function attach(string $supportingDocument, array $params, array $opts = []): \Ophelix\Resources\SupportingDocument
    {
        return $this->request('post', $this->buildPath('/v1/supporting-documents/%s/attach', $supportingDocument), $params, $opts, \Ophelix\Resources\SupportingDocument::class);
    }

    /**
     * Adresser une pièce sur papier.
     *
     * Le praticien abandonne la numérisation d'une pièce mal numérisée et revient au papier : la pièce
     * passe à `paper`, et le dossier de sa feuille la citera comme pièce adressée sur papier.
     * Seulement avant son départ (`draft` ou `attached`) ; sinon `409 conflict`.
     *
     * `POST /v1/supporting-documents/{supportingDocument}/send_on_paper`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\SupportingDocument
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function sendOnPaper(string $supportingDocument, array $params = [], array $opts = []): \Ophelix\Resources\SupportingDocument
    {
        return $this->request('post', $this->buildPath('/v1/supporting-documents/%s/send_on_paper', $supportingDocument), $params, $opts, \Ophelix\Resources\SupportingDocument::class);
    }
}
