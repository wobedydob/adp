<?php

namespace Wuppo\ADP\Lists;

/**
 * Interface voor lijst datastructuren
 * Type-onafhankelijk - werkt met elk type data
 */
interface ListInterface
{
    /**
     * Voeg een element toe aan het einde van de lijst
     *
     * @param mixed $element Het toe te voegen element
     * @return void
     */
    public function add($element): void;

    /**
     * Voeg een element toe op een specifieke index
     *
     * @param int $index De index waar het element toegevoegd moet worden
     * @param mixed $element Het toe te voegen element
     * @return void
     * @throws \OutOfRangeException Als de index buiten bereik is
     */
    public function addAt(int $index, $element): void;

    /**
     * Haal een element op van een specifieke index
     *
     * @param int $index De index van het element
     * @return mixed Het element op de gegeven index
     * @throws \OutOfRangeException Als de index buiten bereik is
     */
    public function get(int $index);

    /**
     * Vervang een element op een specifieke index
     *
     * @param int $index De index van het element
     * @param mixed $element Het nieuwe element
     * @return mixed Het oude element
     * @throws \OutOfRangeException Als de index buiten bereik is
     */
    public function set(int $index, $element);

    /**
     * Verwijder een element op een specifieke index
     *
     * @param int $index De index van het element
     * @return mixed Het verwijderde element
     * @throws \OutOfRangeException Als de index buiten bereik is
     */
    public function remove(int $index);

    /**
     * Haal de grootte van de lijst op
     *
     * @return int Het aantal elementen in de lijst
     */
    public function size(): int;

    /**
     * Check of de lijst leeg is
     *
     * @return bool True als de lijst leeg is, anders false
     */
    public function isEmpty(): bool;

    /**
     * Maak de lijst leeg
     *
     * @return void
     */
    public function clear(): void;

    /**
     * Check of een element in de lijst voorkomt
     *
     * @param mixed $element Het te zoeken element
     * @return bool True als het element voorkomt, anders false
     */
    public function contains($element): bool;

    /**
     * Zoek de index van een element
     *
     * @param mixed $element Het te zoeken element
     * @return int De index van het element, of -1 als niet gevonden
     */
    public function indexOf($element): int;
}
