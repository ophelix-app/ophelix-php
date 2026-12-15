<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `complaint_report` de l'API.
 *
 * @property-read string $id
 * @property-read 'complaint_report' $object
 * @property-read string $claim
 * @property-read string $practitioner
 * @property-read 'amo'|'amc' $part La part réclamée.
 * @property-read 'RO'|'RC'|'GU' $scope Ce que le rapport porte : `RO` la part obligatoire, `RC` la part complémentaire, `GU` les deux parts d'une facture en gestion unique.
 * @property-read 'rejected'|'anomaly'|'pending' $claim_state L'état de la facturation le jour de la réclamation.
 * @property-read 'queued'|'sent'|'accepted'|'rejected'|'failed' $status `queued` : remis à la boîte du praticien. `sent` : parti. `accepted` ou `rejected` : ce que le service d'accueil des réclamations en a dit, d'un point de vue technique. `failed` : il n'a pas quitté le cabinet.
 * @property-read string $message_subject Le sujet du message qui porte le rapport : il retrouve le message sur le réseau et rapproche ses retours.
 * @property-read string $file_name
 * @property-read int $size_bytes
 * @property-read string|null $rejection_code Le code du message de service qui a rejeté le rapport.
 * @property-read string|null $rejection_message Ce que le service d'accueil dit du rejet, quand sa fiche d'incident se lit.
 * @property-read string|null $failure_code Pourquoi le rapport n'a pas quitté le cabinet : `delivery_failed`, `recipient_refused`, `mailbox_unreachable`… Un nouveau rapport se crée.
 * @property-read string|null $certificate_warning Le rapport est accepté, mais chiffré avec un certificat que le service d'accueil dit remplacé : ce qu'il en dit.
 * @property-read int|null $certificate_warning_at
 * @property-read int|null $sent_at
 * @property-read int|null $accepted_at
 * @property-read int|null $rejected_at
 * @property-read int|null $failed_at
 * @property-read bool $livemode
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles.
 * @property-read int|null $created
 */
class ComplaintReport extends OphelixObject
{
    public const OBJECT_NAME = 'complaint_report';
}
