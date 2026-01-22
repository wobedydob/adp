<?php

namespace Wuppo\ADP\Search;

/**
 * BSTNode - Node voor Binary Search Tree
 *
 * Type-onafhankelijk - werkt met elk type data via comparator
 */
class BSTNode
{
    /** @var mixed De data/waarde van deze node */
    public $data;

    /** @var BSTNode|null Left child (kleinere waarden) */
    public ?BSTNode $left;

    /** @var BSTNode|null Right child (grotere waarden) */
    public ?BSTNode $right;

    /**
     * Constructor
     *
     * @param mixed $data De data voor deze node
     * @param BSTNode|null $left Left child
     * @param BSTNode|null $right Right child
     */
    public function __construct($data, ?BSTNode $left = null, ?BSTNode $right = null)
    {
        $this->data = $data;
        $this->left = $left;
        $this->right = $right;
    }
}
