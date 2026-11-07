<?php

namespace Ophelix\Tests\Support;

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Un client PSR-18 qui rend des réponses préparées et garde chaque requête reçue.
 */
final class FakeHttpClient implements ClientInterface
{
    /** @var list<RequestInterface> */
    public array $requests = [];

    /** @var list<ResponseInterface|string> */
    private array $replies;

    public function __construct(ResponseInterface|string ...$replies)
    {
        $this->replies = array_values($replies);
    }

    /**
     * @param array<string, mixed>|string|null $body
     * @param array<string, string> $headers
     */
    public static function json(int $status, array|string|null $body, array $headers = []): Response
    {
        $text = match (true) {
            $body === null => '',
            is_string($body) => $body,
            default => json_encode($body, JSON_THROW_ON_ERROR),
        };

        return new Response($status, $headers + ['Request-Id' => 'req_unit', 'Content-Type' => 'application/json'], $text);
    }

    /** @param array<string, mixed> $extra */
    public static function error(int $status, string $type, string $code, array $extra = []): Response
    {
        return self::json($status, ['error' => $extra + [
            'type' => $type,
            'code' => $code,
            'message' => "Erreur {$code}.",
            'param' => null,
            'doc_url' => "https://docs.ophelix.fr/erreurs#{$code}",
            'request_id' => 'req_unit',
        ]]);
    }

    /** @return array<string, mixed> */
    public static function claim(string $id, string $status = 'draft'): array
    {
        return ['id' => $id, 'object' => 'claim', 'status' => $status, 'livemode' => false];
    }

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $this->requests[] = $request;
        $reply = array_shift($this->replies) ?? throw new \LogicException('Aucune réponse préparée pour cet appel.');

        if (is_string($reply)) {
            throw new ConnectException($reply, $request);
        }

        return $reply;
    }

    /** @return array<string, mixed> */
    public function body(int $index): array
    {
        $decoded = json_decode((string) $this->requests[$index]->getBody(), true);

        return is_array($decoded) ? $decoded : [];
    }
}
