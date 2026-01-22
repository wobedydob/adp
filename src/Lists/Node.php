<?php

namespace Wuppo\ADP\Lists;

/**
 * Node class for LinkedList
 * Type-onafhankelijk - werkt met elk type data
 */
class Node
{
    /** @var mixed The data stored in this node */
    public $data;

    /** @var Node|null Reference to the next node */
    public ?Node $next;

    /** @var Node|null Reference to the previous node */
    public ?Node $prev;

    /**
     * Constructor
     *
     * @param mixed $data The data to store
     * @param Node|null $next Next node
     * @param Node|null $prev Previous node
     */
    public function __construct($data, ?Node $next = null, ?Node $prev = null)
    {
        $this->data = $data;
        $this->next = $next;
        $this->prev = $prev;
    }
}
