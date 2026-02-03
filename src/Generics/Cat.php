<?php

namespace Wuppo\ADP\Generics;

/**
 * Cat - Voorbeeld class voor generics demonstratie
 *
 * Deze simpele class wordt gebruikt om object type checking te demonstreren
 * in de generics implementatie. Toont aan dat een ArrayList<Cat> alleen
 * Cat objecten accepteert, niet Dog of andere classes.
 *
 * Gebruik:
 * ```php
 * $catList = new ArrayList(DataType::OBJECT, Cat::class);
 * $catList->add(new Cat("Whiskers"));  // ✓ OK
 * $catList->add(new Dog("Buddy"));     // ✗ InvalidTypeException
 * ```
 */
class Cat
{
    /**
     * Naam van de kat
     *
     * @var string
     */
    private string $name;

    /**
     * Constructor
     *
     * @param string $name De naam van de kat
     */
    public function __construct(string $name)
    {
        $this->name = $name;
    }

    /**
     * Haal de naam van de kat op
     *
     * @return string De naam
     */
    public function getName(): string
    {
        return $this->name;
    }
}
