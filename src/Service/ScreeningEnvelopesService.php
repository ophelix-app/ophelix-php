<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `screeningEnvelopes` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class ScreeningEnvelopesService extends AbstractService
{
    /**
     * Lister les enveloppes du dépistage.
     *
     * `GET /v1/screening_envelopes`
     *
     * @param array{direction?: 'outgoing'|'incoming'|\Ophelix\Enums\ScreeningEnvelopeDirection, status?: 'draft'|'sending'|'sent'|'acknowledged'|'failed'|'received'|'purged'|\Ophelix\Enums\ScreeningEnvelopeStatus, claim?: string|\Ophelix\Resources\Claim, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\ScreeningEnvelope>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/screening_envelopes', $params, $opts, \Ophelix\Resources\ScreeningEnvelope::class);
    }

    /**
     * Composer une enveloppe du dépistage.
     *
     * Chez l'orthoptiste, depuis sa rétinographie télétransmise (AMY 6,7) signée en SESAM-Vitale ou en
     * mode dégradé : les quatre clichés, les coordonnées du prescripteur et du patient, les données
     * cliniques d'orientation et le compte rendu, ces deux derniers facultatifs. Le fichier des
     * données administratives vient de la facture. L'enveloppe attend son envoi (`draft`).
     *
     * `POST /v1/screening_envelopes`
     *
     * @param array{claim: string|\Ophelix\Resources\Claim, recipient: string, images: list<array{media_type: 'image/jpeg'|'image/png', data: string}>, prescriber: array{address?: array{line?: string|null, postal_code?: string|null, city?: string|null}|null, phone?: string|null, email?: string|null, last_name: string, first_name?: string|null, rpps?: string|null}, metadata?: array<string, string>|null, patient_contact?: array{address?: array{line?: string|null, postal_code?: string|null, city?: string|null}|null, phone?: string|null, email?: string|null}|null, clinical_data?: array{media_type?: 'application/pdf'|'image/jpeg'|'image/png', data?: string}|null, report?: string|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ScreeningEnvelope
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params, array $opts = []): \Ophelix\Resources\ScreeningEnvelope
    {
        return $this->request('post', '/v1/screening_envelopes', $params, $opts, \Ophelix\Resources\ScreeningEnvelope::class);
    }

    /**
     * Lire une enveloppe du dépistage.
     *
     * `GET /v1/screening_envelopes/{envelope}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ScreeningEnvelope
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $envelope, array $params = [], array $opts = []): \Ophelix\Resources\ScreeningEnvelope
    {
        return $this->request('get', $this->buildPath('/v1/screening_envelopes/%s', $envelope), $params, $opts, \Ophelix\Resources\ScreeningEnvelope::class);
    }

    /**
     * Lire le contenu d'une enveloppe du dépistage.
     *
     * Les clichés, les données cliniques, le compte rendu de l'orthoptiste, les coordonnées du patient
     * et du prescripteur, et le fichier des données administratives lu : identification du
     * bénéficiaire et contexte de facturation à montrer avant de facturer la lecture. Chez
     * l'orthoptiste, l'archive telle qu'elle part. Des numéros d'immatriculation entiers : chaque
     * lecture se trace, et une consultation de support ne l'obtient pas.
     *
     * `GET /v1/screening_envelopes/{envelope}/contents`
     *
     * @param array{adr_answered?: 'true'|'false'|'1'|'0', expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ScreeningEnvelopeContents
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function contents(string $envelope, array $params = [], array $opts = []): \Ophelix\Resources\ScreeningEnvelopeContents
    {
        return $this->request('get', $this->buildPath('/v1/screening_envelopes/%s/contents', $envelope), $params, $opts, \Ophelix\Resources\ScreeningEnvelopeContents::class);
    }

    /**
     * Demander les droits du bénéficiaire à ADRi.
     *
     * Chez l'ophtalmologiste, en maladie et en maternité seulement : Ophelix interroge le service ADRi
     * avec l'identification que porte le fichier des données administratives de l'enveloppe reçue, et
     * rattache à l'enveloppe la couverture qui en naît (`rights_coverage`). La feuille de la lecture
     * s'appuie alors sur elle, et le fichier ne donne plus que le contexte de facturation. Hors
     * maladie et maternité, 409. Une faute d'ADRi (`adri_fault`, `adri_response_unusable`) ne rattache
     * rien : la feuille se prépare d'après le fichier.
     *
     * `POST /v1/screening_envelopes/{envelope}/rights`
     *
     * @param array{reference_date: string, adri?: array{scenario?: 'adri_open'|'adri_ald'|'adri_ald_2'|'adri_full_cover'|'adri_maternity'|'adri_local_regime'|'adri_agricultural_local_regime'|'adri_other_organism'|'adri_c2s'|'adri_leaving_c2s'|'adri_state_medical_aid'|'adri_c2s_by_amc'|'adri_solidarity_fund'|'adri_work_accidents'|'adri_no_amo_rights'|'adri_unknown_service'|'adri_unknown_ald'|'adri_separate_management'|'adri_fault'|'adri_opposed'|'adri_cps_removed', response?: string}} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ScreeningEnvelope
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function rights(string $envelope, array $params, array $opts = []): \Ophelix\Resources\ScreeningEnvelope
    {
        return $this->request('post', $this->buildPath('/v1/screening_envelopes/%s/rights', $envelope), $params, $opts, \Ophelix\Resources\ScreeningEnvelope::class);
    }

    /**
     * Déposer une enveloppe reçue.
     *
     * Chez l'ophtalmologiste, la pièce jointe `IHE_XDM.zip` d'un courriel du dispositif reçu hors
     * d'une boîte MSSanté réglée dans Ophelix. Sa structure et son fichier des données administratives
     * se contrôlent, ses éléments s'extraient, l'archive elle-même ne se garde pas. Une enveloppe
     * illisible répond 422 sur `archive` : l'ophtalmologiste se tourne vers l'orthoptiste.
     *
     * `POST /v1/screening_envelopes/import`
     *
     * @param array{archive: string, practitioner?: string|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ScreeningEnvelope
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function import(array $params, array $opts = []): \Ophelix\Resources\ScreeningEnvelope
    {
        return $this->request('post', '/v1/screening_envelopes/import', $params, $opts, \Ophelix\Resources\ScreeningEnvelope::class);
    }

    /**
     * Envoyer une enveloppe du dépistage.
     *
     * Par la boîte MSSanté du praticien, avec un objet `[CRRTN][id]` et une demande d'accusé de
     * réception. L'enveloppe passe `sending`, puis `sent` une fois remise au serveur, puis
     * `acknowledged` à l'accusé de l'ophtalmologiste. Une enveloppe `failed` se renvoie. En mode test
     * sans boîte MSSanté, le simulateur la tient pour remise.
     *
     * `POST /v1/screening_envelopes/{envelope}/send`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ScreeningEnvelope
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function send(string $envelope, array $params = [], array $opts = []): \Ophelix\Resources\ScreeningEnvelope
    {
        return $this->request('post', $this->buildPath('/v1/screening_envelopes/%s/send', $envelope), $params, $opts, \Ophelix\Resources\ScreeningEnvelope::class);
    }

    /**
     * Rattacher la facture de la lecture.
     *
     * Chez l'ophtalmologiste, la facture de la lecture différée (BGQP140) tirée de l'enveloppe reçue :
     * les deux factures du dépistage sont alors liées par l'enveloppe. Sans `claim`, Ophelix prépare
     * la feuille brouillon de la lecture d'après le fichier des données administratives : le patient
     * et ses droits saisis, la nature d'assurance et son contexte, l'acte BGQP140. Le praticien la
     * complète et la signe ; elle part en SESAM sans Vitale.
     *
     * `POST /v1/screening_envelopes/{envelope}/reading_claim`
     *
     * @param array{claim?: string|\Ophelix\Resources\Claim, practitioner?: string|\Ophelix\Resources\Practitioner, unit_price_cents?: int} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ScreeningEnvelope
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function readingClaim(string $envelope, array $params = [], array $opts = []): \Ophelix\Resources\ScreeningEnvelope
    {
        return $this->request('post', $this->buildPath('/v1/screening_envelopes/%s/reading_claim', $envelope), $params, $opts, \Ophelix\Resources\ScreeningEnvelope::class);
    }
}
