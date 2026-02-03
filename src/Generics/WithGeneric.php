<?php

namespace Wuppo\ADP\Generics;

/**
 * WithGeneric - Base class voor type-safe generics
 *
 * Deze abstracte base class biedt type checking functionaliteit voor
 * type-safe datastructuren. Elke datastructuur die type-safe moet zijn
 * kan deze class extenden.
 *
 * Features:
 * - Runtime type checking met get_debug_type()
 * - Support voor primitieve types (int, float, string, bool, array)
 * - Support voor object types met class checking
 * - Type normalisatie (integer → int, double → float, etc.)
 * - Duidelijke exceptions via InvalidTypeException
 *
 * Gebruik:
 * ```php
 * class ArrayList extends WithGeneric {
 *     public function add(mixed $item): void {
 *         if ($this->check($item)) {
 *             // Item is van het juiste type
 *         }
 *     }
 * }
 * ```
 *
 * @template T
 */
class WithGeneric
{
    /**
     * Het toegestane type voor deze datastructuur
     *
     * @var DataType
     */
    private DataType $type;

    /**
     * De verwachte class naam bij OBJECT types
     *
     * @var string|null Alleen gezet als $type === DataType::OBJECT
     */
    private ?string $class = null;

    /**
     * Constructor
     *
     * @param DataType $type Het toegestane type
     * @param string|null $class De verwachte class (verplicht bij DataType::OBJECT)
     * @throws \Exception Als OBJECT type zonder class, of class bij niet-OBJECT type
     */
    public function __construct(DataType $type, ?string $class = null)
    {
        $this->type = $type;

        if ($type === DataType::OBJECT && $class === null) {
            throw new \Exception('Class must not be empty');
        }

        if ($type !== DataType::OBJECT && $class !== null) {
            throw new \Exception('Type: ' . $type->name . ' is not a class');
        }

        if ($class && class_exists($class)) {
            $this->class = $class;
        }
    }

    /**
     * Check of een item van het verwachte type is
     *
     * Deze method checkt runtime of het gegeven item overeenkomt met
     * het type dat gespecificeerd is bij constructie.
     *
     * Voor OBJECT types:
     * 1. Check of het een object is
     * 2. Check of het een instance is van de verwachte class
     *
     * Voor primitieve types:
     * 1. Gebruik get_debug_type() voor accurate type detectie
     * 2. Normaliseer type namen (int vs integer, float vs double)
     * 3. Vergelijk types
     *
     * @param mixed $item Het te checken item
     * @return bool True als type klopt
     * @throws InvalidTypeException Als type niet overeenkomt
     */
    protected function check(mixed $item): bool
    {
        // Voor objecten: check eerst of het überhaupt een object is, dan de class
        if ($this->type === DataType::OBJECT) {
            if (!is_object($item)) {
                throw InvalidTypeException::typeMismatch($this->type->name, get_debug_type($item));
            }

            if (!($item instanceof $this->class)) {
                throw InvalidTypeException::classMismatch($this->class, get_class($item));
            }

            return true;
        }

        // Voor primitieve types: gebruik get_debug_type() en normaliseer
        $actualType = get_debug_type($item);
        $expectedType = $this->type->value;

        // Normalize type names voor vergelijking
        $normalizedActual = $this->normalizeType($actualType);
        $normalizedExpected = $this->normalizeType($expectedType);

        if ($normalizedActual !== $normalizedExpected) {
            throw InvalidTypeException::typeMismatch($this->type->name, $actualType);
        }

        return true;
    }

    /**
     * Normaliseer type namen voor consistente vergelijking
     *
     * PHP heeft meerdere namen voor sommige types:
     * - integer vs int
     * - double vs float
     * - boolean vs bool
     *
     * Deze functie normaliseert naar de korte versie.
     *
     * @param string $type Het type om te normaliseren
     * @return string Genormaliseerd type (lowercase)
     */
    private function normalizeType(string $type): string
    {
        // get_debug_type() geeft al goede namen, maar voor zekerheid:
        return match (strtolower($type)) {
            'double' => 'float',
            'boolean' => 'bool',
            'integer' => 'int',
            default => strtolower($type)
        };
    }

    /**
     * Haal het toegestane type op
     *
     * @return DataType Het type dat deze datastructuur accepteert
     */
    public function getType(): DataType
    {
        return $this->type;
    }

    /**
     * Haal de verwachte class naam op (voor OBJECT types)
     *
     * @return string|null De class naam, of null als type geen OBJECT is
     */
    public function getClass(): ?string
    {
        return $this->class;
    }
}
