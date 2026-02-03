<?php

namespace Wuppo\ADP\Generics;

/**
 * ArrayList - Type-safe dynamische array implementatie
 *
 * Deze class biedt een type-safe lijst implementatie, vergelijkbaar met
 * C#'s List<T> of Java's ArrayList<T>. Het accepteert alleen elementen
 * van het type dat bij constructie gespecificeerd is.
 *
 * Gebruik:
 * ```php
 * // Integer list
 * $intList = new ArrayList(DataType::INT);
 * $intList->add(5);
 * $intList->add(10);
 *
 * // String list
 * $stringList = new ArrayList(DataType::STRING);
 * $stringList->add("hello");
 *
 * // Object list met class
 * $catList = new ArrayList(DataType::OBJECT, Cat::class);
 * $catList->add(new Cat("Whiskers"));
 * ```
 *
 * @template T
 * @extends WithGeneric
 */
class ArrayList extends WithGeneric
{
    /**
     * Interne array voor opslag van elementen
     *
     * @var array<int, mixed>
     */
    private array $array = [];

    /**
     * Constructor
     *
     * @param DataType $type Het type dat deze lijst accepteert
     * @param string|null $class De verwachte class (verplicht bij DataType::OBJECT)
     * @throws \Exception Als OBJECT type zonder class
     */
    public function __construct(DataType $type, ?string $class = null)
    {
        parent::__construct($type, $class);
    }

    /**
     * Voeg een element toe aan de lijst
     *
     * Het element wordt toegevoegd aan het einde van de lijst.
     * Type checking gebeurt automatisch via de check() method.
     *
     * Time Complexity: O(1) amortized
     *
     * @param mixed $item Het toe te voegen element
     * @return void
     * @throws InvalidTypeException Als het item niet van het juiste type is
     */
    public function add(mixed $item): void
    {
        if ($this->check($item)) {
            $this->array[] = $item;
        }
    }

    /**
     * Converteer de lijst naar een PHP array
     *
     * Returnt een copy van de interne array met alle elementen.
     *
     * Time Complexity: O(1)
     *
     * @return array<int, mixed> Array met alle elementen
     */
    public function toArray(): array
    {
        return $this->array;
    }
}
