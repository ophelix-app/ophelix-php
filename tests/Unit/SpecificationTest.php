<?php

namespace Ophelix\Tests\Unit;

use Ophelix\OphelixClient;
use PHPUnit\Framework\TestCase;

/**
 * Dans le dépôt d'Ophelix, le code généré doit suivre la spécification. Hors du dépôt, dans le
 * miroir public de la bibliothèque, ni elle ni son générateur ne sont là : rien à comparer.
 */
final class SpecificationTest extends TestCase
{
    public function test_le_code_genere_suit_la_specification(): void
    {
        $repo = dirname(__DIR__, 4);
        if (! is_file("{$repo}/sdks/scripts/generate.ts")) {
            $this->markTestSkipped('Hors du dépôt d’Ophelix : pas de spécification à comparer.');
        }
        // Le conteneur `tools` du poste n'a pas bun : `task check:sdks` joue la même comparaison
        // juste avant, sur le poste. La CI a bun et la joue ici aussi.
        if (trim((string) shell_exec('command -v bun')) === '') {
            $this->markTestSkipped('bun absent : la comparaison se joue par `bun sdks/scripts/generate.ts --check`.');
        }

        $process = proc_open(['bun', 'sdks/scripts/generate.ts', '--check'], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes, $repo);
        $this->assertIsResource($process);
        $output = stream_get_contents($pipes[1]) . stream_get_contents($pipes[2]);
        $status = proc_close($process);

        $this->assertSame(0, $status, (string) $output);
    }

    public function test_chaque_service_genere_est_sur_le_client(): void
    {
        $client = new OphelixClient('sk_test_unit');

        foreach (glob(dirname(__DIR__, 2) . '/src/Service/*Service.php') ?: [] as $file) {
            $property = lcfirst(basename($file, 'Service.php'));
            $this->assertTrue(isset($client->{$property}), "{$property} manque au client.");
        }
    }
}
