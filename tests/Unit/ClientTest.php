<?php

namespace Ophelix\Tests\Unit;

use Ophelix\Enums\ClaimStatus;
use Ophelix\Exception\InvalidArgumentException;
use Ophelix\OphelixClient;
use Ophelix\Resources\Claim;
use Ophelix\Resources\ClaimLine;
use Ophelix\Resources\Event;
use Ophelix\Resources\Patient;
use Ophelix\Tests\Support\FakeHttpClient;
use PHPUnit\Framework\Attributes\DataProvider;

final class ClientTest extends TestCase
{
    public function test_une_cle_mal_formee_est_refusee(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new OphelixClient('pk_test_unit');
    }

    /** @return iterable<array{string, bool}> */
    public static function keys(): iterable
    {
        yield ['sk_test_unit', false];
        yield ['rk_test_unit', false];
        yield ['sk_live_unit', true];
        yield ['rk_live_unit', true];
    }

    #[DataProvider('keys')]
    public function test_la_cle_decide_du_mode(string $key, bool $livemode): void
    {
        $this->assertSame($livemode, (new OphelixClient($key))->livemode);
    }

    public function test_une_lecture_porte_la_cle_et_la_version_sans_idempotence(): void
    {
        $http = new FakeHttpClient(FakeHttpClient::json(200, FakeHttpClient::claim('clm_1')));

        $claim = $this->client($http)->claims->retrieve('clm_1', ['expand' => ['patient', 'practitioner']]);

        $request = $http->requests[0];
        $this->assertInstanceOf(Claim::class, $claim);
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame('https://api.example.test/v1/claims/clm_1?expand[]=patient&expand[]=practitioner', rawurldecode((string) $request->getUri()));
        $this->assertSame('Bearer sk_test_unit', $request->getHeaderLine('Authorization'));
        $this->assertSame(OphelixClient::API_VERSION, $request->getHeaderLine('Ophelix-Version'));
        $this->assertMatchesRegularExpression('#^ophelix-php/\S+ PHP/8\.#', $request->getHeaderLine('User-Agent'));
        $this->assertFalse($request->hasHeader('Idempotency-Key'));
        $this->assertFalse($request->hasHeader('Content-Type'));
    }

    public function test_une_ecriture_part_en_json_avec_sa_propre_cle_d_idempotence(): void
    {
        $http = new FakeHttpClient(
            FakeHttpClient::json(201, FakeHttpClient::claim('clm_1')),
            FakeHttpClient::json(201, FakeHttpClient::claim('clm_2')),
        );
        $ophelix = $this->client($http);

        $ophelix->claims->create(['practitioner' => 'prac_1', 'patient' => 'pat_1', 'third_party_amo' => true, 'lines' => [['nomenclature' => 'ngap', 'code' => 'ZC', 'service_date' => '2026-11-06']]]);
        $ophelix->claims->create(['practitioner' => 'prac_1', 'patient' => 'pat_1']);

        $this->assertSame('POST', $http->requests[0]->getMethod());
        $this->assertSame('application/json', $http->requests[0]->getHeaderLine('Content-Type'));
        $this->assertSame(['practitioner' => 'prac_1', 'patient' => 'pat_1', 'third_party_amo' => true, 'lines' => [['nomenclature' => 'ngap', 'code' => 'ZC', 'service_date' => '2026-11-06']]], $http->body(0));
        $this->assertMatchesRegularExpression('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/', $http->requests[0]->getHeaderLine('Idempotency-Key'));
        $this->assertNotSame($http->requests[0]->getHeaderLine('Idempotency-Key'), $http->requests[1]->getHeaderLine('Idempotency-Key'));
    }

    public function test_cle_d_idempotence_et_version_se_choisissent_par_appel(): void
    {
        $http = new FakeHttpClient(FakeHttpClient::json(200, FakeHttpClient::claim('clm_1', 'ready')));

        $this->client($http, ['api_version' => '2026-11-01'])->claims->finalize('clm_1', [], ['idempotency_key' => 'ma-cle', 'api_version' => '2027-01-01']);

        $request = $http->requests[0];
        $this->assertSame('https://api.example.test/v1/claims/clm_1/finalize', (string) $request->getUri());
        $this->assertSame('', (string) $request->getBody());
        $this->assertSame('ma-cle', $request->getHeaderLine('Idempotency-Key'));
        $this->assertSame('2027-01-01', $request->getHeaderLine('Ophelix-Version'));
    }

    public function test_la_preuve_de_poste_part_dans_son_en_tete_quand_l_appel_la_donne(): void
    {
        $http = new FakeHttpClient(
            FakeHttpClient::json(200, FakeHttpClient::claim('clm_1', 'ready')),
            FakeHttpClient::json(200, FakeHttpClient::claim('clm_1', 'ready')),
        );
        $client = $this->client($http);

        $client->claims->finalize('clm_1', [], ['workstation_proof' => 'wac_preuve']);
        $client->claims->finalize('clm_1');

        $this->assertSame('wac_preuve', $http->requests[0]->getHeaderLine('Ophelix-Workstation-Proof'));
        $this->assertFalse($http->requests[1]->hasHeader('Ophelix-Workstation-Proof'));
    }

    public function test_la_langue_du_client_ou_de_l_appel_part_dans_accept_language(): void
    {
        $http = new FakeHttpClient(
            FakeHttpClient::json(200, FakeHttpClient::claim('clm_1')),
            FakeHttpClient::json(200, FakeHttpClient::claim('clm_1')),
            FakeHttpClient::json(200, FakeHttpClient::claim('clm_1')),
        );

        $this->client($http)->claims->retrieve('clm_1');
        $english = $this->client($http, ['language' => 'en']);
        $english->claims->retrieve('clm_1');
        $english->claims->retrieve('clm_1', [], ['language' => 'fr']);

        $this->assertFalse($http->requests[0]->hasHeader('Accept-Language'));
        $this->assertSame('en', $http->requests[1]->getHeaderLine('Accept-Language'));
        $this->assertSame('fr', $http->requests[2]->getHeaderLine('Accept-Language'));
        $this->assertSame(['fr', 'en'], OphelixClient::LANGUAGES);
    }

