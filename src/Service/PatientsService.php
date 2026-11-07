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
     * Exporter les données d'un patient.
     *
     * Tout ce qu'Ophelix garde d'un patient : identité, lectures de droits, factures et prestations,
     * devis, ententes préalables, paiements et rejets. L'export laisse sa trace dans le journal
     * d'audit.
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
     * Chaque patient rendu laisse une trace dans le journal d'audit. `name` et `nir` retrouvent un
     * patient sans que son identité, chiffrée, passe en clair dans la base.
     *
     * `GET /v1/patients`
     *
     * @param array{name?: string, nir?: string, limit?: int, starting_after?: string, ending_before?: string, expand?: list<string>} $params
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
