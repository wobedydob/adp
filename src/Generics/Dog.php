<?php

namespace Wuppo\ADP\Generics;

/**
 * Dog - Voorbeeld class voor generics demonstratie
 *
 * Deze simpele class wordt gebruikt om object type checking te demonstreren
 * in de generics implementatie. Toont aan dat een ArrayList<Dog> alleen
 * Dog objecten accepteert, niet Cat of andere classes.
 *
 * Gebruik:
 * ```php
 * $dogList = new ArrayList(DataType::OBJECT, Dog::class);
 * $dogList->add(new Dog("Buddy"));    // ✓ OK
 * $dogList->add(new Cat("Whiskers")); // ✗ InvalidTypeException
 * ```
 */
class Dog
{
    /**
     * Naam van de hond
     *
     * @var string
     */
    private string $name;

    /**
     * Constructor
     *
     * @param string $name De naam van de hond
     */
    public function __construct(string $name)
    {
        $this->name = $name;
    }

    /**
     * Haal de naam van de hond op
     *
     * @return string De naam
     */
    public function getName(): string
    {
        return $this->name;
    }
}
