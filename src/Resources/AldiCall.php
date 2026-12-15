<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `aldi_call` de l'API.
 *
 * @property-read string $id
 * @property-read 'aldi_call' $object
 * @property-read 'answered'|'fault'|'unusable' $outcome `answered` : le service a répondu, avec ou sans affection. `fault` : il a répondu par une erreur, sous `fault`. `unusable` : sa réponse ne se lit pas.
 * @property-read 'vitale_card'|'vitale_app' $source D'où vient la requête : la carte Vitale du lecteur, ou le contexte de l'appli carte Vitale.
 * @property-read bool $automatic L'appel est parti seul, à la lecture de la carte, parce que le praticien l'a réglé ainsi (`settings.aldi_automatic` de sa situation).
 * @property-read array{code: string|null, label: string|null}|null $report Le compte rendu du service. `code` à `1` : les informations viennent d'un autre régime, d'une autre caisse ou d'un autre centre que la carte. Null sans réponse.
 * @property-read bool $other_organism Les informations viennent d'un autre régime, d'une autre caisse ou d'un autre centre que la carte : à dire au praticien.
 * @property-read list<array{code: string|null, label: string|null, state: string|null, started_on: string|null, ended_on: string|null, icd10: string|null, outdated: bool}> $conditions Les affections de longue durée que le service connaît, toutes, telles qu'il les rend : à montrer en entier, code CIM-10 compris, terminées avec leur date de fin. `state` vaut `oui` ou `terminée`, ou une autre valeur à montrer telle quelle. `outdated` : affection sans date de fin ou d'informations anciennes, dont le protocole de soins peut être à actualiser.
 * @property-read list<array{code: 'not_exhaustive'|'label_may_differ'|'outdated'|'other_organism', message: string}> $notices Les avertissements à montrer au praticien avec la réponse, dans la langue de la requête. Leur texte est imposé : ne le changez pas. `outdated` accompagne chaque affection marquée `outdated`.
 * @property-read array{code: string|null, subcode: string|null, error: string|null, severity: string|null, reason: string|null, detail: string|null}|null $fault L'erreur que le service a rendue : `subcode` et `reason` sont à montrer au praticien ; `error`, `severity` et `detail` précisent l'origine technique, pour le support. Null sans erreur.
 * @property-read string|null $soap_request La requête envoyée au service, en XML, sans l'en-tête de sécurité que le moteur ajoute. Mode test seulement : null en production.
 * @property-read string|null $soap_response La réponse reçue, en XML. Mode test seulement : null en production.
 * @property-read string|null $patient Le patient, `pat_…`.
 * @property-read string|null $coverage La lecture de la carte qui a déclenché un appel automatique, `cov_…`. Null pour un appel manuel.
 * @property-read string|null $vitale_app_context Le contexte de l'appli carte Vitale d'où l'appel est parti, `vac_…`. Null pour un appel depuis la carte.
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class AldiCall extends OphelixObject
{
    public const OBJECT_NAME = 'aldi_call';
}
