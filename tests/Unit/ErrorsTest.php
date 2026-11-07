<?php

namespace Ophelix\Tests\Unit;

use Ophelix\Exception\ApiConnectionException;
use Ophelix\Exception\ApiErrorException;
use Ophelix\Exception\ApiException;
use Ophelix\Exception\AuthenticationException;
use Ophelix\Exception\ExceptionInterface;
use Ophelix\Exception\IdempotencyException;
use Ophelix\Exception\InvalidRequestException;
use Ophelix\Exception\PermissionException;
use Ophelix\Exception\RateLimitException;
use Ophelix\Tests\Support\FakeHttpClient;
use PHPUnit\Framework\Attributes\DataProvider;

final class ErrorsTest extends TestCase
{
    /** @return iterable<array{int, string, string, class-string<ApiErrorException>}> */
    public static function types(): iterable
    {
        yield [404, 'invalid_request_error', 'resource_missing', InvalidRequestException::class];
        yield [401, 'authentication_error', 'invalid_api_key', AuthenticationException::class];
        yield [403, 'permission_error', 'insufficient_scope', PermissionException::class];
        yield [409, 'idempotency_error', 'idempotency_key_reused', IdempotencyException::class];
    }

    /** @param class-string<ApiErrorException> $class */
    #[DataProvider('types')]
    public function test_chaque_type_d_erreur_a_sa_classe(int $status, string $type, string $code, string $class): void
    {
        $http = new FakeHttpClient(FakeHttpClient::error($status, $type, $code));

        try {
            $this->client($http)->claims->retrieve('clm_1');
            $this->fail('Une exception était attendue.');
        } catch (ApiErrorException $exception) {
            $this->assertInstanceOf($class, $exception);
            $this->assertInstanceOf(ExceptionInterface::class, $exception);
            $this->assertSame($type, $exception->getErrorType());
            $this->assertSame($code, $exception->getErrorCode());
            $this->assertSame($status, $exception->getHttpStatus());
            $this->assertSame('req_unit', $exception->getRequestId());
            $this->assertSame("https://docs.ophelix.fr/erreurs#{$code}", $exception->getDocUrl());
        }

        $this->assertCount(1, $http->requests);
    }

    public function test_une_validation_garde_tous_ses_champs_fautifs(): void
    {
        $http = new FakeHttpClient(FakeHttpClient::error(422, 'invalid_request_error', 'parameter_invalid', [
            'param' => 'card',
            'errors' => [['param' => 'card', 'message' => 'Inconnue.'], ['param' => 'source', 'message' => 'Requise.']],
        ]));

        try {
            $this->client($http)->practitioners->create(['card' => 'x']);
            $this->fail('Une exception était attendue.');
        } catch (InvalidRequestException $exception) {
            $this->assertSame('card', $exception->getParam());
            $this->assertCount(2, $exception->getErrors());
        }
    }

    public function test_une_reponse_illisible_reste_une_erreur_de_l_api(): void
    {
        $http = new FakeHttpClient(FakeHttpClient::json(502, '<html>Bad gateway</html>'));

        try {
            $this->client($http, ['max_retries' => 0])->ping();
            $this->fail('Une exception était attendue.');
        } catch (ApiException $exception) {
            $this->assertSame(502, $exception->getHttpStatus());
            $this->assertSame('<html>Bad gateway</html>', $exception->getResponse()->body);
        }
    }

    public function test_un_429_sans_corps_reste_un_depassement_de_debit(): void
    {
        $http = new FakeHttpClient(FakeHttpClient::json(429, null));

        $this->expectException(RateLimitException::class);
        $this->client($http, ['max_retries' => 0])->claims->all();
    }

    public function test_une_coupure_qui_dure_devient_une_erreur_de_connexion(): void
    {
        $http = new FakeHttpClient('Connection refused');

        $this->expectException(ApiConnectionException::class);
        $this->client($http, ['max_retries' => 0])->claims->retrieve('clm_1');
    }
}
