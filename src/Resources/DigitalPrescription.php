<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `digital_prescription` de l'API.
 *
 * @property-read string $id
 * @property-read 'digital_prescription' $object
 * @property-read 'retrieved'|'executed' $status `retrieved` : la prescription est récupérée, son exécution reste à déclarer. `executed` : le téléservice a pris la déclaration.
 * @property-read string $prescription_identifier L'identifiant relevé sur l'ordonnance, quinze chiffres.
 * @property-read array{prescribed_on: string|null, prescriber: array{last_name: string|null, first_name: string|null, identifier: string|null, key: string|null, rpps: string|null, rpps_key: string|null, exercise_condition: string|null, structure_number: string|null}, beneficiary: array{last_name: string|null, first_name: string|null, birth_date: string|null}, items: list<array{label: string, quantity: int}>, renewals: int}|null $prescription La prescription que le téléservice a rendue. `prescriber` a la forme du prescripteur d'une prestation (`lines[].prescriber`), avec son nom ; `prescribed_on` est la date de prescription, `AAAA-MM-JJ`.
 * @property-read string|null $claim La facture qui exécute l'ordonnance, `clm_…`. Null tant qu'aucune ne la cite.
 * @property-read array{code: string}|null $execution_fault Le refus de la dernière déclaration d'exécution. `prescriber_mismatch` : la facture ne porte pas le prescripteur de l'ordonnance. Null sans refus.
 * @property-read int|null $executed_at
 * @property-read array{request: array<string, mixed>, response: array<string, mixed>} $retrieval_trace L'échange de la récupération avec le téléservice.
 * @property-read array{request: array<string, mixed>|null, response: array<string, mixed>|null}|null $execution_trace L'échange de la dernière déclaration d'exécution. Null avant la première.
 * @property-read bool $livemode
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles.
 * @property-read int|null $created
 */
class DigitalPrescription extends OphelixObject
{
    public const OBJECT_NAME = 'digital_prescription';
}
