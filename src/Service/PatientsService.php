<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `patients` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class PatientsService extends AbstractService
{
    /**
     * Qualifier l'identité d'un patient.
     *
     * Rattache la recherche INSi qui a trouvé le patient, la pièce d'identité qu'il présente, et dit
     * son identité douteuse ou fictive. Le statut en découle : `qualified` avec un INS de type NIR et
     * une pièce à haut niveau de confiance. Seule une identité qualifiée rend son matricule INS en
     * entier.
     *
     * `POST /v1/patients/{patient}/identity`
     *
     * @param array{insi_call?: string|\Ophelix\Resources\InsiCall, refusal?: array{insi_call?: string|\Ophelix\Resources\InsiCall, reason?: string}, local_traits?: array{birth_name?: string|null, first_names?: string|null, first_name?: string|null, birth_date?: string|null, birth_date_fictitious?: bool, sex?: 'F'|'M'|'I'|null, birth_place?: string|null, birth_place_label?: string|null, used_name?: string|null, used_first_name?: string|null, phone?: string|null, email?: string|null, address?: string|null}, document?: 'identity_card'|'passport'|'residence_permit'|'electronic_identity'|'trusted_third_party'|'vitale_app'|'family_record_book'|'none'|\Ophelix\Enums\IdentityDocument, validated?: bool, attested?: bool, doubtful?: bool, homonym?: bool, fictitious?: bool, provisional?: bool} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Patient
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function identity(string $patient, array $params = [], array $opts = []): \Ophelix\Resources\Patient
    {
        return $this->request('post', $this->buildPath('/v1/patients/%s/identity', $patient), $params, $opts, \Ophelix\Resources\Patient::class);
    }

    /**
     * Exporter les données d'un patient.
     *
     * Tout ce qu'Ophelix garde d'un patient : identité, lectures de droits, factures et prestations,
     * devis, ententes préalables, paiements, rejets et rapports de réclamation, ordonnances
     * numériques, enveloppes de dépistage, et chaque appel aux téléservices fait pour lui. L'export
     * laisse sa trace dans le journal d'audit.
     *
     * `GET /v1/patients/{patient}/export`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\PatientExport
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function export(string $patient, array $params = [], array $opts = []): \Ophelix\Resources\PatientExport
    {
        return $this->request('get', $this->buildPath('/v1/patients/%s/export', $patient), $params, $opts, \Ophelix\Resources\PatientExport::class);
    }

    /**
     * Effacer un patient.
     *
     * Efface ce qui n'est sous aucune obligation de conservation, l'identité comprise quand rien ne
     * reste. Une facture signée reste, avec ce qu'elle cite : `retained` dit pourquoi et jusqu'à
     * quand. Rejouable : un nouvel appel, une fois la conservation finie, efface le reste.
     *
     * `POST /v1/patients/{patient}/erase`
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\PatientErasure
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function erase(string $patient, array $params = [], array $opts = []): \Ophelix\Resources\PatientErasure
    {
        return $this->request('post', $this->buildPath('/v1/patients/%s/erase', $patient), $params, $opts, \Ophelix\Resources\PatientErasure::class);
    }

    /**
     * Lister les patients.
     *
     * Chaque patient rendu laisse une trace dans le journal d'audit. `birth_date`, `last_name`,
     * `first_name`, `exact` et `ins` font la recherche d'antériorité de l'identité, un champ par trait
     * ; `name` et `nir` retrouvent un patient de facturation. Aucun ne passe l'identité, chiffrée, en
     * clair dans la base.
     *
     * `GET /v1/patients`
     *
     * @param array{name?: string, nir?: string, identity_review?: 'true'|'false'|'1'|'0', birth_date?: string, last_name?: string, first_name?: string, exact?: 'true'|'false'|'1'|'0', ins?: string, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Patient>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function all(array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection('/v1/patients', $params, $opts, \Ophelix\Resources\Patient::class);
    }

    /**
     * Créer un patient.
     *
     * Crée un patient par son identité de santé, sans carte Vitale : les cinq traits stricts de sa
     * pièce d'identité sous `local_traits`, jamais préremplis. L'identité naît provisoire. Une fiche
     * proche (même date de naissance, nom ou prénom égal ou voisin) refuse la création par
     * `patient_possible_duplicate`, sauf `create_anyway: true`. Récupérez ensuite l'INS par `POST
     * /v1/insi_calls` et validez l'identité par `POST /v1/patients/{id}/identity`.
     *
     * `POST /v1/patients`
     *
     * @param array{local_traits?: array{birth_name?: string|null, first_names?: string|null, first_name?: string|null, birth_date?: string|null, birth_date_fictitious?: bool, sex?: 'F'|'M'|'I'|null, birth_place?: string|null, birth_place_label?: string|null, used_name?: string|null, used_first_name?: string|null, phone?: string|null, email?: string|null, address?: string|null}, document?: 'identity_card'|'passport'|'residence_permit'|'electronic_identity'|'trusted_third_party'|'vitale_app'|'family_record_book'|'none'|\Ophelix\Enums\IdentityDocument, validated?: bool, attested?: bool, doubtful?: bool, homonym?: bool, fictitious?: bool, operator?: string|null, create_anyway?: bool} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Patient
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function create(array $params = [], array $opts = []): \Ophelix\Resources\Patient
    {
        return $this->request('post', '/v1/patients', $params, $opts, \Ophelix\Resources\Patient::class);
    }

    /**
     * Lire un patient.
     *
     * `GET /v1/patients/{patient}`
     *
     * @param array{expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Patient
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function retrieve(string $patient, array $params = [], array $opts = []): \Ophelix\Resources\Patient
    {
        return $this->request('get', $this->buildPath('/v1/patients/%s', $patient), $params, $opts, \Ophelix\Resources\Patient::class);
    }

    /**
     * Tenir la complémentaire de la fiche d'un patient.
     *
     * La fiche garde la complémentaire du patient d'une visite à l'autre. Une facture la prend pour
     * support quand elle porte `complementary.patient_file`. Changer `organization` efface les champs
     * que la requête ne redonne pas, et retire la convention retenue des brouillons qui s'en servent.
     *
     * `PATCH /v1/patients/{patient}`
     *
     * @param array{metadata?: array<string, string>|null, complementary: array{management?: 'single'|'separate'|\Ophelix\Enums\ComplementaryManagement|null, organization?: string|null, mutual_number?: string|null, contract?: string|null, insured_identifier?: string|null, processing_indicator?: string|null, routing_code?: string|null, pricing_service_routing?: string|null, convention_type?: string|null, secondary_criterion?: string|null, valid_from?: string|null, valid_until?: string|null}} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\Patient
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function update(string $patient, array $params, array $opts = []): \Ophelix\Resources\Patient
    {
        return $this->request('patch', $this->buildPath('/v1/patients/%s', $patient), $params, $opts, \Ophelix\Resources\Patient::class);
    }

    /**
     * Lister les droits lus d'un patient.
     *
     * Du plus récent au plus ancien : la première Coverage est la dernière lecture.
     *
     * `GET /v1/patients/{patient}/coverages`
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Collection<\Ophelix\Resources\Coverage>
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function coverages(string $patient, array $params = [], array $opts = []): \Ophelix\Collection
    {
        return $this->requestCollection($this->buildPath('/v1/patients/%s/coverages', $patient), $params, $opts, \Ophelix\Resources\Coverage::class);
    }
}
