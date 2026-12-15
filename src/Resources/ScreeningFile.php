<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `screening_file` de l'API.
 *
 * @property-read 'screening_file' $object
 * @property-read string|null $claim La facture de l'orthoptiste dont le fichier est tiré. Null pour un fichier lu.
 * @property-read string|null $version La version du modèle du fichier (`1.0.0`).
 * @property-read string|null $created_on Le jour où l'orthoptiste a créé le fichier, `AAAA-MM-JJ`.
 * @property-read array{usual_name: string|null, last_name: string|null, first_name: string|null, certified_nir: string|null, certified_nir_key: string|null, certified_on: string|null, birth_date: string|null, rank: string|null} $beneficiary Le bénéficiaire des soins. `certified_nir` : son propre numéro, lu en carte Vitale ; null sans carte. `birth_date` peut être une date lunaire.
 * @property-read array{nir: string|null, nir_key: string|null} $insured L'assuré qui ouvre droit, son numéro d'immatriculation entier et sa clé.
 * @property-read array{regime_code: string|null, fund_code: string|null, center_code: string|null}|null $amo L'organisme d'assurance maladie. Null sans carte hors maladie et maternité.
 * @property-read '10'|'13'|'22'|'30'|'41'|null $insurance_nature_code La nature d'assurance de la rétinographie : `10` maladie, `13` maladie au régime local d'Alsace-Moselle, `22` soins médicaux gratuits, `30` maternité, `41` accident du travail ou maladie professionnelle.
 * @property-read string|null $common_law_accident_date La date de l'accident de droit commun dont les soins sont la suite, `AAAA-MM-JJ`.
 * @property-read string|null $maternity_date La date de maternité, `AAAA-MM-JJ`.
 * @property-read array{date: string|null, number: string|null, key: string|null, regime_code: string|null, fund_code: string|null, center_code: string|null}|null $work_accident L'accident du travail ou la maladie professionnelle, et l'organisme qui le gère.
 * @property-read bool $ald_protocol Vrai quand les soins sont en rapport avec le protocole d'une affection de longue durée.
 * @property-read 'c2s'|'ame'|null $regulatory_complementary La complémentaire réglementaire : la complémentaire santé solidaire, ou l'aide médicale de l'État de base.
 * @property-read string|null $xml Le fichier XML à joindre à l'enveloppe des éléments du volet CRRTN. Null pour un fichier lu.
 * @property-read bool|null $adr_required Pour un fichier lu : vrai quand la nature d'assurance (maladie, maternité) demande d'interroger le téléservice ADR.
 * @property-read list<'beneficiary'|'insured'|'amo'|'common_law_accident'|'maternity'|'work_accident'|'ald_protocol'|'regulatory_complementary'>|null $billing_sections Pour un fichier lu : les parties du fichier qui servent à facturer, selon la nature d'assurance et la réponse du téléservice ADR. Ce qu'elles ne couvrent pas vient de la réponse d'ADR.
 * @property-read bool $livemode
 */
class ScreeningFile extends OphelixObject
{
    public const OBJECT_NAME = 'screening_file';
}
