<?php

// Généré par sdks/scripts/generate.ts depuis la spécification OpenAPI : ne pas modifier.

namespace Ophelix\Service;

use Ophelix\Internal\AbstractService;

/**
 * Les routes `screeningFiles` de l'API.
 *
 * @phpstan-import-type RequestOptions from AbstractService
 */
class ScreeningFilesService extends AbstractService
{
    /**
     * Lire un fichier du dépistage de la rétinopathie.
     *
     * Pour un ophtalmologiste qui facture la lecture différée d'une rétinographie (BGQP140) : le
     * fichier des données administratives que l'orthoptiste a joint à l'enveloppe du volet CRRTN se
     * contrôle et se lit. La réponse rend l'identification du bénéficiaire et le contexte de
     * facturation à montrer, et les parties du fichier qui servent à facturer selon la nature
     * d'assurance et la réponse du téléservice ADR. Un fichier mal formé, d'une autre version ou
     * incomplet est refusé en entier (422 sur `contents`) : l'ophtalmologiste se tourne vers
     * l'orthoptiste. Rien n'est gardé.
     *
     * `POST /v1/screening-files/read`
     *
     * @param array{contents: string, adr_answered?: bool} $params
     * @param RequestOptions $opts
     *
     * @return \Ophelix\Resources\ScreeningFile
     *
     * @throws \Ophelix\Exception\ExceptionInterface
     */
    public function read(array $params, array $opts = []): \Ophelix\Resources\ScreeningFile
    {
        return $this->request('post', '/v1/screening-files/read', $params, $opts, \Ophelix\Resources\ScreeningFile::class);
    }
}
