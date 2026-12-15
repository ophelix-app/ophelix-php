<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `onboarding_session` de l'API.
 *
 * @property-read string $id
 * @property-read 'onboarding_session' $object
 * @property-read string|null $url La page hébergée où envoyer le praticien. Rendue seulement à la création : gardez-la, ou ouvrez une autre session.
 * @property-read 'open'|'complete'|'expired' $status `open` tant que le praticien n'a pas fini et que le lien vaut, `complete` quand il a fini, `expired` ensuite.
 * @property-read 'workstation'|'card'|'situation'|'control'|'transmission'|'done' $current_step L'étape où en est le praticien : `workstation`, `card`, `situation`, `control` (en mode test seulement), `transmission`, puis `done`.
 * @property-read string $return_url Où la page renvoie le praticien quand il a fini, avec `onboarding_session` en paramètre.
 * @property-read string|null $refresh_url Où la page renvoie le praticien si le lien a expiré : votre serveur y ouvre une autre session.
 * @property-read string|null $workstation Le poste associé, `ws_…`, une fois l'agent installé ou reconnu.
 * @property-read string|null $practitioner Le praticien lu sur la CPS du poste, `prac_…`.
 * @property-read array{method: 'pro_sante_connect', verified_at: int|null}|null $identity_verification L'identité que le praticien a vérifiée sur la page par Pro Santé Connect, avant de présenter sa carte : `method` (`pro_sante_connect`) et `verified_at`. Null sans elle : la CPS lue l'identifie seule. Le praticien lu doit alors être celui de cette identité.
 * @property-read string|null $situation La situation d'exercice qu'il a choisie pour facturer, `sit_…`.
 * @property-read array{status: 'succeeded'|'failed', claim: string|null, error_code: string|null, checked_at: int|null}|null $control_claim La facture de contrôle à blanc : une facture fictive faite au nom du praticien, sous sa situation, validée, mise en forme et signée, qui ne part jamais. Elle se joue en mode test seulement, et doit avoir abouti avant la fin. `status` (`succeeded` ou `failed`), `claim` (la facture jouée, `clm_…`), `error_code` (ce qui l'a arrêtée) et `checked_at`. Null tant qu'elle n'a pas été jouée.
 * @property-read bool|null $transmission_ready Les fichiers du praticien ont-ils une voie prête vers l'Assurance Maladie : sa boîte aux lettres, ou celle de l'OCT d'Ophelix ? Null tant qu'il n'est pas identifié.
 * @property-read array{status: 'verified'|'failed', route: string|null, error_code: string|null, checked_at: int|null}|null $mailbox_check La vérification de la boîte aux lettres que le praticien a faite sur la page : la boîte qui porte ses lots s'est ouverte en envoi comme en relevé, sans rien envoyer ni effacer. `status` (`verified` ou `failed`), `route` (la voie vérifiée : `ophelix_oct`, `direct` ou `third_party_oct`), `error_code` (ce qui l'a fait échouer : `mailbox_unreachable`, `tls_failed`, `authentication_failed`, `mailbox_required`, `mailbox_missing`…) et `checked_at`. Null tant qu'elle n'a pas été faite. Elle ne bloque pas la fin.
 * @property-read int|null $workstation_linked_at
 * @property-read int|null $practitioner_identified_at
 * @property-read int|null $situation_chosen_at
 * @property-read int|null $completed_at
 * @property-read int|null $expires_at
 * @property-read int|null $created
 * @property-read bool $livemode
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles.
 */
class OnboardingSession extends OphelixObject
{
    public const OBJECT_NAME = 'onboarding_session';
}
