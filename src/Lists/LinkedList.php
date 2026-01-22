<?php

namespace Wuppo\ADP\Lists;

/**
 * LinkedList - Doubly Linked List implementatie
 *
 * Een lijst gebaseerd op nodes met verwijzingen naar vorige en volgende elementen.
 * Type-onafhankelijk - werkt met elk type data.
 *
 * Time Complexity:
 * - add()         : O(1) (add to tail)
 * - addAt()       : O(n) (need to traverse to index)
 * - get()         : O(n) (need to traverse to index)
 * - set()         : O(n) (need to traverse to index)
 * - remove()      : O(n) (need to traverse to index)
 * - contains()    : O(n) (linear search)
 * - indexOf()     : O(n) (linear search)
 *
 * Space Complexity: O(n) + overhead for node objects
 *
 * Voordelen vs ArrayList:
 * - O(1) insert/delete aan begin/eind (na node gevonden)
 * - Geen resizing nodig
 * - Geen shifting van elementen
 *
 * Nadelen vs ArrayList:
 * - O(n) random access (vs O(1) voor ArrayList)
 * - Meer geheugen per element (node overhead)
 * - Slechtere cache locality
 */
class LinkedList implements ListInterface
{
    /** @var Node|null First node in the list */
    private ?Node $head;

    /** @var Node|null Last node in the list */
    private ?Node $tail;

    /** @var int Number of elements in the list */
    private int $size;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->head = null;
        $this->tail = null;
        $this->size = 0;
    }

    /**
     * {@inheritDoc}
     *
     * Time Complexity: O(1) - add to tail
     * Best case: O(1)
     * Worst case: O(1)
     */
    public function add($element): void
    {
        $oldTail = $this->tail;
        $newNode = new Node($element, null, $oldTail);

        if ($oldTail !== null) {
            $oldTail->next = $newNode;
        }

        $this->tail = $newNode;

        if ($this->head === null) {
            $this->head = $newNode;
        }

        $this->size++;
    }

    /**
     * {@inheritDoc}
     *
     * Time Complexity: O(n) - need to traverse to index
     */
    public function addAt(int $index, $element): void
    {
        if ($index < 0 || $index > $this->size) {
            throw new \OutOfRangeException("Index $index out of range [0, {$this->size}]");
        }

        // Special case: add at beginning
        if ($index === 0) {
            $oldHead = $this->head;
            $newNode = new Node($element, $oldHead, null);
            if ($oldHead !== null) {
                $oldHead->prev = $newNode;
            }
            $this->head = $newNode;
            if ($this->tail === null) {
                $this->tail = $newNode;
            }
            $this->size++;
            return;
        }

        // Special case: add at end
        if ($index === $this->size) {
            $this->add($element);
            return;
        }

        // General case: insert in the middle
        $current = $this->getNode($index);
        $prevNode = $current->prev;
        $newNode = new Node($element, $current, $prevNode);

        if ($prevNode !== null) {
            $prevNode->next = $newNode;
        }
        $current->prev = $newNode;

        $this->size++;
    }

    /**
     * {@inheritDoc}
     *
     * Time Complexity: O(n) - need to traverse to index
     */
    public function get(int $index)
    {
        $this->checkIndex($index);
        return $this->getNode($index)->data;
    }

    /**
     * {@inheritDoc}
     *
     * Time Complexity: O(n) - need to traverse to index
     */
    public function set(int $index, $element)
    {
        $this->checkIndex($index);
        $node = $this->getNode($index);
        $oldValue = $node->data;
        $node->data = $element;
        return $oldValue;
    }

    /**
     * {@inheritDoc}
     *
     * Time Complexity: O(n) - need to traverse to index
     * After finding node: O(1) to remove
     */
    public function remove(int $index)
    {
        $this->checkIndex($index);
        $node = $this->getNode($index);

        // Update previous node
        if ($node->prev !== null) {
            $node->prev->next = $node->next;
        } else {
            $this->head = $node->next;
        }

        // Update next node
        if ($node->next !== null) {
            $node->next->prev = $node->prev;
        } else {
            $this->tail = $node->prev;
        }

        $this->size--;
        return $node->data;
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
        $this->head = null;
        $this->tail = null;
        $this->size = 0;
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
        $current = $this->head;
        $index = 0;

        while ($current !== null) {
            if ($current->data === $element) {
                return $index;
            }
            $current = $current->next;
            $index++;
        }

        return -1;
    }

    /**
     * Get node at specific index
     *
     * Performance optimization: Start from head or tail depending on index
     * - If index < size/2: traverse from head
     * - If index >= size/2: traverse from tail
     *
     * @param int $index The index
     * @return Node The node at the index
     */
    private function getNode(int $index): Node
    {
        // Optimization: choose direction based on index
        if ($index < $this->size / 2) {
            // Traverse from head
            $current = $this->head;
            for ($i = 0; $i < $index; $i++) {
                $current = $current->next;
            }
        } else {
            // Traverse from tail
            $current = $this->tail;
            for ($i = $this->size - 1; $i > $index; $i--) {
                $current = $current->prev;
            }
        }

        return $current;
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
}
