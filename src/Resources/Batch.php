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
 * @property-read string|\Ophelix\Resources\Transmission|null $transmission Le fichier qui l'a porté, ou l'objet avec expand[]=transmission. Null avant l'envoi.
 * @property-read int $claim_count
 * @property-read int|null $amount_cents Le total de ses factures, en centimes. Null si l'une n'a pas de montant.
 * @property-read string|null $failure_code Le code de traitement de l'accusé négatif, tel que l'organisme le donne (`1001`, `2004`…).
 * @property-read string|null $failure_label Le libellé de ce traitement, tel que la traduction de l'accusé le rend.
 * @property-read bool $retransmission Lot reconstitué après un accusé négatif : il ne repart qu'une fois.
 * @property-read string|null $rebuilt_from Le lot refusé dont celui-ci est la reconstitution.
 * @property-read bool $rebuildable Le lot refusé peut se reconstituer : `POST /v1/batches/{id}/rebuild`.
 * @property-read int|null $sent_at
 * @property-read int|null $acknowledgment_due_at L'instant où, sans accusé, le lot sera en retard : 48 heures après l'envoi.
 * @property-read int|null $overdue_at Signalé en retard : envoyé, toujours sans accusé passé le délai.
 * @property-read int|null $acknowledged_at
 * @property-read int|null $failed_at
 * @property-read int|null $rebuilt_at
 * @property-read bool $livemode
 * @property-read int|null $created
 * @property-read int|null $updated
 */
class Batch extends OphelixObject
{
    public const OBJECT_NAME = 'batch';
}