    public function test_les_routes_imbriquees_suivent_leur_chemin(): void
    {
        $http = new FakeHttpClient(
            FakeHttpClient::json(200, FakeHttpClient::claim('clm_1')),
            FakeHttpClient::json(200, FakeHttpClient::claim('clm_1', 'paid')),
        );
        $ophelix = $this->client($http);

        $ophelix->claims->lines->update('clm_1', 'cli_1', ['quantity' => 2]);
        $ophelix->testHelpers->claims->simulateReturn('clm_1', ['scenario' => 'payment']);

        $this->assertSame('PATCH', $http->requests[0]->getMethod());
        $this->assertSame('/v1/claims/clm_1/lines/cli_1', $http->requests[0]->getUri()->getPath());
        $this->assertSame('/v1/test-helpers/claims/clm_1/returns', $http->requests[1]->getUri()->getPath());
    }

    public function test_un_identifiant_est_encode_et_jamais_vide(): void
    {
        $http = new FakeHttpClient(FakeHttpClient::json(200, FakeHttpClient::claim('a/b')));
        $ophelix = $this->client($http);

        $ophelix->claims->retrieve('a/b');
        $this->assertSame('/v1/claims/a%2Fb', $http->requests[0]->getUri()->getPath());

        $this->expectException(InvalidArgumentException::class);
        $ophelix->claims->retrieve(' ');
    }

    public function test_une_enumeration_et_un_objet_partent_par_leur_valeur(): void
    {
        $http = new FakeHttpClient(
            FakeHttpClient::json(200, ['object' => 'list', 'url' => '/v1/claims', 'has_more' => false, 'data' => []]),
            FakeHttpClient::json(201, FakeHttpClient::claim('clm_1')),
        );
        $ophelix = $this->client($http);
        $patient = Patient::constructFrom(['id' => 'pat_1', 'object' => 'patient']);

        $ophelix->claims->all(['status' => ClaimStatus::Paid, 'created[gte]' => 1793890000]);
        $ophelix->claims->create(['practitioner' => 'prac_1', 'patient' => $patient, 'kind' => \Ophelix\Enums\ClaimKind::Fse]);

        $this->assertSame('status=paid&created[gte]=1793890000', rawurldecode($http->requests[0]->getUri()->getQuery()));
        $this->assertSame('fse', $http->body(1)['kind']);
        $this->assertSame('pat_1', $http->body(1)['patient']);
    }

    public function test_la_reponse_devient_des_objets_types(): void
    {
        $http = new FakeHttpClient(FakeHttpClient::json(200, [
            'id' => 'clm_1',
            'object' => 'claim',
            'status' => 'draft',
            'patient' => ['id' => 'pat_1', 'object' => 'patient', 'quality' => 'insured'],
            'context' => ['care_pathway' => 'treating_doctor'],
            'lines' => [['id' => 'cli_1', 'object' => 'claim_line', 'code' => 'ZC']],
            'a_field_added_later' => 'nouveau',
        ], ['Request-Id' => 'req_42', 'Idempotent-Replayed' => 'true']));

        $claim = $this->client($http)->claims->retrieve('clm_1', ['expand' => ['patient']]);

        $this->assertInstanceOf(Patient::class, $claim->patient);
        $this->assertSame('insured', $claim->patient->quality);
        $this->assertInstanceOf(ClaimLine::class, $claim->lines[0]);
        $this->assertSame(['care_pathway' => 'treating_doctor'], $claim->context);
        $this->assertSame('draft', $claim['status']);
        $this->assertSame('nouveau', $claim['a_field_added_later']);
        $this->assertNull($claim['never_there']);
        $response = $claim->getLastResponse();
        $this->assertNotNull($response);
        $this->assertSame('req_42', $response->requestId);
        $this->assertTrue($response->isIdempotentReplay());
        $this->assertSame('pat_1', $claim->toArray()['patient']['id']);
        $this->assertSame('{"id":"clm_1","object":"claim"', substr(json_encode($claim, JSON_THROW_ON_ERROR), 0, 30));
    }

    public function test_un_objet_ne_se_modifie_pas(): void
    {
        $claim = Claim::constructFrom(FakeHttpClient::claim('clm_1'));

        $this->expectException(\LogicException::class);
        $claim['status'] = 'paid';
    }

    public function test_l_objet_d_un_evenement_prend_sa_classe(): void
    {
        $event = Event::constructFrom(['id' => 'evt_1', 'object' => 'event', 'type' => 'claim.paid', 'data' => ['object' => FakeHttpClient::claim('clm_1', 'paid'), 'previous_attributes' => ['status' => 'acknowledged']]]);

        $this->assertInstanceOf(Claim::class, $event->data['object']);
        $this->assertSame(['status' => 'acknowledged'], $event->data['previous_attributes']);
    }

    public function test_les_routes_sans_ressource_sont_sur_le_client(): void
    {
        $http = new FakeHttpClient(FakeHttpClient::json(200, ['object' => 'ping', 'name' => 'ophelix', 'api_version' => 'v1', 'time' => '2026-11-07T00:00:00Z']));

        $ping = $this->client($http)->ping();

        $this->assertInstanceOf(\Ophelix\Resources\Ping::class, $ping);
        $this->assertSame('/v1/ping', $http->requests[0]->getUri()->getPath());
    }

}
