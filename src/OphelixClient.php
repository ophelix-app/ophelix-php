<?php

namespace Ophelix;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Psr7\HttpFactory;
use Ophelix\Exception\InvalidArgumentException;
use Ophelix\Generated\ClientServices;
use Ophelix\Internal\Requestor;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

/**
 * Le client de l'API Ophelix. Une clé `sk_test_` ou `rk_test_` travaille en mode test, sur le
 * simulateur ; une clé `sk_live_` ou `rk_live_`, en production.
 *
 *     $ophelix = new OphelixClient(getenv('OPHELIX_API_KEY'));
 *     $claim = $ophelix->claims->retrieve('clm_…');
 *
 * Chaque ressource de l'API a son service : `$ophelix->claims`, `$ophelix->practitioners`…
 *
 * @phpstan-type ClientOptions array{
 *     api_version?: string,
 *     language?: string,
 *     base_url?: string,
 *     max_retries?: int,
 *     timeout?: float,
 *     http_client?: ClientInterface,
 *     request_factory?: RequestFactoryInterface,
 *     stream_factory?: StreamFactoryInterface,
 *     sleep?: callable(float): void,
 * }
 */
class OphelixClient extends ClientServices
{
    public const VERSION = '0.2.0';

    public const DEFAULT_BASE_URL = 'https://api.ophelix.fr';

    /** Vrai pour une clé de production. */
    public readonly bool $livemode;

    /** La version de l'API envoyée dans `Ophelix-Version`. */
    public readonly string $apiVersion;

    /**
     * @param ClientOptions $options
     *                               - `api_version` : par défaut, celle que cette version de la bibliothèque épingle ;
     *                               - `language` : la langue des messages d'erreur, `fr` ou `en`, envoyée dans `Accept-Language` ; sans elle, l'API répond en français ;
     *                               - `base_url` : l'adresse de l'API, sans `/v1` ;
     *                               - `max_retries` : les reprises après un 429, un 5xx ou une coupure, 2 par défaut ;
     *                               - `timeout` : le délai d'une tentative, en secondes, 60 par défaut, pour le client Guzzle par défaut ;
     *                               - `http_client`, `request_factory`, `stream_factory` : un autre client PSR-18 et ses fabriques PSR-17.
     */
    public function __construct(string $apiKey, array $options = [])
    {
        if (preg_match('/^(sk|rk)_(test|live)_\S+$/', $apiKey) !== 1) {
            throw new InvalidArgumentException('Une clé Ophelix commence par sk_test_, sk_live_, rk_test_ ou rk_live_.');
        }

        $factory = new HttpFactory();
        $sleep = $options['sleep'] ?? static function (float $seconds): void {
            usleep((int) round($seconds * 1_000_000));
        };

        $this->apiVersion = $options['api_version'] ?? self::API_VERSION;
        $this->livemode = explode('_', $apiKey)[1] === 'live';

        $requestor = new Requestor(
            apiKey: $apiKey,
            apiVersion: $this->apiVersion,
            language: $options['language'] ?? null,
            baseUrl: rtrim($options['base_url'] ?? self::DEFAULT_BASE_URL, '/'),
            maxRetries: $options['max_retries'] ?? 2,
            httpClient: $options['http_client'] ?? new GuzzleClient([
                'timeout' => $options['timeout'] ?? 60.0,
                'connect_timeout' => 10.0,
                'http_errors' => false,
            ]),
            requestFactory: $options['request_factory'] ?? $factory,
            streamFactory: $options['stream_factory'] ?? $factory,
            userAgent: sprintf('ophelix-php/%s PHP/%s', self::VERSION, PHP_VERSION),
            sleep: \Closure::fromCallable($sleep),
        );

        parent::__construct($requestor);
    }
}
