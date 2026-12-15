<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `batch` de l'API.
 *
 * @property-read string $id
 * @property-read 'batch' $object
 * @property-read 'created'|'sent'|'acknowledged'|'failed' $status
 * @property-read string $number La référence du lot : 001 à 999 pour la FSE, AAA à ZZZ pour la DRE, par situation de facturation.
 * @property-read 'fse'|'dre' $kind
 * @property-read 'secured'|'degraded'|'sesam_sans_vitale' $mode Le mode de sécurisation commun à ses factures.
 * @property-read bool $third_party Ses factures sont en tiers payant : la caisse règle le praticien.
 * @property-read string|\Ophelix\Resources\Practitioner $practitioner L'identifiant du praticien, ou l'objet avec expand[]=practitioner.
 * @property-read string|null $practice_situation
 * @property-read string|null $regime_code Le régime de l'organisme destinataire.
 * @property-read string|null $fund_code La caisse de l'organisme destinataire.
 * @property-read string|array<string, mixed>|null $transmission Le fichier qui l'a porté, ou l'objet avec expand[]=transmission. Null avant l'envoi.
 * @property-read int $claim_count
 * @property-read int|null $amount_cents Le total de ses factures, en centimes. Null si l'une n'a pas de montant.
 * @property-read string|null $failure_code Le code de traitement de l'accusé négatif, tel que l'organisme le donne (`1001`, `2004`…). Sans accusé : `undelivered` quand le fichier, renvoyé une fois, n'est pas arrivé, `acknowledgment_wait_expired` quand le lot est resté en attente au-delà du délai, `unacknowledged` quand le lot, renvoyé une fois, est resté sans accusé. Un rejet du fichier qui vise un lot donne son code (`3004`).
 * @property-read string|null $failure_label Le libellé de ce traitement, tel que la traduction de l'accusé le rend.
 * @property-read bool $retransmission Lot reconstitué après un accusé négatif : il ne repart qu'une fois.
 * @property-read string|null $rebuilt_from Le lot refusé dont celui-ci est la reconstitution.
 * @property-read bool $rebuildable Le lot refusé peut se reconstituer depuis le tableau de bord.
 * @property-read bool $manually_handleable Le lot en échec peut se traiter à la main : `POST /v1/batches/{id}/handle_manually`.
 * @property-read int|null $manually_handled_at Traité à la main : ses factures sont rejetées, à refaire ou à doubler d'un duplicata papier.
 * @property-read int|null $sent_at
 * @property-read int|null $reemitted_at Envoyé une seconde fois, à l'identique, dans le fichier de l'envoi suivant, faute d'accusé, après un avis de non-remise ou un rejet du message : le lot ne repartira plus.
 * @property-read bool $acknowledgment_expected Faux pour un lot de FSE dégradées : l'organisme n'en accuse pas réception, le lot s'archive une fois envoyé.
 * @property-read int|null $on_hold_at En attente : le réseau garde le fichier pendant une indisponibilité de l'organisme et l'a dit par un accusé provisoire. Le lot ne se signale pas en retard et ne repart pas.
 * @property-read int|null $acknowledgment_due_at L'instant où, sans accusé, le lot sera en retard : 48 heures après l'envoi, ou 15 jours après sa mise en attente.
 * @property-read int|null $overdue_at À réémettre : envoyé, toujours sans accusé passé le délai, ou porté par un fichier non remis ou refusé. Parti par une boîte, le lot repart une fois à l'envoi suivant, et ce champ se vide.
 * @property-read int|null $acknowledged_at
 * @property-read int|null $failed_at
 * @property-read int|null $rebuilt_at
 * @property-read bool $livemode
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles.
 * @property-read int|null $created
 * @property-read int|null $updated
 */
class Batch extends OphelixObject
{
    public const OBJECT_NAME = 'batch';
}
