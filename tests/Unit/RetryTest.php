<?php

namespace Ophelix\Tests\Unit;

use Ophelix\Exception\ApiException;
use Ophelix\Tests\Support\FakeHttpClient;

final class RetryTest extends TestCase
{
    public function test_un_429_se_reprend_apres_retry_after_avec_la_meme_cle(): void
    {
        $http = new FakeHttpClient(
            FakeHttpClient::error(429, 'rate_limit_error', 'rate_limit_exceeded')->withHeader('Retry-After', '3'),
            FakeHttpClient::json(201, FakeHttpClient::claim('clm_1')),
        );

        $claim = $this->client($http)->claims->create(['practitioner' => 'prac_1', 'patient' => 'pat_1']);

        $this->assertSame('clm_1', $claim->id);
        $this->assertSame([3.0], $this->sleeps);
        $this->assertSame($http->requests[0]->getHeaderLine('Idempotency-Key'), $http->requests[1]->getHeaderLine('Idempotency-Key'));
        $this->assertSame((string) $http->requests[0]->getBody(), (string) $http->requests[1]->getBody());
    }

    public function test_un_5xx_se_reprend_avec_un_delai_croissant_puis_s_abandonne(): void
    {
        $failure = FakeHttpClient::error(503, 'api_error', 'engine_unavailable');
        $http = new FakeHttpClient($failure, $failure, $failure);

        try {
            $this->client($http)->claims->secure('clm_1');
            $this->fail('Une exception était attendue.');
        } catch (ApiException $exception) {
            $this->assertSame('engine_unavailable', $exception->getErrorCode());
        }

        $this->assertCount(3, $http->requests);
        $this->assertCount(2, $this->sleeps);
        $this->assertGreaterThanOrEqual(0.25, $this->sleeps[0]);
        $this->assertLessThanOrEqual(0.5, $this->sleeps[0]);
        $this->assertGreaterThanOrEqual(0.5, $this->sleeps[1]);
        $this->assertLessThanOrEqual(1.0, $this->sleeps[1]);
    }

    public function test_une_cle_en_cours_se_reprend(): void
    {
        $http = new FakeHttpClient(
            FakeHttpClient::error(409, 'idempotency_error', 'idempotency_key_in_progress'),
            FakeHttpClient::json(200, FakeHttpClient::claim('clm_1', 'ready')),
        );

        $this->assertSame('ready', $this->client($http)->claims->finalize('clm_1')->status);
        $this->assertCount(2, $http->requests);
    }

    public function test_une_coupure_du_reseau_se_reprend(): void
    {
        $http = new FakeHttpClient('Connection reset', FakeHttpClient::json(200, FakeHttpClient::claim('clm_1')));

        $this->assertSame('clm_1', $this->client($http)->claims->retrieve('clm_1')->id);
        $this->assertCount(2, $http->requests);
    }

    public function test_les_reprises_se_coupent_par_appel(): void
    {
        $http = new FakeHttpClient(FakeHttpClient::error(500, 'api_error', 'api_error'));

        $this->expectException(ApiException::class);
        try {
            $this->client($http)->claims->retrieve('clm_1', [], ['max_retries' => 0]);
        } finally {
            $this->assertCount(1, $http->requests);
        }
    }
}
