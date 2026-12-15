<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Resources;

use Ophelix\OphelixObject;

/**
 * L'objet `supporting_document_disc` de l'API.
 *
 * @property-read string $id
 * @property-read 'supporting_document_disc' $object
 * @property-read 'built'|'transmitted' $status `built` : l'archive attend d'être gravée et remise ; `transmitted` : le praticien l'a remise à la caisse, ses lots sont archivés sur disque.
 * @property-read string $practitioner
 * @property-read string|null $practice_situation
 * @property-read string $reason `option` : le praticien grave toutes ses pièces ; `degraded` : il grave des lots après un échec de la messagerie.
 * @property-read string $volume_label Le nom à donner au disque en le gravant : le numéro de facturation du praticien.
 * @property-read array<string, mixed> $label Ce que le praticien écrit sur le disque : `billing_number`, puis, pour `option`, la période de facturation (`period`, `JJ-MM-AAAA`) et le premier et le dernier lot (`lots`) ; pour `degraded`, la période (`period`, `JJMMAAAA`) et le premier lot (`first_lot`) ; `order` (`1/3`) quand l'envoi compte plusieurs disques.
 * @property-read string $period_from La période que le disque couvre, `AAAA-MM-JJ`.
 * @property-read string $period_until
 * @property-read list<string> $batches Les lots de pièces gravés, `sdb_…`.
 * @property-read int $dossier_count
 * @property-read int $document_count
 * @property-read list<array{path: string, size_bytes: int}> $files Les dossiers que le disque garde en clair : chaque fichier de l'archive, dans l'ordre du disque (pages de garde, bordereaux, puis par lot de factures l'entête, les index `D-nnn.xml`, les pièces `P-nnn-mmm.pdf` et la page de chaque facture). Le chemin et la taille seulement, ni contenu ni NIR. Vide pour un disque construit avant ce champ.
 * @property-read string $file_name
 * @property-read int $size_bytes
 * @property-read string|null $transmitted_on Le jour de la remise à la caisse, `AAAA-MM-JJ`.
 * @property-read int|null $retained_until Le terme de la conservation de ses lots sur le poste, à compter de la remise.
 * @property-read bool $livemode
 * @property-read array<string, string> $metadata Vos métadonnées : les paires clé-valeur que vous avez posées, `{}` sans elles.
 * @property-read int|null $created
 */
class SupportingDocumentDisc extends OphelixObject
{
    public const OBJECT_NAME = 'supporting_document_disc';
}
