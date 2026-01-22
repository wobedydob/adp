<?php

namespace Wuppo\ADP\Graph;

/**
 * Edge - Representeert een edge in de graph
 *
 * Type-onafhankelijk voor vertices
 */
class Edge
{
    /** @var mixed Destination vertex */
    public $destination;

    /** @var float Weight van de edge */
    public float $weight;

    /**
     * Constructor
     *
     * @param mixed $destination Destination vertex
     * @param float $weight Weight (default 1.0)
     */
    public function __construct($destination, float $weight = 1.0)
    {
        $this->destination = $destination;
        $this->weight = $weight;
    }
}
