<?php

namespace Ophelix\Exception;

/**
 * La signature d'un webhook ne correspond pas, ou elle est trop ancienne.
 */
final class SignatureVerificationException extends \RuntimeException implements ExceptionInterface {}
