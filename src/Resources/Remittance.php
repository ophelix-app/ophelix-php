<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `remittance` de l'API.
 *
 * @property-read string $id
 * @property-read 'remittance' $object
 * @property-read string $norm La référence NOEMIE du fichier : `580`.
 * @property-read string|null $emitter L'organisme qui a émis le fichier, tel que l'entité 000 le nomme.
 * @property-read 'file'|'simulator'|'mailbox' $source
 * @property-read string|null $file_name
 * @property-read int $return_count Les retours du fichier : un par facture, paiement ponctuel ou retenue.
 * @property-read int $matched_count Les retours rapprochés d'une facture.
 * @property-read int $unmatched_count Les retours de facture qu'aucune facture n'a reconnus : ils attendent un rapprochement à la main.
 * @property-read int $total_cents La somme signée des virements du fichier, en centimes.
 * @property-read list<array<string, string|int|null>> $discrepancies Les écarts relevés : `unmatched` (retour sans facture), `underpaid` (payé moins que demandé), `total_mismatch` (cumul d'un virement faux), `unknown_return` (type de retour inconnu).
 * @property-read int|null $received_at
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class Remittance extends OphelixObject
{
    public const OBJECT_NAME = 'remittance';
}
