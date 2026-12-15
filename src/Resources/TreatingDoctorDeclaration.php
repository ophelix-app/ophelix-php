<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `treating_doctor_declaration` de l'API.
 *
 * @property-read string $id
 * @property-read 'treating_doctor_declaration' $object
 * @property-read 'answered'|'fault'|'unreadable' $outcome `answered` : la déclaration est transmise, l'accusé est sous `acknowledgment`. `fault` : le service l'a refusée. `unreadable` : sa réponse ne se lisait pas.
 * @property-read array{transmitted_at: string, declaration_number: string, organism: array{code: string|null, name: string|null}}|null $acknowledgment L'accusé de réception, à remettre imprimé au patient : date de transmission, numéro de la déclaration, organisme gestionnaire. Null sans déclaration transmise.
 * @property-read array{first_name: string|null, last_name: string|null, birth_date: string|null, birth_rank: int|null}|null $beneficiary Le bénéficiaire, tel que la carte Vitale le donne.
 * @property-read array{code: string|null, subcode: string|null, error: string|null, label: string|null, detail: string|null}|null $fault L'erreur que le service a rendue : ses codes, son libellé, et le contenu de sa balise `Detail`, pour le support. Null sans erreur.
 * @property-read string $soap_request La requête envoyée au service, en XML, sans l'en-tête de sécurité que le moteur ajoute.
 * @property-read string $soap_response La réponse reçue, en XML.
 * @property-read string|null $patient Le patient, `pat_…`, quand il est connu.
 * @property-read string|null $vitale_app_context Le contexte de l'appli carte Vitale d'où la déclaration est partie, `vac_…`. Null pour une déclaration depuis la carte.
 * @property-read bool $livemode
 * @property-read int|null $created
 */
class TreatingDoctorDeclaration extends OphelixObject
{
    public const OBJECT_NAME = 'treating_doctor_declaration';
}
