<?php

namespace Ophelix\Internal;

use Ophelix\ApiResponse;
use Ophelix\Exception\ApiConnectionException;
use Ophelix\Exception\ApiErrorException;
use Ophelix\Exception\UnexpectedValueException;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Client\NetworkExceptionInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;

/**
 * @internal Le transport : en-têtes, idempotence, reprises, erreurs.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
final class Requestor
{
    private const MAX_RETRY_AFTER = 60.0;

    /**
     * @param \Closure(float): void $sleep Attend, en secondes.
     */
    public function __construct(
        private readonly string $apiKey,
        private readonly string $apiVersion,
        private readonly string $baseUrl,
        private readonly int $maxRetries,
        private readonly ClientInterface $httpClient,
        private readonly RequestFactoryInterface $requestFactory,
        private readonly StreamFactoryInterface $streamFactory,
        private readonly string $userAgent,
        private readonly \Closure $sleep,
        private readonly ?string $language = null,
    ) {}

    /**
     * @param array<string, mixed> $params La chaîne de requête d'une lecture, le corps d'une écriture.
     * @param RequestOptions $opts
     */
    public function request(string $method, string $path, array $params, array $opts): ApiResponse
    {
        $method = strtoupper($method);
        $query = $method === 'GET' ? Query::encode($params) : '';
        $url = $this->baseUrl . $path . ($query !== '' ? "?{$query}" : '');
        $body = $method !== 'GET' && $params !== []
            ? json_encode(Query::normalize($params), JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION)
            : null;
        // Une clé par appel, gardée d'une reprise à l'autre : une écriture rejouée ne se double pas.
        $idempotencyKey = $method !== 'GET' ? ($opts['idempotency_key'] ?? self::uuid()) : null;
        $maxRetries = $opts['max_retries'] ?? $this->maxRetries;

        for ($attempt = 0; ; $attempt++) {
            $request = $this->requestFactory->createRequest($method, $url)
                ->withHeader('Authorization', "Bearer {$this->apiKey}")
                ->withHeader('Accept', 'application/json')
                ->withHeader('Ophelix-Version', $opts['api_version'] ?? $this->apiVersion)
                ->withHeader('User-Agent', $this->userAgent);
            // Sans langue choisie, l'en-tête ne part pas : l'API répond en français.
            $language = $opts['language'] ?? $this->language;
            if ($language !== null) {
                $request = $request->withHeader('Accept-Language', $language);
            }
            if ($body !== null) {
                $request = $request->withHeader('Content-Type', 'application/json')->withBody($this->streamFactory->createStream($body));
            }
            if ($idempotencyKey !== null) {
                $request = $request->withHeader('Idempotency-Key', $idempotencyKey);
            }
            // La preuve du poste d'où part la demande, pour lire, signer ou confier une carte relayée.
            if (isset($opts['workstation_proof'])) {
                $request = $request->withHeader('Ophelix-Workstation-Proof', $opts['workstation_proof']);
            }

            try {
                $response = $this->read($this->httpClient->sendRequest($request));
            } catch (NetworkExceptionInterface $exception) {
                if ($attempt < $maxRetries) {
                    ($this->sleep)(self::retryDelay($attempt, null));

                    continue;
                }

                throw new ApiConnectionException("L'API est injoignable : {$exception->getMessage()}", 0, $exception);
            } catch (ClientExceptionInterface $exception) {
                throw new ApiConnectionException("La requête n'a pas pu partir : {$exception->getMessage()}", 0, $exception);
            }

            if ($response->statusCode >= 200 && $response->statusCode < 300) {
                if ($response->json === null) {
                    throw new UnexpectedValueException("L'API a répondu {$response->statusCode} avec un corps illisible.");
                }

                return $response;
            }

            $error = ApiErrorException::factory($response);
            if ($attempt < $maxRetries && self::shouldRetry($response->statusCode, $error->getErrorCode())) {
                ($this->sleep)(self::retryDelay($attempt, $response->header('Retry-After')));

                continue;
            }

            throw $error;
        }
    }

    /** Ce qui vaut une nouvelle tentative : trop de requêtes, une panne passagère, une clé encore en cours. */
    public static function shouldRetry(int $statusCode, ?string $code): bool
    {
        if ($statusCode === 429 || $statusCode >= 500) {
            return true;
        }

        return $statusCode === 409 && $code === 'idempotency_key_in_progress';
    }

    /** `Retry-After` quand l'API le donne, sinon un délai qui double, de 0,5 à 8 secondes, avec un peu de hasard. */
    public static function retryDelay(int $attempt, ?string $retryAfter): float
    {
        if ($retryAfter !== null && is_numeric($retryAfter) && (float) $retryAfter >= 0) {
            return min((float) $retryAfter, self::MAX_RETRY_AFTER);
        }
        $base = min(0.5 * 2 ** $attempt, 8.0);

        return $base / 2 + (mt_rand() / mt_getrandmax()) * ($base / 2);
    }

    private function read(ResponseInterface $response): ApiResponse
    {
        $body = (string) $response->getBody();
        $json = null;
        if ($body !== '') {
            $decoded = json_decode($body, true);
            $json = is_array($decoded) ? $decoded : null;
        }

        /** @var array<string, list<string>> $headers */
        $headers = $response->getHeaders();

        return new ApiResponse(
            statusCode: $response->getStatusCode(),
            headers: $headers,
            body: $body,
            json: $json,
            requestId: $response->getHeaderLine('Request-Id') !== '' ? $response->getHeaderLine('Request-Id') : null,
        );
    }

    private static function uuid(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0F) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3F) | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }
}
