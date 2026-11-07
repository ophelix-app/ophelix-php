<?php

namespace Ophelix\Exception;

/**
 * `Idempotency-Key` réutilisée avec un autre corps, ou encore en cours.
 */
final class IdempotencyException extends ApiErrorException {}
