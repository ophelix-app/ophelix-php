<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `practitioner` de l'API.
 *
 * @property-read string $id
 * @property-read 'practitioner' $object
 * @property-read 'rpps'|'adeli'|'cabinet_adeli_employee'|'finess_employee'|'siren_employee'|'siret_employee'|'cabinet_rpps_employee' $identifier_type
 * @property-read string $identifier
 * @property-read string|null $card_type
 * @property-read string $first_name
 * @property-read string $last_name
 * @property-read string $profession
 * @property-read string|null $specialty_code La spécialité de sa première situation. Chaque situation porte la sienne.
 * @property-read string|null $specialty_name Le nom de cette spécialité en toutes lettres, pour un écran (« Infirmier », « Médecine générale ») ; null si le code est inconnu.
 * @property-read string|null $convention_code La convention de sa première situation. Chaque situation porte la sienne.
 * @property-read 'incomplete'|'ready'|'suspended' $status
 * @property-read list<\Ophelix\Resources\PracticeSituation> $situations
 * @property-read string $batch_cutoff L'heure de l'envoi quotidien de ses lots, `HH:MM` à l'heure de Paris.
 * @property-read string|null $mailbox Sa boîte aux lettres, `mbx_…`. Elle porte ses fichiers en envoi direct et par un OCT tiers ; sans elle, ils partent par celle d'Ophelix, OCT.
 * @property-read 'ophelix_oct'|'direct'|'third_party_oct' $transmission_route La voie de ses lots : `ophelix_oct` (l'OCT d'Ophelix), `direct` (sa boîte, vers chaque organisme) ou `third_party_oct` (sa boîte, vers l'OCT qu'il a choisi). Sans choix : `direct` s'il a une boîte, sinon `ophelix_oct`.
 * @property-read array{address: string, emission: 'split_at_source'|'single_file', application: string|null, recipient_type: string|null, recipient_number: string|null}|null $third_party_oct L'OCT tiers qu'il a réglé, gardé même quand ses lots prennent une autre voie. Null s'il n'en a jamais réglé.
 * @property-read int $batches_awaiting_acknowledgment Ses lots partis qui attendent encore leur accusé. Leurs retours arrivent dans la boîte qui a porté l'envoi : tant qu'il en reste, invitez le praticien à relever sa boîte avant de changer de voie.
 * @property-read int|null $onboarded_at
 * @property-read array{method: string, verified_at: int|null, declared_specialty_code: string|null}|null $identity_verification L'identité du praticien attestée par Pro Santé Connect : par qui (`pro_sante_connect`), quand, et le savoir-faire que l'Annuaire Santé lui donne (`declared_specialty_code`, code de l'ANS, pas la spécialité de facturation, qui vient de sa carte). Null tant que personne ne l'a attestée.
 * @property-read int|null $last_transmitted_at La dernière facture transmise. Null tant qu'aucune n'est partie.
 * @property-read bool $livemode
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles.
 * @property-read int|null $created
 */
class Practitioner extends OphelixObject
{
    public const OBJECT_NAME = 'practitioner';
}
