<?php

namespace Ophelix\Tests\Unit;

use Ophelix\Exception\SignatureVerificationException;
use Ophelix\Resources\Event;
use Ophelix\Webhook;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class WebhookTest extends TestCase
{
    // Un vecteur calculé par l'algorithme du serveur : HMAC-SHA256 de `t.corps`, en hexadécimal.
    private const PAYLOAD = '{"id":"evt_unit","object":"event","type":"claim.paid"}';

    private const SECRET = 'whsec_unit-secret';

    private const TIMESTAMP = 1793890000;

    private const HEADER = 't=1793890000,v1=551e2f9591a9a85d12a909939a36337682d4f204795aed8637a4b21cd7c5c606';

    public function test_la_signature_se_verifie_comme_le_serveur_la_calcule(): void
    {
        $this->assertSame(explode('v1=', self::HEADER)[1], Webhook::computeSignature(self::PAYLOAD, self::SECRET, self::TIMESTAMP));

        $event = Webhook::constructEvent(self::PAYLOAD, self::HEADER, self::SECRET, now: self::TIMESTAMP + 10);

        $this->assertInstanceOf(Event::class, $event);
        $this->assertSame('claim.paid', $event->type);
    }

    /** @return iterable<string, array{string, ?string, string}> */
    public static function refusals(): iterable
    {
        yield 'un corps modifié' => [self::PAYLOAD . ' ', self::HEADER, self::SECRET];
        yield 'un autre secret' => [self::PAYLOAD, self::HEADER, 'whsec_other-secret'];
        yield 'un en-tête absent' => [self::PAYLOAD, null, self::SECRET];
        yield 'un en-tête mal formé' => [self::PAYLOAD, 'v1=abc', self::SECRET];
    }

    #[DataProvider('refusals')]
    public function test_une_livraison_douteuse_est_refusee(string $payload, ?string $header, string $secret): void
    {
        $this->expectException(SignatureVerificationException::class);

        Webhook::constructEvent($payload, $header, $secret, now: self::TIMESTAMP);
    }

    public function test_une_livraison_trop_ancienne_est_refusee_sauf_tolerance_coupee(): void
    {
        Webhook::verifySignature(self::PAYLOAD, self::HEADER, self::SECRET, tolerance: 0, now: self::TIMESTAMP + 301);

        $this->expectException(SignatureVerificationException::class);
        $this->expectExceptionMessageMatches('/tolérance/');
        Webhook::verifySignature(self::PAYLOAD, self::HEADER, self::SECRET, now: self::TIMESTAMP + 301);
    }

    public function test_une_signature_parmi_plusieurs_suffit(): void
    {
        $header = 't=' . self::TIMESTAMP . ',v1=' . str_repeat('0', 64) . ',v1=' . explode('v1=', self::HEADER)[1];

        Webhook::verifySignature(self::PAYLOAD, $header, self::SECRET, now: self::TIMESTAMP);
        $this->addToAssertionCount(1);
    }

    public function test_un_en_tete_de_test_se_verifie(): void
    {
        $header = Webhook::generateTestHeader(self::PAYLOAD, self::SECRET);

        $this->assertSame('evt_unit', Webhook::constructEvent(self::PAYLOAD, $header, self::SECRET)->id);
    }
}
