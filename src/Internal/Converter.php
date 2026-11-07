<?php

namespace Ophelix\Internal;

use Ophelix\ApiResponse;
use Ophelix\Collection;
use Ophelix\Generated\ObjectTypes;
use Ophelix\OphelixObject;

/**
 * @internal Le JSON de l'API en objets : tout tableau qui porte `object` devient la classe de ce
 * type, une liste devient une `Collection`.
 */
final class Converter
{
    public static function convert(mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value;
        }
        if (array_is_list($value)) {
            return array_map(self::convert(...), $value);
        }

        $object = $value['object'] ?? null;
        if ($object === 'list' && is_array($value['data'] ?? null)) {
            return self::collection($value, OphelixObject::class);
        }
        if (is_string($object)) {
            $class = ObjectTypes::MAP[$object] ?? OphelixObject::class;

            return $class::constructFrom($value);
        }

        return array_map(self::convert(...), $value);
    }

    /**
     * Une page de liste, dont chaque objet devient `$class` s'il n'a pas de classe à lui.
     *
     * @template T of OphelixObject
     *
     * @param array<array-key, mixed> $json
     * @param class-string<T> $class
     * @param (\Closure(array<string, mixed>): Collection<T>)|null $fetch
     * @param array<string, mixed> $params
     *
     * @return Collection<T>
     */
    public static function collection(array $json, string $class, ?ApiResponse $response = null, ?\Closure $fetch = null, array $params = []): Collection
    {
        $data = [];
        foreach (is_array($json['data'] ?? null) ? $json['data'] : [] as $item) {
            if (is_array($item)) {
                $data[] = $class::constructFrom($item);
            }
        }

        /** @var list<T> $data */
        return new Collection(
            data: $data,
            has_more: ($json['has_more'] ?? false) === true,
            url: is_string($json['url'] ?? null) ? $json['url'] : '',
            fetch: $fetch,
            params: $params,
            lastResponse: $response,
        );
    }

    /** L'inverse de `convert()` : des tableaux, comme l'API les a rendus. */
    public static function unconvert(mixed $value): mixed
    {
        if ($value instanceof OphelixObject) {
            return $value->toArray();
        }
        if ($value instanceof Collection) {
            return $value->jsonSerialize();
        }
        if (is_array($value)) {
            return array_map(self::unconvert(...), $value);
        }

        return $value;
    }
}
