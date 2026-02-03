<?php

namespace Wuppo\ADP\Generics;

/**
 * InvalidTypeException
 *
 * Wordt gegooid wanneer een element niet van het verwachte type is.
 * Gebruikt in plaats van generic \Exception voor betere semantiek.
 */
class InvalidTypeException extends \TypeError
{
    /**
     * Constructor voor type mismatch tussen primitieve types
     *
     * @param string $expectedType Het verwachte type
     * @param string $actualType Het werkelijke type
     */
    public static function typeMismatch(string $expectedType, string $actualType): self
    {
        return new self(
            "Type mismatch: expected {$expectedType}, got {$actualType}"
        );
    }

    /**
     * Constructor voor class mismatch
     *
     * @param string $expectedClass De verwachte class
     * @param string $actualClass De werkelijke class
     */
    public static function classMismatch(string $expectedClass, string $actualClass): self
    {
        return new self(
            "Class mismatch: expected {$expectedClass}, got {$actualClass}"
        );
    }
}
