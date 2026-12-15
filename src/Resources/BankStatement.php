<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `bank_statement` de l'API.
 *
 * @property-read string $id
 * @property-read 'bank_statement' $object
 * @property-read 'csv'|'camt053' $format
 * @property-read 'file'|'simulator'|'mailbox' $source `file` : déposé. `simulator` : écrit par le simulateur du mode test.
 * @property-read string|null $file_name
 * @property-read string|null $account_last4 Les quatre derniers chiffres du compte, quand le relevé les donne.
 * @property-read array{start: string|null, end: string|null} $period Les jours que le relevé couvre.
 * @property-read int $line_count Les opérations lues, débits compris.
 * @property-read int $credit_count Les crédits lus : seuls ils se gardent.
 * @property-read int $duplicate_count Les crédits déjà lus dans un relevé précédent, ignorés.
 * @property-read int $matched_count Les crédits rapprochés d'un virement.
 * @property-read bool $livemode
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles.
 * @property-read int|null $created
 */
class BankStatement extends OphelixObject
{
    public const OBJECT_NAME = 'bank_statement';
}
