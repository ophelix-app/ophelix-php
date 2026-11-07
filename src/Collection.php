<?php

namespace Ophelix;

/**
 * Une page d'une liste, du plus récent au plus ancien. `$page->data` ne porte que cette page ;
 * un `foreach` sur la liste parcourt toutes les pages, en demandant la suivante quand la
 * précédente est lue.
 *
 *     foreach ($ophelix->claims->all(['status' => 'paid']) as $claim) { … }
 *
 * @template T of OphelixObject
 *
 * @implements \IteratorAggregate<int, T>
 */
final class Collection implements \IteratorAggregate, \JsonSerializable
{
    /**
     * @param list<T> $data
     * @param (\Closure(array<string, mixed>): self<T>)|null $fetch Demande une autre page.
     * @param array<string, mixed> $params Les filtres de la première page.
     */
    public function __construct(
        public readonly array $data,
        public readonly bool $has_more,
        public readonly string $url,
        private readonly ?\Closure $fetch = null,
        private readonly array $params = [],
        private readonly ?ApiResponse $lastResponse = null,
    ) {}

    /** @return \Generator<int, T> */
    public function getIterator(): \Generator
    {
        return $this->autoPagingIterator();
    }

    /**
     * Chaque objet, page après page. Avec `ending_before`, le parcours remonte vers les plus
     * récents, et chaque page se lit à l'envers.
     *
     * @return \Generator<int, T>
     */
    public function autoPagingIterator(): \Generator
    {
        $backwards = isset($this->params['ending_before']);
        $rest = array_diff_key($this->params, ['starting_after' => true, 'ending_before' => true]);
        $page = $this;

        while (true) {
            foreach ($backwards ? array_reverse($page->data) : $page->data as $item) {
                yield $item;
            }

            if (! $page->has_more || $page->data === [] || $this->fetch === null) {
                return;
            }

            $edge = $backwards ? $page->data[0] : $page->data[count($page->data) - 1];
            $id = $edge['id'];
            if (! is_string($id)) {
                return;
            }

            $page = ($this->fetch)($rest + [$backwards ? 'ending_before' : 'starting_after' => $id]);
        }
    }

    /** @return T|null */
    public function first(): ?OphelixObject
    {
        return $this->data[0] ?? null;
    }

    public function isEmpty(): bool
    {
        return $this->data === [];
    }

    /** La réponse HTTP qui a porté cette page. */
    public function getLastResponse(): ?ApiResponse
    {
        return $this->lastResponse;
    }

    /** @return array{object: 'list', url: string, has_more: bool, data: list<array<string, mixed>>} */
    public function jsonSerialize(): array
    {
        return [
            'object' => 'list',
            'url' => $this->url,
            'has_more' => $this->has_more,
            'data' => array_map(fn(OphelixObject $item) => $item->toArray(), $this->data),
        ];
    }
}
