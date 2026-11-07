<?php

namespace Ophelix;

use Ophelix\Internal\Converter;

/**
 * Un objet rendu par l'API. Ses champs se lisent comme des propriétés (`$claim->status`) ou comme
 * un tableau (`$claim['status']`). Un champ que l'API ajoute plus tard se lit aussi, sans mise à
 * jour de la bibliothèque ; un champ absent vaut `null`.
 *
 * Un objet ne se modifie pas : passez par la méthode `update()` de son service.
 *
 * @implements \ArrayAccess<string, mixed>
 * @implements \IteratorAggregate<string, mixed>
 */
class OphelixObject implements \ArrayAccess, \IteratorAggregate, \JsonSerializable
{
    /** La valeur de `object` que porte cette classe. */
    public const OBJECT_NAME = '';

    /**
     * @param array<string, mixed> $values Déjà converties.
     */
    final public function __construct(
        private readonly array $values = [],
        private readonly ?ApiResponse $lastResponse = null,
    ) {}

    /**
     * @param array<array-key, mixed> $values Telles que décodées du JSON.
     */
    public static function constructFrom(array $values, ?ApiResponse $response = null): static
    {
        $converted = [];
        foreach ($values as $key => $value) {
            $converted[(string) $key] = Converter::convert($value);
        }

        return new static($converted, $response);
    }

    public function __get(string $name): mixed
    {
        return $this->values[$name] ?? null;
    }

    public function __isset(string $name): bool
    {
        return isset($this->values[$name]);
    }

    public function __set(string $name, mixed $value): void
    {
        throw new \LogicException("Un objet de l'API se lit, il ne se modifie pas : passez par update().");
    }

    public function __unset(string $name): void
    {
        throw new \LogicException("Un objet de l'API se lit, il ne se modifie pas : passez par update().");
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->values[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->values[$offset] ?? null;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        throw new \LogicException("Un objet de l'API se lit, il ne se modifie pas : passez par update().");
    }

    public function offsetUnset(mixed $offset): void
    {
        throw new \LogicException("Un objet de l'API se lit, il ne se modifie pas : passez par update().");
    }

    /** @return \ArrayIterator<string, mixed> */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->values);
    }

    /** @return list<string> */
    public function keys(): array
    {
        return array_keys($this->values);
    }

    /**
     * L'objet en tableaux, comme l'API l'a rendu.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_map(Converter::unconvert(...), $this->values);
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }

    /** La réponse HTTP qui a porté l'objet : `Request-Id`, code, en-têtes. */
    public function getLastResponse(): ?ApiResponse
    {
        return $this->lastResponse;
    }
}
