<?php

namespace Wuppo\ADP\Lists;

/**
 * ArrayList - Dynamic array implementatie
 *
 * Een lijst gebaseerd op een array die automatisch groeit wanneer nodig.
 * Type-onafhankelijk - werkt met elk type data.
 *
 * Time Complexity:
 * - add()         : O(1) amortized (O(n) when resizing)
 * - addAt()       : O(n) (shifting elements)
 * - get()         : O(1) (direct array access)
 * - set()         : O(1) (direct array access)
 * - remove()      : O(n) (shifting elements)
 * - contains()    : O(n) (linear search)
 * - indexOf()     : O(n) (linear search)
 *
 * Space Complexity: O(n)
 */
class ArrayList implements ListInterface
{
    /** @var array Internal array storage */
    private array $elements;

    /** @var int Number of elements in the list */
    private int $size;

    /** @var int Current capacity of the internal array */
    private int $capacity;

    /** @var int Initial capacity */
    private const DEFAULT_CAPACITY = 10;

    /** @var float Growth factor when resizing */
    private const GROWTH_FACTOR = 2.0;

    /**
     * Constructor
     *
     * @param int $initialCapacity Initial capacity of the list
     */
    public function __construct(int $initialCapacity = self::DEFAULT_CAPACITY)
    {
        $this->capacity = max($initialCapacity, 1);
        $this->elements = array_fill(0, $this->capacity, null);
        $this->size = 0;
    }

    /**
     * {@inheritDoc}
     *
     * Best case: O(1) - when there's capacity
     * Worst case: O(n) - when resizing is needed
     */
    public function add($element): void
    {
        $this->ensureCapacity($this->size + 1);
        $this->elements[$this->size] = $element;
        $this->size++;
    }

    /**
     * {@inheritDoc}
     *
     * Time Complexity: O(n) - need to shift elements
     */
    public function addAt(int $index, $element): void
    {
        if ($index < 0 || $index > $this->size) {
            throw new \OutOfRangeException("Index $index out of range [0, {$this->size}]");
        }

        $this->ensureCapacity($this->size + 1);

        // Shift elements to the right
        for ($i = $this->size; $i > $index; $i--) {
            $this->elements[$i] = $this->elements[$i - 1];
        }

        $this->elements[$index] = $element;
        $this->size++;
    }

    /**
     * {@inheritDoc}
     *
     * Time Complexity: O(1) - direct array access
     */
    public function get(int $index)
    {
        $this->checkIndex($index);
        return $this->elements[$index];
    }

    /**
     * {@inheritDoc}
     *
     * Time Complexity: O(1) - direct array access
     */
    public function set(int $index, $element)
    {
        $this->checkIndex($index);
        $oldValue = $this->elements[$index];
        $this->elements[$index] = $element;
        return $oldValue;
    }

    /**
     * {@inheritDoc}
     *
     * Time Complexity: O(n) - need to shift elements
     */
    public function remove(int $index)
    {
        $this->checkIndex($index);
        $removedElement = $this->elements[$index];

        // Shift elements to the left
        for ($i = $index; $i < $this->size - 1; $i++) {
            $this->elements[$i] = $this->elements[$i + 1];
        }

        $this->size--;
        $this->elements[$this->size] = null; // Clear reference

        return $removedElement;
    }

    /**
     * {@inheritDoc}
     *
     * Time Complexity: O(1)
     */
    public function size(): int
    {
        return $this->size;
    }

    /**
     * {@inheritDoc}
     *
     * Time Complexity: O(1)
     */
    public function isEmpty(): bool
    {
        return $this->size === 0;
    }

    /**
     * {@inheritDoc}
     *
     * Time Complexity: O(1)
     */
    public function clear(): void
    {
        $this->elements = array_fill(0, self::DEFAULT_CAPACITY, null);
        $this->size = 0;
        $this->capacity = self::DEFAULT_CAPACITY;
    }

    /**
     * {@inheritDoc}
     *
     * Time Complexity: O(n) - linear search
     */
    public function contains($element): bool
    {
        return $this->indexOf($element) !== -1;
    }

    /**
     * {@inheritDoc}
     *
     * Time Complexity: O(n) - linear search
     */
    public function indexOf($element): int
    {
        for ($i = 0; $i < $this->size; $i++) {
            if ($this->elements[$i] === $element) {
                return $i;
            }
        }
        return -1;
    }

    /**
     * Ensure the internal array has enough capacity
     * Grows the array if needed
     *
     * @param int $minCapacity Minimum required capacity
     * @return void
     */
    private function ensureCapacity(int $minCapacity): void
    {
        if ($minCapacity > $this->capacity) {
            $this->grow($minCapacity);
        }
    }

    /**
     * Grow the internal array
     *
     * Performance hotspot: This is waar optimalisatie mogelijk is
     * - Huidige implementatie: verdubbelt de capaciteit (GROWTH_FACTOR = 2.0)
     * - Alternatief: 1.5x groei gebruikt minder geheugen maar vaker resizing
     *
     * @param int $minCapacity Minimum required capacity
     * @return void
     */
    private function grow(int $minCapacity): void
    {
        $newCapacity = (int)($this->capacity * self::GROWTH_FACTOR);
        if ($newCapacity < $minCapacity) {
            $newCapacity = $minCapacity;
        }

        $newElements = array_fill(0, $newCapacity, null);

        // Copy existing elements
        for ($i = 0; $i < $this->size; $i++) {
            $newElements[$i] = $this->elements[$i];
        }

        $this->elements = $newElements;
        $this->capacity = $newCapacity;
    }

    /**
     * Check if index is valid
     *
     * @param int $index The index to check
     * @throws \OutOfRangeException If index is out of range
     */
    private function checkIndex(int $index): void
    {
        if ($index < 0 || $index >= $this->size) {
            throw new \OutOfRangeException("Index $index out of range [0, " . ($this->size - 1) . "]");
        }
    }

    /**
     * Get current capacity (for testing/debugging)
     *
     * @return int Current capacity
     */
    public function getCapacity(): int
    {
        return $this->capacity;
    }
}
