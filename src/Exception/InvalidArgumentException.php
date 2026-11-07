<?php

namespace Ophelix\Exception;

/**
 * Un argument refusé avant tout appel : une clé mal formée, un identifiant vide.
 */
final class InvalidArgumentException extends \InvalidArgumentException implements ExceptionInterface {}
