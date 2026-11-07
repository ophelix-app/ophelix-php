<?php

namespace Ophelix\Exception;

use Ophelix\ApiResponse;

/**
 * Une réponse d'erreur de l'API. La sous-classe dit son type ; `getErrorCode()` dit précisément ce
 * qui s'est passé, et `getDocUrl()` mène à sa page.
 */
abstract class ApiErrorException extends \RuntimeException implements ExceptionInterface
{
    /** @var array<string, class-string<self>> */
    private const TYPES = [
        'invalid_request_error' => InvalidRequestException::class,
        'authentication_error' => AuthenticationException::class,
        'permission_error' => PermissionException::class,
        'rate_limit_error' => RateLimitException::class,
        'idempotency_error' => IdempotencyException::class,
        'api_error' => ApiException::class,
    ];

    /**
     * @param list<array{param: string, message: string}> $errors
     */
    final public function __construct(
        string $message,
        private readonly ApiResponse $response,
        private readonly string $errorType = 'api_error',
        private readonly ?string $errorCode = null,
        private readonly ?string $param = null,
        private readonly ?string $docUrl = null,
        private readonly ?string $requestId = null,
        private readonly array $errors = [],
    ) {
        parent::__construct($message, $response->statusCode);
    }

    /** L'exception qui correspond à une réponse non 2xx. */
    public static function factory(ApiResponse $response): self
    {
        $error = is_array($response->json['error'] ?? null) ? $response->json['error'] : [];
        $string = static fn(string $key): ?string => is_string($error[$key] ?? null) ? $error[$key] : null;

        $type = $string('type');
        $class = self::TYPES[$type ?? ''] ?? ($response->statusCode === 429 ? RateLimitException::class : ApiException::class);

        $errors = [];
        foreach (is_array($error['errors'] ?? null) ? $error['errors'] : [] as $field) {
            if (is_array($field) && is_string($field['param'] ?? null) && is_string($field['message'] ?? null)) {
                $errors[] = ['param' => $field['param'], 'message' => $field['message']];
            }
        }

        return new $class(
            message: $string('message') ?? "L'API a répondu {$response->statusCode} sans corps d'erreur lisible.",
            response: $response,
            errorType: $type ?? 'api_error',
            errorCode: $string('code'),
            param: $string('param'),
            docUrl: $string('doc_url'),
            requestId: $string('request_id') ?? $response->requestId,
            errors: $errors,
        );
    }

    /** Le code HTTP de la réponse. */
    public function getHttpStatus(): int
    {
        return $this->response->statusCode;
    }

    /** `invalid_request_error`, `authentication_error`… */
    public function getErrorType(): string
    {
        return $this->errorType;
    }

    /** Le code de l'erreur, documenté sur https://docs.ophelix.fr/erreurs. */
    public function getErrorCode(): ?string
    {
        return $this->errorCode;
    }

    /** Le paramètre fautif, s'il y en a un. */
    public function getParam(): ?string
    {
        return $this->param;
    }

    public function getDocUrl(): ?string
    {
        return $this->docUrl;
    }

    /** L'identifiant de la requête, à citer au support. */
    public function getRequestId(): ?string
    {
        return $this->requestId;
    }

    /**
     * Tous les champs fautifs, sur une erreur de validation.
     *
     * @return list<array{param: string, message: string}>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /** La réponse reçue, en-têtes et corps compris. */
    public function getResponse(): ApiResponse
    {
        return $this->response;
    }
}
