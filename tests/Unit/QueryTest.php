<?php

namespace Ophelix\Tests\Unit;

use Ophelix\Internal\Query;
use PHPUnit\Framework\TestCase;

final class QueryTest extends TestCase
{
    public function test_tableaux_objets_dates_et_booleens_s_ecrivent_comme_l_api_les_lit(): void
    {
        $this->assertSame(
            'expand[]=data.patient&expand[]=data.practitioner&created[gte]=1793491200&created[lte]=1793890000&object=clm_1&third_party_amo=true',
            Query::encode([
                'expand' => ['data.patient', 'data.practitioner'],
                'created' => ['gte' => new \DateTimeImmutable('2026-11-01T00:00:00Z'), 'lte' => 1793890000],
                'object' => 'clm_1',
                'third_party_amo' => true,
                'empty' => null,
            ]),
        );
    }

    public function test_les_valeurs_sont_encodees(): void
    {
        $this->assertSame('type=claim.%2A&route=%2Fv1%2Fclaims%3Fx%3D1%26y', Query::encode(['type' => 'claim.*', 'route' => '/v1/claims?x=1&y']));
    }
}
