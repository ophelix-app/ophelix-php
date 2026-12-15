<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `patient` de l'API.
 *
 * @property-read string $id
 * @property-read 'patient' $object
 * @property-read string $first_name
 * @property-read string $last_name
 * @property-read string|null $birth_date Null pour un bénéficiaire fictif saisi sans date : la table des bénéficiaires fictifs la donne à la facture.
 * @property-read int $rank Le rang du bénéficiaire sur la carte.
 * @property-read 'insured'|'spouse'|'child'|'other' $quality
 * @property-read string|null $insured_first_name L'assuré qui ouvre droit, quand ce n'est pas le patient lui-même.
 * @property-read string|null $insured_last_name
 * @property-read string $nir_last4
 * @property-read array{management?: 'single'|'separate', organization?: string, mutual_number?: string, contract?: string, insured_identifier?: string, processing_indicator?: string, routing_code?: string, pricing_service_routing?: string, convention_type?: string, secondary_criterion?: string, valid_from?: string, valid_until?: string}|null $complementary La complémentaire gardée sur la fiche du patient. Une facture la prend pour support avec `complementary.patient_file`. Null : la fiche n'en garde pas.
 * @property-read array{status: 'provisional'|'retrieved'|'validated'|'qualified', ins: array{value: string|null, last4: string, oid: string, kind: 'nir'|'nia', provisional: bool}|null, history_count: int, traits: array{birth_name: string|null, first_names: string|null, sex: string|null, birth_date: string|null, birth_place: string|null}|null, local_traits: array{birth_name: string|null, first_names: string|null, first_name: string|null, birth_date: string|null, birth_date_fictitious: bool, sex: 'F'|'M'|'I'|null, birth_place: string|null, birth_place_label: string|null, used_name: string|null, used_first_name: string|null, phone: string|null, email: string|null, address: string|null, first_name_coherent: bool, complete: bool}|null, pending: array{insi_call: string|null, traits: array{birth_name?: string|null, first_names?: string|null, sex?: string|null, birth_date?: string|null, birth_place?: string|null}|null, differences: list<string>}|null, document: 'identity_card'|'passport'|'residence_permit'|'electronic_identity'|'trusted_third_party'|'vitale_app'|'family_record_book'|'none'|null, document_trust: 'high'|'low'|null, validated: bool, attested: bool, doubtful: bool, homonym: bool, fictitious: bool, insi_call: string|null, retrieved_at: int|null, verification: array{outcome: 'verified'|'not_verified', at: int}|null, review: array{at: int, insi_call: string|null, reason: 'not_found'|'multiple'|'erroneous'|'incomplete'|'mismatch'|'other'|null}|null} $identity L'identité nationale de santé : son statut, l'INS rendu par INSi et ses traits de référence, la pièce présentée. `ins.value`, le matricule entier, n'est rendu que pour une identité qualifiée.
 * @property-read string|array<string, mixed>|null $latest_coverage La dernière lecture de droits, ou l'objet avec expand[]=latest_coverage. Null : aucune lecture.
 * @property-read string|null $merged_into
 * @property-read bool $livemode
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles.
 * @property-read int|null $created
 */
class Patient extends OphelixObject
{
    public const OBJECT_NAME = 'patient';
}
