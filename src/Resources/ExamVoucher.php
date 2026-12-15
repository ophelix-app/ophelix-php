<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `exam_voucher` de l'API.
 *
 * @property-read 'exam_voucher' $object
 * @property-read string $claim
 * @property-read string $date Le jour du prélèvement, `AAAA-MM-JJ` : la dernière prestation de la facture, sinon aujourd'hui. Les droits se lisent à cette date.
 * @property-read array{first_name: string, last_name: string, birth_date: string|null, rank: int, nir: string|null} $beneficiary La personne prélevée. `nir` : son propre numéro, clé comprise, quand la couverture le donne.
 * @property-read array{first_name: string|null, last_name: string|null, nir: string, address: list<string>|null} $insured L'assuré qui ouvre droit, avec son numéro d'immatriculation entier, clé comprise. Ses nom et prénom sont null quand il est la personne prélevée. `address` : les lignes de son adresse que la carte Vitale porte, null quand le support n'en donne pas.
 * @property-read 'sickness'|'maternity'|'work_accident'|'free_medical_care' $insurance_nature
 * @property-read array{kind: 'work'|'common_law', date: string|null, number: string|null, organism: string|null}|null $accident L'accident dont les soins sont la suite : du travail, avec son numéro et son organisme, ou de droit commun. Null sans accident.
 * @property-read array{regime_code: string|null, fund_code: string|null, center_code: string|null, coverage_code: string|null, exemptions: list<string>} $amo L'organisme d'assurance maladie obligatoire, le code situation qui vaut au jour du prélèvement, et les exonérations du ticket modérateur que la couverture porte.
 * @property-read array<string, string>|null $amc La complémentaire que la facture prend pour support, dans les noms de la fiche du patient : `organization` (son numéro), `contract`, `management`, `processing_indicator`, `routing_code`, `host` (l'identifiant de l'hôte), `domain` (le nom de domaine), `pricing_service_routing`, `convention_type`, `secondary_criterion`, `insured_identifier`, ceux qui sont connus. Null sans complémentaire.
 * @property-read bool $third_party_amo Le tiers payant sur la part obligatoire.
 * @property-read bool|null $third_party_amc Le tiers payant sur la part complémentaire, null tant que le praticien ne l'a pas choisi.
 * @property-read array{first_name: string, last_name: string, identifier: string, billing_number: string|null, specialty_code: string|null}|null $practitioner Le praticien qui prélève.
 * @property-read bool $livemode
 */
class ExamVoucher extends OphelixObject
{
    public const OBJECT_NAME = 'exam_voucher';
}
