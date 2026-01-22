<?php

namespace Wuppo\ADP\HashTable;

/**
 * HashNode - Node voor separate chaining in hash table
 *
 * Bevat een key-value pair en een verwijzing naar de volgende node
 * Type-onafhankelijk - werkt met elk type key en value
 */
class HashNode
{
    /** @var mixed De key */
    public $key;

    /** @var mixed De value */
    public $value;

    /** @var HashNode|null Volgende node in de chain */
    public ?HashNode $next;

    /**
     * Constructor
     *
     * @param mixed $key De key
     * @param mixed $value De value
     * @param HashNode|null $next Volgende node
     */
    public function __construct($key, $value, ?HashNode $next = null)
    {
        $this->key = $key;
        $this->value = $value;
        $this->next = $next;
    }
}
