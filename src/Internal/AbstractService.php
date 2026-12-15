<?php

namespace Ophelix\Internal;

use Ophelix\Collection;
use Ophelix\Exception\InvalidArgumentException;
use Ophelix\OphelixObject;

/**
 * @internal Ce que partagent les services générés.
 *
 * @phpstan-type RequestOptions array{idempotency_key?: string, api_version?: string, language?: string, workstation_proof?: string, max_retries?: int}
 */
abstract class AbstractService
{
    public function __construct(protected readonly Requestor $requestor) {}

    /**
     * @template T of OphelixObject
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     * @param class-string<T> $class
     *
     * @return T
     */
    protected function request(string $method, string $path, array $params, array $opts, string $class): OphelixObject
    {
        $response = $this->requestor->request($method, $path, $params, $opts);

        return $class::constructFrom($response->json ?? [], $response);
    }

    /**
     * @template T of OphelixObject
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     * @param class-string<T> $class
     *
     * @return Collection<T>
     */
    protected function requestCollection(string $path, array $params, array $opts, string $class): Collection
    {
        $fetch = function (array $page) use ($path, $opts, $class, &$fetch): Collection {
            $response = $this->requestor->request('get', $path, $page, $opts);

            return Converter::collection($response->json ?? [], $class, $response, $fetch, $page);
        };

        return $fetch($params);
    }

    /**
     * Une action qui rend une liste, comme `batches->send()` : elle garde sa méthode et son corps,
     * et rend la seule page reçue, qu'un `foreach` lit sans en demander d'autre.
     *
     * @template T of OphelixObject
     *
     * @param array<string, mixed> $params
     * @param RequestOptions $opts
     * @param class-string<T> $class
     *
     * @return Collection<T>
     */
    protected function requestPage(string $method, string $path, array $params, array $opts, string $class): Collection
    {
        $response = $this->requestor->request($method, $path, $params, $opts);

        return Converter::collection($response->json ?? [], $class, $response);
    }

    /** Un chemin dont chaque identifiant est vérifié et encodé. */
    protected function buildPath(string $template, string ...$ids): string
    {
        foreach ($ids as $id) {
            if (trim($id) === '') {
                throw new InvalidArgumentException("Un identifiant d'objet est attendu : une chaîne non vide.");
            }
        }

        return vsprintf($template, array_map(rawurlencode(...), $ids));
    }
}
