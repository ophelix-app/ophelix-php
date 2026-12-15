<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `prior_agreement` de l'API.
 *
 * @property-read string $id
 * @property-read 'prior_agreement' $object
 * @property-read 'draft'|'sent'|'approved'|'refused'|'canceled' $status
 * @property-read string $practitioner
 * @property-read string $patient
 * @property-read string|null $quote Le devis dont la demande porte les soins, `qt_…`.
 * @property-read list<array{nomenclature: string, code: string, quantity: int, coefficient: string}> $lines Les actes demandés.
 * @property-read bool $urgent Les soins n'attendent pas la réponse : la facture porte le code d'urgence dès l'envoi.
 * @property-read 'paper'|'online'|null $channel
 * @property-read string|null $sent_on Le jour où la demande est partie.
 * @property-read 'favorable'|'no_answer'|null $response
 * @property-read string|null $responded_on Le jour où la réponse est arrivée.
 * @property-read string|null $identifier L'identification que porte la réponse.
 * @property-read array{response: 'favorable'|'no_answer'|'emergency', sent_on: string, identifier?: string}|null $claim_line_agreement Ce qu'une ligne de facture porte de cette entente, à recopier dans `lines[].prior_agreement`. Null tant qu'elle ne permet pas de facturer.
 * @property-read int|null $sent_at
 * @property-read int|null $approved_at
 * @property-read int|null $refused_at
 * @property-read int|null $canceled_at
 * @property-read bool $livemode
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles.
 * @property-read int|null $created
 */
class PriorAgreement extends OphelixObject
{
    public const OBJECT_NAME = 'prior_agreement';
}
