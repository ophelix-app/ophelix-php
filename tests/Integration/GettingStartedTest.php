<?php

namespace Ophelix\Tests\Integration;

use Ophelix\Exception\InvalidRequestException;
use Ophelix\OphelixClient;
use Ophelix\Resources\Patient;
use Ophelix\Resources\Practitioner;
use PHPUnit\Framework\TestCase;

/**
 * Le parcours du guide de démarrage, contre une vraie API en mode test : une carte CPS, une carte
 * Vitale, une facture, sa validation, sa signature et ses retours simulés jusqu'au paiement.
 *
 *     OPHELIX_TEST_KEY=sk_test_… OPHELIX_API_URL=http://localhost:8000 composer test:integration
 */
final class GettingStartedTest extends TestCase
{
    private OphelixClient $ophelix;

    protected function setUp(): void
    {
        $key = getenv('OPHELIX_TEST_KEY') ?: '';
        if ($key === '') {
            $this->markTestSkipped('OPHELIX_TEST_KEY absente : pas d’API à appeler.');
        }
        if (preg_match('/^[sr]k_test_/', $key) !== 1) {
            $this->fail('OPHELIX_TEST_KEY doit être une clé de test.');
        }

        $this->ophelix = new OphelixClient($key, ['base_url' => getenv('OPHELIX_API_URL') ?: 'http://localhost:8000']);
    }

    public function test_une_facture_de_test_va_du_brouillon_au_paiement(): void
    {
        $this->assertFalse($this->ophelix->livemode);
        $this->assertSame('ping', $this->ophelix->ping()->object);

        $practitioner = $this->ophelix->practitioners->create(['card' => 'cps_doctor']);
        $this->assertStringStartsWith('prac_', $practitioner->id);
        $this->assertSame('ready', $practitioner->status);

        $coverage = $this->ophelix->coverages->create(['source' => 'vitale_card', 'card' => 'vitale_ok']);
        $this->assertIsString($coverage->patient);
        $this->assertStringStartsWith('pat_', $coverage->patient);

        $claim = $this->ophelix->claims->create([
            'practitioner' => $practitioner->id,
            'patient' => $coverage->patient,
            'third_party_amo' => true,
            'context' => ['care_pathway' => 'treating_doctor', 'common_law_accident' => false],
            'lines' => [['nomenclature' => 'ngap', 'code' => 'ZC', 'service_date' => '2026-11-06', 'unit_price_cents' => 2650]],
        ]);
        $this->assertSame('draft', $claim->status);
        $this->assertSame(2650, $claim->amount_cents);
        $response = $claim->getLastResponse();
        $this->assertNotNull($response);
        $this->assertSame(201, $response->statusCode);
        $this->assertStringStartsWith('req_', (string) $response->requestId);

        $validation = $this->ophelix->claims->validate($claim->id);
        $this->assertTrue($validation->valid);
        $this->assertSame([], $validation->violations);

        $this->assertSame('ready', $this->ophelix->claims->finalize($claim->id)->status);
        $this->assertSame('secured', $this->ophelix->claims->secure($claim->id)->status);

        // Le simulateur fait partir la facture dans son lot, puis l'acquitte : l'envoi est l'affaire du moteur.
        $this->ophelix->testHelpers->claims->simulateReturn($claim->id, ['scenario' => 'arl_positive']);
        $batch = $this->ophelix->claims->retrieve($claim->id)->batch;
        $this->assertIsString($batch);
        $this->assertStringStartsWith('bat_', $batch);
        $paid = $this->ophelix->testHelpers->claims->simulateReturn($claim->id, ['scenario' => 'payment']);
        $this->assertSame('paid', $paid->status);
        // Sans part obligatoire calculée, la caisse simulée règle le total facturé.
        $this->assertSame($paid->amo_amount_cents ?? $paid->amount_cents, $paid->paid_amount_cents);

        $retrieved = $this->ophelix->claims->retrieve($claim->id, ['expand' => ['patient', 'practitioner']]);
        $this->assertInstanceOf(Patient::class, $retrieved->patient);
        $this->assertSame($coverage->patient, $retrieved->patient->id);
        $this->assertInstanceOf(Practitioner::class, $retrieved->practitioner);

        // La chronologie, lue page après page : deux événements par page.
        $types = [];
        foreach ($this->ophelix->events->all(['object' => $claim->id, 'limit' => 2]) as $event) {
            $types[] = $event->type;
        }
        foreach (['claim.created', 'claim.ready', 'claim.secured', 'claim.acknowledged', 'claim.paid'] as $type) {
            $this->assertContains($type, $types);
        }
    }

    public function test_une_ecriture_rejouee_avec_la_meme_cle_rend_la_meme_reponse(): void
    {
        $body = ['url' => 'https://exemple.fr/hook', 'enabled_events' => ['claim.*']];
        $key = bin2hex(random_bytes(16));

        $first = $this->ophelix->webhookEndpoints->create($body, ['idempotency_key' => $key]);
        $replayed = $this->ophelix->webhookEndpoints->create($body, ['idempotency_key' => $key]);

        $this->assertSame($first->id, $replayed->id);
        $this->assertTrue($replayed->getLastResponse()?->isIdempotentReplay());
        $this->assertTrue($this->ophelix->webhookEndpoints->delete($first->id)->deleted);
    }

    public function test_une_erreur_est_typee_avec_son_code_et_sa_requete(): void
    {
        try {
            $this->ophelix->claims->retrieve('clm_inconnu');
            $this->fail('Une exception était attendue.');
        } catch (InvalidRequestException $exception) {
            $this->assertSame('resource_missing', $exception->getErrorCode());
            $this->assertSame(404, $exception->getHttpStatus());
            $this->assertStringStartsWith('req_', (string) $exception->getRequestId());
            $this->assertStringEndsWith('/erreurs#resource_missing', (string) $exception->getDocUrl());
        }
    }
}
