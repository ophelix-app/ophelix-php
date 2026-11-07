<?php

namespace Ophelix;

use Ophelix\Exception\SignatureVerificationException;
use Ophelix\Exception\UnexpectedValueException;
use Ophelix\Resources\Event;

/**
 * La vérification d'une livraison de webhook. `Ophelix-Signature: t=…,v1=…`, où `v1` est le
 * HMAC-SHA256, en hexadécimal, de `t`, d'un point et du corps brut, avec le secret `whsec_…` du
 * point de terminaison.
 *
 *     $event = Webhook::constructEvent(file_get_contents('php://input'), $_SERVER['HTTP_OPHELIX_SIGNATURE'] ?? '', $secret);
 */
final class Webhook
{
    public const SIGNATURE_HEADER = 'Ophelix-Signature';

    /** L'écart toléré entre l'horodatage signé et l'horloge du serveur, en secondes. */
    public const DEFAULT_TOLERANCE = 300;

    /**
     * Vérifie la signature, puis rend l'événement décodé.
     *
     * @param int $tolerance En secondes. `0` désactive le contrôle de fraîcheur : à réserver aux tests.
     *
     * @throws SignatureVerificationException
     */
    public static function constructEvent(string $payload, ?string $header, string $secret, int $tolerance = self::DEFAULT_TOLERANCE, ?int $now = null): Event
    {
        self::verifySignature($payload, $header, $secret, $tolerance, $now);

        $data = json_decode($payload, true);
        if (! is_array($data)) {
            throw new UnexpectedValueException("Le corps signé n'est pas un événement JSON.");
        }

        return Event::constructFrom($data);
    }

    /**
     * Vérifie qu'une livraison vient d'Ophelix, et qu'elle est fraîche.
     *
     * @throws SignatureVerificationException
     */
    public static function verifySignature(string $payload, ?string $header, string $secret, int $tolerance = self::DEFAULT_TOLERANCE, ?int $now = null): void
    {
        if ($header === null || $header === '') {
            throw new SignatureVerificationException('L’en-tête ' . self::SIGNATURE_HEADER . ' manque.');
        }

        $timestamp = null;
        $signatures = [];
        foreach (explode(',', $header) as $part) {
            [$key, $value] = array_pad(explode('=', trim($part), 2), 2, '');
            if ($key === 't' && ctype_digit($value)) {
                $timestamp = (int) $value;
            }
            if ($key === 'v1' && preg_match('/^[0-9a-f]{64}$/', $value) === 1) {
                $signatures[] = $value;
            }
        }
        if ($timestamp === null || $signatures === []) {
            throw new SignatureVerificationException('L’en-tête ' . self::SIGNATURE_HEADER . ' est mal formé.');
        }

        if ($tolerance > 0 && abs(($now ?? time()) - $timestamp) > $tolerance) {
            throw new SignatureVerificationException("L'horodatage de la signature sort de la tolérance : la livraison peut être rejouée.");
        }

        $expected = self::computeSignature($payload, $secret, $timestamp);
        foreach ($signatures as $signature) {
            if (hash_equals($expected, $signature)) {
                return;
            }
        }

        throw new SignatureVerificationException('La signature ne correspond pas au corps : vérifiez le secret et le corps brut.');
    }

    public static function computeSignature(string $payload, string $secret, int $timestamp): string
    {
        return hash_hmac('sha256', "{$timestamp}.{$payload}", $secret);
    }

    /** Un en-tête signé, pour tester son propre point de terminaison. */
    public static function generateTestHeader(string $payload, string $secret, ?int $timestamp = null): string
    {
        $timestamp ??= time();

        return "t={$timestamp},v1=" . self::computeSignature($payload, $secret, $timestamp);
    }
}
