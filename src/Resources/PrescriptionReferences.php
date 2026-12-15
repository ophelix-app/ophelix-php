<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `prescription_references` de l'API.
 *
 * @property-read 'prescription_references' $object
 * @property-read string $claim
 * @property-read array{first_name: string|null, last_name: string|null, billing_number: string|null, replacement_identifier: string|null} $executor Le professionnel qui exécute les prescriptions : son numéro de facturation, clé comprise, et, sous une session de remplacement, l'identifiant du remplaçant.
 * @property-read array{prescriber: string, prescribed_on: string|null} $prescription L'ordonnance que la facture exécute, à retrouver par son prescripteur (numéro de facturation, clé comprise) et sa date, `AAAA-MM-JJ`.
 * @property-read list<string> $service_dates Les dates des prestations servies, `AAAA-MM-JJ`, de la plus ancienne à la plus récente.
 * @property-read array{first_name: string, last_name: string, nir: string|null, birth_date: string|null} $beneficiary La personne soignée. Quand elle n'est pas l'assuré : `nir`, son propre numéro clé comprise, ou, à défaut, `birth_date`. Les deux sont null quand elle est l'assuré.
 * @property-read array{nir: string} $insured L'assuré qui ouvre droit, avec son numéro d'immatriculation entier, clé comprise.
 * @property-read string|null $organism L'organisme de l'assuré : régime, caisse et centre. Null s'il n'est pas connu.
 * @property-read bool $livemode
 */
class PrescriptionReferences extends OphelixObject
{
    public const OBJECT_NAME = 'prescription_references';
}
