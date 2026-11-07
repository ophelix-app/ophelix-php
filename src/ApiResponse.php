<?php

namespace Ophelix;

/**
 * Ce que la réponse HTTP dit en plus de son corps.
 */
final class ApiResponse
{
    /**
     * @param array<string, list<string>> $headers
     * @param array<array-key, mixed>|null $json
     */
    public function __construct(
        public readonly int $statusCode,
        public readonly array $headers,
        public readonly string $body,
        public readonly ?array $json,
        /** L'identifiant de la requête, à retrouver dans Développeurs › Requêtes. */
        public readonly ?string $requestId,
    ) {}

    /** La première valeur d'un en-tête, sans tenir compte de la casse de son nom. */
    public function header(string $name): ?string
    {
        foreach ($this->headers as $key => $values) {
            if (strcasecmp($key, $name) === 0) {
                return $values[0] ?? null;
            }
        }

        return null;
    }

    /** Vrai quand l'API a rejoué la réponse d'une même clé d'idempotence. */
    public function isIdempotentReplay(): bool
    {
        return $this->header('Idempotent-Replayed') === 'true';
    }
}
