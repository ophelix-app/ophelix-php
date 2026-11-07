<?php

namespace Ophelix\Exception;

/**
 * Le réseau a coupé, ou l'API n'a pas répondu dans le délai.
 */
final class ApiConnectionException extends \RuntimeException implements ExceptionInterface {}
