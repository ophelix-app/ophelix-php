<?php

namespace Ophelix\Exception;

/**
 * Une réponse 2xx que la bibliothèque ne sait pas lire.
 */
final class UnexpectedValueException extends \UnexpectedValueException implements ExceptionInterface {}
