<?php

namespace Ophelix\Exception;

/**
 * Trop de requêtes : la bibliothèque a déjà réessayé.
 */
final class RateLimitException extends ApiErrorException {}
