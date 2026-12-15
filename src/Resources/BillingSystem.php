<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `billing_system` de l'API.
 *
 * @property-read 'billing_system' $object
 * @property-read bool $livemode
 * @property-read '1.40.800' $functional_base Le socle fonctionnel de référence : la version du cahier des charges mise en œuvre.
 * @property-read string $today La date du jour du système, `AAAA-MM-JJ` : celle du serveur, à l'heure de Paris, qui date les factures et les lots.
 * @property-read array{label: string, effective_from: string}|null $ccam_version La base CCAM en service : numéro de version et date d'effet. `null` tant qu'aucune n'est chargée.
 * @property-read array{reference: string, date: string|null, active: bool}|null $opposition_list La liste d'opposition de ce mode : référence, date qu'elle porte, et si elle sert au contrôle.
 * @property-read array{release: string|null, packages: array<string, string>, installed_at: int|null, configuration: list<array{group: int, fields: list<string|null>}>|null, pricing_modules: list<array{module: string|null, module_version: string|null, tables_version: string|null, variant: string|null}>|null, ccam_referential: array{referential_version: string|null, ccam_version: string|null, variant: string|null, revision: string|null, library_version: string|null, modified_on: string|null, comment: string|null}|null}|null $supplies Les fournitures en service : version, paquets, configuration, et sous `pricing_modules` la version de chaque module de tarification complémentaire et de ses tables, sous `ccam_referential` le référentiel de la CCAM du module de tarification de la part obligatoire, avec la date et le commentaire de sa dernière modification. `null` quand le moteur ne répond pas.
 * @property-read array{name: string|null, version: string|null, file_message: string|null}|null $component Le composant qui élabore les factures : son nom, sa version, et la zone de message qu'il écrit dans chaque fichier quand la situation n'en règle pas. `null` quand le moteur ne répond pas.
 * @property-read array{name: string, version: string, source: 'organization'|'platform'|'default', approval_number_source: 'organization'|'platform'|'default', authorization_number_source: 'organization'|'platform'|'default'} $software Le logiciel de facturation que portent les flux de l'organisation : son nom, et son numéro de version au format `xx.yy.zzz` (`xx.yy` la version, `zzz` la release). C'est celui qu'écrit la zone de message de chaque fichier quand la situation n'en règle pas. Il change à chaque modification de l'élaboration des factures. `source` dit d'où viennent le nom et la version, `approval_number_source` le numéro d'agrément des lots et `authorization_number_source` le numéro d'autorisation des téléservices de ce mode : `organization` (réglés pour l'organisation), `platform` (ceux de la plateforme qui la rattache) ou `default` (ceux d'Ophelix). Les numéros eux-mêmes ne sortent jamais.
 * @property-read list<\Ophelix\Resources\ReferentialVersion> $referentials Les référentiels en service aujourd'hui, à l'heure de Paris : pour chacun de ceux qui sont chargés, la version qui répond à ce jour, en objets `referential_version` (ceux de l'événement `referential.updated`). Liste vide tant qu'aucun n'est chargé. Des versions seulement, jamais le contenu d'une table.
 */
class BillingSystem extends OphelixObject
{
    public const OBJECT_NAME = 'billing_system';
}
