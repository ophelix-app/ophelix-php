<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `priorAgreements` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class PriorAgreementsService extends AbstractService
{
    /**
     * Lister les demandes d'entente préalable.
     *
     * `GET /v1/prior-agreements`
     *
     * @param array{status?: 'draft'|'sent'|'approved'|'refused'|'canceled'|\Ophelix\Enums\PriorAgreementStatus, patient?: string|\Ophelix\Resources\Patient, quote?: string|\Ophelix\Resources\Quote, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\PriorAgreement>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/prior-agreements', $params, $opts, \Ophelix\Resources\PriorAgreement::class);
    }

    /**
     * Préparer une demande d'entente préalable.
     *
     * Sur un devis, elle en reprend le praticien, le patient et les lignes. Sans devis, elle nomme ses
     * actes.
     *
     * `POST /v1/prior-agreements`
     *
     * @param array{quote?: string|\Ophelix\Resources\Quote, practitioner?: string|\Ophelix\Resources\Practitioner, patient?: string|\Ophelix\Resources\Patient, lines?: list<array{nomenclature: 'ngap'|'ccam'|'lpp'|'biology'|'medication'|\Ophelix\Enums\ClaimLineNomenclature, code: string, quantity?: int, coefficient?: int|float}>, urgent?: bool, metadata?: array<string, string>|null} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\PriorAgreement
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params = [], array $opts = []): \Ophelix\Resources\PriorAgreement
    {
        return $this->request('post', '/v1/prior-agreements', $params, $opts, \Ophelix\Resources\PriorAgreement::class);
    }

    /**
     * Lire une demande d'entente préalable.
     *
     * `GET /v1/prior-agreements/{agreement}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\PriorAgreement
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $agreement, array $params = [], array $opts = []): \Ophelix\Resources\PriorAgreement
    {
        return $this->request('get', $this->buildPath('/v1/prior-agreements/%s', $agreement), $params, $opts, \Ophelix\Resources\PriorAgreement::class);
    }

    /**
     * Envoyer une demande d'entente préalable.
     *
     * `paper` retient la date d'envoi du formulaire. `online` passe par le simulateur en mode test ;
     * le téléservice n'est pas encore raccordé en production : 503.
     *
     * `POST /v1/prior-agreements/{agreement}/send`
     *
     * @param array{channel: 'paper'|'online'|\Ophelix\Enums\PriorAgreementChannel, sent_on?: string} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\PriorAgreement
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function send(string $agreement, array $params, array $opts = []): \Ophelix\Resources\PriorAgreement
    {
        return $this->request('post', $this->buildPath('/v1/prior-agreements/%s/send', $agreement), $params, $opts, \Ophelix\Resources\PriorAgreement::class);
    }

    /**
     * Enregistrer la réponse de la caisse.
     *
     * Accord ou refus d'une demande envoyée. Le silence au-delà du délai l'accorde de lui-même.
     *
     * `POST /v1/prior-agreements/{agreement}/answer`
     *
     * @param array{decision: 'approved'|'refused', responded_on?: string, identifier?: string} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\PriorAgreement
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function answer(string $agreement, array $params, array $opts = []): \Ophelix\Resources\PriorAgreement
    {
        return $this->request('post', $this->buildPath('/v1/prior-agreements/%s/answer', $agreement), $params, $opts, \Ophelix\Resources\PriorAgreement::class);
    }

    /**
     * Annuler une demande d'entente préalable.
     *
     * `POST /v1/prior-agreements/{agreement}/cancel`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\PriorAgreement
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function cancel(string $agreement, array $params = [], array $opts = []): \Ophelix\Resources\PriorAgreement
    {
        return $this->request('post', $this->buildPath('/v1/prior-agreements/%s/cancel', $agreement), $params, $opts, \Ophelix\Resources\PriorAgreement::class);
    }
}
