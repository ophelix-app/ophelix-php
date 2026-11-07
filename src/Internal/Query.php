<?php

namespace Ophelix\Internal;

use Ophelix\OphelixObject;

/**
 * @internal Les paramètres comme l'API les lit : `expand[]=patient`, `created[gte]=1793890000`.
 */
final class Query
{
    /** @param array<array-key, mixed> $params */
    public static function encode(array $params): string
    {
        $parts = [];
        foreach ($params as $key => $value) {
            self::add($parts, (string) $key, $value);
        }

        return implode('&', $parts);
    }

    /**
     * Ce qui part en JSON : une énumération vaut sa valeur, un objet de l'API son identifiant.
     */
    public static function normalize(mixed $value): mixed
    {
        if ($value instanceof \BackedEnum) {
            return $value->value;
        }
        if ($value instanceof OphelixObject && is_string($value['id'])) {
            return $value['id'];
        }
        if (is_array($value)) {
            return array_map(self::normalize(...), $value);
        }

        return $value;
    }

    /** @param list<string> $parts */
    private static function add(array &$parts, string $key, mixed $value): void
    {
        if ($value instanceof \DateTimeInterface) {
            $value = $value->getTimestamp();
        }
        $value = self::normalize($value);

        if ($value === null) {
            return;
        }
        if (is_array($value)) {
            $list = array_is_list($value);
            foreach ($value as $name => $item) {
                self::add($parts, $list ? "{$key}[]" : "{$key}[{$name}]", $item);
            }

            return;
        }
        if (is_bool($value)) {
            $value = $value ? 'true' : 'false';
        }
        if (! is_scalar($value)) {
            throw new \Ophelix\Exception\InvalidArgumentException("Le paramètre {$key} ne se met pas dans une adresse.");
        }

        $parts[] = str_replace(['%5B', '%5D'], ['[', ']'], rawurlencode($key)) . '=' . rawurlencode((string) $value);
    }
}
