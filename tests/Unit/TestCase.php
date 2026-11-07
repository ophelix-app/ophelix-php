<?php

namespace Ophelix\Tests\Unit;

use Ophelix\OphelixClient;
use Ophelix\Tests\Support\FakeHttpClient;

abstract class TestCase extends \PHPUnit\Framework\TestCase
{
    /** @var list<float> */
    protected array $sleeps = [];

    /** @param array<string, mixed> $options */
    protected function client(FakeHttpClient $http, array $options = []): OphelixClient
    {
        $this->sleeps = [];

        return new OphelixClient('sk_test_unit', $options + [
            'http_client' => $http,
            'base_url' => 'https://api.example.test/',
            'sleep' => function (float $seconds): void {
                $this->sleeps[] = $seconds;
            },
        ]);
    }
}
