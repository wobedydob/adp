<?php

namespace Wuppo\ADP\PriorityQueue;

/**
 * Priority Queue implementatie met Binary Min-Heap
 *
 * Een priority queue waarbij elementen met de hoogste prioriteit (laagste waarde)
 * als eerste verwerkt worden. Geïmplementeerd met een binary min-heap.
 *
 * Type-onafhankelijk - werkt met elk type data via comparator.
 *
 * Time Complexity:
 * - enqueue (insert)  : O(log n) - bubble up
 * - dequeue (extract) : O(log n) - bubble down
 * - peek             : O(1) - bekijk top element
 * - size             : O(1)
 * - isEmpty          : O(1)
 *
 * Space Complexity: O(n)
 *
 * Binary Heap eigenschappen:
 * - Complete binary tree (alle levels vol behalve mogelijk het laatste)
 * - Min-heap property: parent <= children (voor min-heap)
 * - Array-based implementatie voor goede cache locality
 * - Parent van index i: (i-1)/2
 * - Left child van i: 2*i + 1
 * - Right child van i: 2*i + 2
 *
 * Waarom Binary Heap voor Priority Queue:
 * - O(log n) insert en extract (efficient)
 * - O(1) peek (snel hoogste prioriteit zien)
 * - Array-based (goede cache locality vs pointer-based)
 * - Simpel te implementeren
 * - Balancering automatisch (complete binary tree)
 *
 * Alternatieven overwogen:
 * - Sorted array: O(n) insert, O(1) extract - te traag voor insert
 * - Unsorted array: O(1) insert, O(n) extract - te traag voor extract
 * - Binomial heap: Complexer, vergelijkbare performance
 * - Fibonacci heap: Complexer, amortized O(1) insert maar praktisch niet beter
 */
class PriorityQueue
{
    /** @var array Heap storage (array-based binary tree) */
    private array $heap;

    /** @var int Number of elements */
    private int $size;

    /** @var callable Comparator functie voor prioriteit */
    private $comparator;

    /**
     * Constructor
     *
     * @param callable|null $comparator Comparator functie (a, b) -> int
     *                                  Return < 0 als a hogere prioriteit heeft dan b
     *                                  Return 0 als a en b gelijke prioriteit hebben
     *                                  Return > 0 als a lagere prioriteit heeft dan b
     *                                  Default: min-heap (kleinste waarde = hoogste prioriteit)
     */
    public function __construct(?callable $comparator = null)
    {
        $this->heap = [];
        $this->size = 0;

        // Default comparator: min-heap (kleinste eerst)
        if ($comparator === null) {
            $comparator = function ($a, $b) {
                if ($a < $b) return -1;
                if ($a > $b) return 1;
                return 0;
            };
        }

        $this->comparator = $comparator;
    }

    /**
     * Voeg element toe aan de priority queue
     *
     * Time Complexity: O(log n)
     * - Voeg toe aan einde: O(1)
     * - Bubble up: O(log n) in worst case
     *
     * Best case: O(1) - element heeft laagste prioriteit
     * Worst case: O(log n) - element heeft hoogste prioriteit
     *
     * @param mixed $element Het toe te voegen element
     * @return void
     */
    public function enqueue($element): void
    {
        // Voeg element toe aan einde van heap
        $this->heap[$this->size] = $element;
        $this->size++;

        // Bubble up om heap property te herstellen
        $this->bubbleUp($this->size - 1);
    }

    /**
     * Haal element met hoogste prioriteit uit de queue
     *
     * Time Complexity: O(log n)
     * - Swap root met laatste: O(1)
     * - Bubble down: O(log n) in worst case
     *
     * @return mixed Het element met hoogste prioriteit
     * @throws \RuntimeException Als queue leeg is
     */
    public function dequeue()
    {
        if ($this->isEmpty()) {
            throw new \RuntimeException("Cannot dequeue from empty priority queue");
        }

        $root = $this->heap[0];

        // Verplaats laatste element naar root
        $this->size--;
        if ($this->size > 0) {
            $this->heap[0] = $this->heap[$this->size];
            unset($this->heap[$this->size]);

            // Bubble down om heap property te herstellen
            $this->bubbleDown(0);
        } else {
            unset($this->heap[0]);
        }

        return $root;
    }

    /**
     * Bekijk element met hoogste prioriteit zonder het te verwijderen
     *
     * Time Complexity: O(1)
     *
     * @return mixed Het element met hoogste prioriteit
     * @throws \RuntimeException Als queue leeg is
     */
    public function peek()
    {
        if ($this->isEmpty()) {
            throw new \RuntimeException("Cannot peek empty priority queue");
        }

        return $this->heap[0];
    }

    /**
     * Check of queue leeg is
     *
     * Time Complexity: O(1)
     *
     * @return bool True als leeg
     */
    public function isEmpty(): bool
    {
        return $this->size === 0;
    }

    /**
     * Haal aantal elementen op
     *
     * Time Complexity: O(1)
     *
     * @return int Aantal elementen
     */
    public function size(): int
    {
        return $this->size;
    }

    /**
     * Maak de queue leeg
     *
     * Time Complexity: O(1)
     *
     * @return void
     */
    public function clear(): void
    {
        $this->heap = [];
        $this->size = 0;
    }

    /**
     * Bubble up: verplaats element omhoog totdat heap property hersteld is
     *
     * Dit is een performance hotspot bij enqueue.
     * Mogelijke optimalisaties:
     * - Path compression (cache parent indices)
     * - Iteratief vs recursief (huidige implementatie is iteratief)
     *
     * @param int $index Index van element om omhoog te bubblenen
     * @return void
     */
    private function bubbleUp(int $index): void
    {
        while ($index > 0) {
            $parentIndex = (int)(($index - 1) / 2);

            // Als element hogere prioriteit heeft dan parent, swap
            if (($this->comparator)($this->heap[$index], $this->heap[$parentIndex]) < 0) {
                $this->swap($index, $parentIndex);
                $index = $parentIndex;
            } else {
                break;
            }
        }
    }

    /**
     * Bubble down: verplaats element omlaag totdat heap property hersteld is
     *
     * Dit is een performance hotspot bij dequeue.
     * Mogelijke optimalisaties:
     * - Precompute children indices
     * - Early termination bij leaf nodes
     *
     * @param int $index Index van element om omlaag te bubblen
     * @return void
     */
    private function bubbleDown(int $index): void
    {
        while (true) {
            $leftChild = 2 * $index + 1;
            $rightChild = 2 * $index + 2;
            $highest = $index;

            // Vind child met hoogste prioriteit
            if ($leftChild < $this->size &&
                ($this->comparator)($this->heap[$leftChild], $this->heap[$highest]) < 0) {
                $highest = $leftChild;
            }

            if ($rightChild < $this->size &&
                ($this->comparator)($this->heap[$rightChild], $this->heap[$highest]) < 0) {
                $highest = $rightChild;
            }

            // Als current element niet hoogste prioriteit heeft, swap met hoogste child
            if ($highest !== $index) {
                $this->swap($index, $highest);
                $index = $highest;
            } else {
                break;
            }
        }
    }

    /**
     * Swap twee elementen in de heap
     *
     * @param int $i Eerste index
     * @param int $j Tweede index
     * @return void
     */
    private function swap(int $i, int $j): void
    {
        $temp = $this->heap[$i];
        $this->heap[$i] = $this->heap[$j];
        $this->heap[$j] = $temp;
    }

    /**
     * Debug: converteer heap naar array (voor testing)
     *
     * @return array De heap als array
     */
    public function toArray(): array
    {
        return array_values(array_slice($this->heap, 0, $this->size));
    }
}
