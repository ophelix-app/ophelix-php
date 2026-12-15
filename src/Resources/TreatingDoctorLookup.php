<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `treating_doctor_lookup` de l'API.
 *
 * @property-read string $id
 * @property-read 'treating_doctor_lookup' $object
 * @property-read 'answered'|'fault'|'unreadable' $outcome `answered` : le service a répondu, médecin traitant trouvé ou non. `fault` : il a répondu par une erreur. `unreadable` : sa réponse ne se lisait pas.
 * @property-read 'vitale_card'|'entered' $source D'où vient la demande : la carte Vitale lue, ou un patient connu ou saisi sans carte.
 * @property-read bool|null $found Un médecin traitant est-il connu du service ? Null sans réponse.
 * @property-read array{code: string, label: string|null}|null $result Le code et le libellé du résultat que le service rend : `00` trouvé, `10` non trouvé.
 * @property-read array<string, mixed> $service_time L'instant que le service a donné à sa réponse, tel qu'il l'écrit.
 * @property-read array{nir?: string, insured_nir?: string, birth_date?: string, birth_rank?: string}|null $beneficiary Le bénéficiaire que le service a reconnu : son NIR certifié s'il en a un, celui de l'ouvrant droit, sa date et son rang de naissance.
 * @property-read array{regime_code?: string, fund_code?: string, center_code?: string}|null $coverage Sa couverture : régime, caisse et centre.
 * @property-read array{identifiers: array{psam: string|null, adeli: string|null, rpps: string|null}, last_name: string|null, first_name: string|null, address: array{complement: string|null, street_number: string|null, repetition_index: string|null, street_type: string|null, street_name: string|null, postal_code: string|null, city: string|null, country: string|null}|null}|null $treating_doctor Le médecin traitant déclaré. Null quand le service n'en connaît pas.
 * @property-read array{code: string|null, subcode: string|null, error: string|null, label: string|null, detail: string|null}|null $fault L'erreur que le service a rendue : ses codes, son libellé, et le contenu de sa balise `Detail`, pour le support. Null sans erreur.
 * @property-read string $soap_request La requête envoyée au service, en XML, sans l'en-tête de sécurité que le moteur ajoute.
 * @property-read string $soap_response La réponse reçue, en XML.
 * @property-read string|null $patient Le patient, `pat_…`, quand il est connu.
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class TreatingDoctorLookup extends OphelixObject
{
    public const OBJECT_NAME = 'treating_doctor_lookup';
}
