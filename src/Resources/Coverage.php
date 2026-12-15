<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `coverage` de l'API.
 *
 * @property-read string $id
 * @property-read 'coverage' $object
 * @property-read string|\Ophelix\Resources\Patient $patient L'identifiant du patient, ou l'objet avec expand[]=patient.
 * @property-read 'vitale_card'|'vitale_app'|'adri'|'manual' $source
 * @property-read 'open'|'closed' $rights
 * @property-read string|null $regime_code
 * @property-read string|null $fund_code
 * @property-read string|null $center_code
 * @property-read list<string> $exemptions
 * @property-read string|null $coverage_code Le code situation de la période de droits, quatre chiffres, tel que la carte ou ADRi le donne. Il fixe le taux de remboursement. Null : inconnu, et les parts de la facture ne se calculent pas.
 * @property-read array{management?: 'single'|'separate', organization?: string, mutual_number?: string, associated_service_type?: string, associated_services?: string, pricing_service_routing?: string, routing_code?: string, host?: string, domain?: string, contract?: string, criteria_zone?: string, processing_indicator?: string, convention_type?: string, secondary_criterion?: string, valid_from?: string, valid_until?: string}|null $complementary La complémentaire que porte le support. Son mode de gestion (`management`) décide de la part complémentaire : sans lui, elle reste inconnue. En gestion unique, `mutual_number` est le numéro de mutuelle et `organization` le numéro de l'organisme complémentaire, que la carte ne donne que par ses services associés de type 7 ; sans `mutual_number`, `organization` est le numéro lu dans la zone mutuelle. `contract` est le numéro d’adhérent. En gestion séparée, `routing_code`, `host` et `domain` disent l’adressage de l’organisme que la carte porte.
 * @property-read array{default_organism: string|null, declared: list<array{identifier: string, organism: string}>}|null $work_accidents Les accidents du travail que porte la carte Vitale : l'organisme qui gère le risque par défaut, et les accidents inscrits, chacun avec son identifiant (numéro de l'accident sur neuf chiffres au régime général, date de l'accident ailleurs) et son organisme, neuf chiffres. Null : la lecture n'en dit rien.
 * @property-read array{code: string, valid_from: string|null, valid_until: string|null}|null $amo_service Le service AMO du bénéficiaire, tel que la carte ou ADRi le donne : son code, deux chiffres (`01` à `03` disent une complémentaire santé solidaire, `10` sa sortie), et sa période. Null : la carte n'en porte pas, ou les droits ont été saisis.
 * @property-read string|null $individual_nir_last4 Les quatre derniers chiffres du NIR propre au bénéficiaire, quand la carte le porte. Le numéro complet ne se lit que sur le suivi, les paiements et les rejets d'une facture en tiers payant (`nir`).
 * @property-read 'M'|'F'|null $individual_sex Le sexe du bénéficiaire, lu au premier chiffre du NIR propre que porte la carte : 1 masculin, 2 féminin. Null : la carte ne porte pas ce NIR, ou son premier chiffre ne dit pas le sexe. Il se compare aux traits rendus par INSi.
 * @property-read bool|null $treating_doctor_declared La déclaration de médecin traitant que porte la carte : `true` si le bénéficiaire en a déclaré un, `false` s'il n'en a pas déclaré ou n'est pas concerné. Null : le support n'en dit rien, ou les droits ont été saisis. Une information pour le praticien, qui dit lui-même ce qu'il en est sur la facture (`context.treating_doctor_declared`).
 * @property-read 'state_medical_aid'|'c2s'|'leaving_c2s'|'passing_migrant'|'attack_victim'|null $attested_situation
 * @property-read bool|null $alsace_moselle Pour une saisie : le régime local d'Alsace-Moselle que le praticien déclare. Null : non déclaré, ce qui vaut non.
 * @property-read int|null $read_at
 * @property-read string|null $valid_from Le début des droits de base lus, `AAAA-MM-JJ`. Null : le support n'en porte pas.
 * @property-read string|null $valid_until
 * @property-read array{valid_from: string|null, valid_until: string|null}|null $rights_period La période de droits à montrer au praticien. Null pour presque tous : on lui dit « droits ouverts », sans dates, même quand `valid_from` et `valid_until` en portent. Deux bénéficiaires voient la leur, l'affilié de la Caisse des Français de l'étranger (régime 17) et le migrant permanent du régime général : « depuis le » sans `valid_until`, « du … au … » sinon.
 * @property-read array{call: string, from: 'vitale_card'|'vitale_app'|'entered', reference_date: string, answered_on: string|null, usable_until: int}|null $adri Pour `source: adri` et `source: vitale_app`, qui appelle toujours ADRi : l'appel au service d'où naissent les droits (`adc_…`, lisible par `GET /v1/adri_calls/{id}`), le support d'où partait la requête, la date des soins jugée, le jour de la réponse, et l'instant (secondes Unix) jusqu'auquel la réponse vaut preuve des droits sur la facture : vingt-quatre heures après la lecture. Après, la facture part sans cette preuve. Null pour un autre support.
 * @property-read string|null $aldi_call L'appel à ALDi parti seul à cette lecture (`alc_…`, lisible par `GET /v1/aldi_calls/{id}`), quand le praticien l'a réglé ainsi. Null sinon.
 * @property-read 'rights_closed'|'regulatory_third_party'|null $adri_targeted_call Pour une carte Vitale lue : pourquoi un logiciel réglé en appel ciblé interroge ADRi sans attendre le praticien. `rights_closed` : les droits de base de la carte sont fermés à la date du jour, pas à celle des soins. `regulatory_third_party` : la carte porte une complémentaire santé solidaire ou une affection de longue durée. Null : l'appel ciblé n'est pas dû, ou ce n'est pas une carte (sans carte, il l'est toujours).
 * @property-read string|null $vitale_app_context Pour `source: vitale_app` : le contexte de l'appli d'où vient la couverture, `vac_…`, lisible par `GET /v1/vitale_app_contexts/{id}`. La facture se signe avec lui tant qu'il vaut. Null pour un autre support.
 * @property-read bool $livemode
 * @property-read int $created
 */
class Coverage extends OphelixObject
{
    public const OBJECT_NAME = 'coverage';
}
