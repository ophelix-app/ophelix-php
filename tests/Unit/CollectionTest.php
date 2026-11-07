<?php

namespace Ophelix\Tests\Unit;

use Ophelix\Resources\Claim;
use Ophelix\Tests\Support\FakeHttpClient;

final class CollectionTest extends TestCase
{
    /** @param list<string> $ids */
    private static function page(array $ids, bool $hasMore): \GuzzleHttp\Psr7\Response
    {
        return FakeHttpClient::json(200, [
            'object' => 'list',
            'url' => '/v1/claims',
            'has_more' => $hasMore,
            'data' => array_map(fn(string $id) => FakeHttpClient::claim($id), $ids),
        ]);
    }

    public function test_all_rend_la_premiere_page(): void
    {
        $http = new FakeHttpClient(self::page(['clm_3', 'clm_2'], true));

        $page = $this->client($http)->claims->all(['limit' => 2, 'status' => 'paid']);

        $this->assertCount(2, $page->data);
        $this->assertInstanceOf(Claim::class, $page->first());
        $this->assertTrue($page->has_more);
        $this->assertSame('req_unit', $page->getLastResponse()?->requestId);
        $this->assertSame('limit=2&status=paid', $http->requests[0]->getUri()->getQuery());
    }

    public function test_un_foreach_lit_toutes_les_pages_et_garde_les_filtres(): void
    {
        $http = new FakeHttpClient(self::page(['clm_5', 'clm_4'], true), self::page(['clm_3', 'clm_2'], true), self::page(['clm_1'], false));

        $ids = [];
        foreach ($this->client($http)->claims->all(['limit' => 2, 'status' => 'paid']) as $claim) {
            $ids[] = $claim->id;
        }

        $this->assertSame(['clm_5', 'clm_4', 'clm_3', 'clm_2', 'clm_1'], $ids);
        $this->assertSame(
            ['limit=2&status=paid', 'limit=2&status=paid&starting_after=clm_4', 'limit=2&status=paid&starting_after=clm_2'],
            array_map(fn($request) => $request->getUri()->getQuery(), $http->requests),
        );
    }

    public function test_ending_before_remonte_vers_les_plus_recents(): void
    {
        $http = new FakeHttpClient(self::page(['clm_4', 'clm_3'], true), self::page(['clm_6', 'clm_5'], false));

        $ids = [];
        foreach ($this->client($http)->claims->all(['limit' => 2, 'ending_before' => 'clm_2']) as $claim) {
            $ids[] = $claim->id;
        }

        $this->assertSame(['clm_3', 'clm_4', 'clm_5', 'clm_6'], $ids);
        $this->assertSame('limit=2&ending_before=clm_4', $http->requests[1]->getUri()->getQuery());
    }

    public function test_une_page_vide_ne_demande_rien_de_plus(): void
    {
        $http = new FakeHttpClient(self::page([], false));

        $page = $this->client($http)->claims->all();

        $this->assertTrue($page->isEmpty());
        $this->assertSame([], iterator_to_array($page));
        $this->assertSame(['object' => 'list', 'url' => '/v1/claims', 'has_more' => false, 'data' => []], $page->jsonSerialize());
    }
}
