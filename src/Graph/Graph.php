<?php

namespace Wuppo\ADP\Graph;

use Wuppo\ADP\PriorityQueue\PriorityQueue;

/**
 * Graph implementatie met Adjacency List
 *
 * Een graph bestaande uit vertices (nodes) en edges (connections).
 * Type-onafhankelijk - vertices kunnen elk type zijn.
 *
 * Representatie: Adjacency List
 * - Array met voor elke vertex een lijst van edges
 * - Efficient voor sparse graphs (weinig edges t.o.v. vertices)
 * - Space: O(V + E) waar V = vertices, E = edges
 *
 * Time Complexity (adjacency list):
 * - addVertex:    O(1)
 * - addEdge:      O(1)
 * - getNeighbors: O(1)
 * - hasEdge:      O(degree) - moet edges lijst doorlopen
 *
 * Alternatieven:
 * - Adjacency Matrix: O(V²) space, O(1) edge lookup
 *   + Snel voor dense graphs
 *   - Veel geheugen voor sparse graphs
 *
 * Graph types:
 * - Directed: edges hebben richting (A→B ≠ B→A)
 * - Undirected: edges zijn bidirectioneel (A-B = B-A)
 * - Weighted: edges hebben weights/costs
 */
class Graph
{
    /** @var array Adjacency list: vertex => Edge[] */
    private array $adjacencyList;

    /** @var bool Is graph directed? */
    private bool $directed;

    /** @var int Aantal vertices */
    private int $vertexCount;

    /** @var int Aantal edges */
    private int $edgeCount;

    /**
     * Constructor
     *
     * @param bool $directed True voor directed graph, false voor undirected
     */
    public function __construct(bool $directed = true)
    {
        $this->adjacencyList = [];
        $this->directed = $directed;
        $this->vertexCount = 0;
        $this->edgeCount = 0;
    }

    /**
     * Voeg vertex toe aan graph
     *
     * Time Complexity: O(1)
     *
     * @param mixed $vertex De vertex
     * @return void
     */
    public function addVertex($vertex): void
    {
        $key = $this->vertexKey($vertex);

        if (!isset($this->adjacencyList[$key])) {
            $this->adjacencyList[$key] = [];
            $this->vertexCount++;
        }
    }

    /**
     * Voeg edge toe tussen twee vertices
     *
     * Time Complexity: O(1)
     *
     * Voor undirected graph wordt automatisch ook reverse edge toegevoegd
     *
     * @param mixed $from Source vertex
     * @param mixed $to Destination vertex
     * @param float $weight Weight van de edge (default 1.0)
     * @return void
     */
    public function addEdge($from, $to, float $weight = 1.0): void
    {
        // Zorg dat beide vertices bestaan
        $this->addVertex($from);
        $this->addVertex($to);

        $fromKey = $this->vertexKey($from);
        $toKey = $this->vertexKey($to);

        // Voeg edge toe
        $this->adjacencyList[$fromKey][] = new Edge($to, $weight);
        $this->edgeCount++;

        // Voor undirected graph, voeg ook reverse edge toe
        if (!$this->directed) {
            $this->adjacencyList[$toKey][] = new Edge($from, $weight);
        }
    }

    /**
     * Haal neighbors (adjacent vertices) op voor een vertex
     *
     * Time Complexity: O(1)
     *
     * @param mixed $vertex De vertex
     * @return Edge[] Array van edges
     */
    public function getNeighbors($vertex): array
    {
        $key = $this->vertexKey($vertex);

        if (!isset($this->adjacencyList[$key])) {
            return [];
        }

        return $this->adjacencyList[$key];
    }

    /**
     * Check of een vertex bestaat
     *
     * Time Complexity: O(1)
     *
     * @param mixed $vertex De vertex
     * @return bool True als vertex bestaat
     */
    public function hasVertex($vertex): bool
    {
        $key = $this->vertexKey($vertex);
        return isset($this->adjacencyList[$key]);
    }

    /**
     * Check of een edge bestaat
     *
     * Time Complexity: O(degree) - moet edges lijst doorlopen
     *
     * @param mixed $from Source vertex
     * @param mixed $to Destination vertex
     * @return bool True als edge bestaat
     */
    public function hasEdge($from, $to): bool
    {
        $key = $this->vertexKey($from);

        if (!isset($this->adjacencyList[$key])) {
            return false;
        }

        foreach ($this->adjacencyList[$key] as $edge) {
            if ($this->vertexKey($edge->destination) === $this->vertexKey($to)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Haal alle vertices op
     *
     * Time Complexity: O(V)
     *
     * @return array Array van vertices
     */
    public function getVertices(): array
    {
        $vertices = [];
        foreach (array_keys($this->adjacencyList) as $key) {
            $vertices[] = $this->keyToVertex($key);
        }
        return $vertices;
    }

    /**
     * Haal aantal vertices op
     *
     * Time Complexity: O(1)
     *
     * @return int Aantal vertices
     */
    public function getVertexCount(): int
    {
        return $this->vertexCount;
    }

    /**
     * Haal aantal edges op
     *
     * Time Complexity: O(1)
     *
     * @return int Aantal edges
     */
    public function getEdgeCount(): int
    {
        return $this->edgeCount;
    }

    /**
     * Check of graph directed is
     *
     * @return bool True als directed
     */
    public function isDirected(): bool
    {
        return $this->directed;
    }

    /**
     * Dijkstra's algoritme voor shortest path
     *
     * Vindt kortste pad van source naar alle andere vertices.
     *
     * Time Complexity: O((V + E) log V)
     * - V vertices in priority queue: O(V log V)
     * - E edges relax operations: O(E log V)
     *
     * Space Complexity: O(V) - distances en previous arrays
     *
     * Werking:
     * 1. Start met distance[source] = 0, alle andere = infinity
     * 2. Gebruik priority queue voor vertices op distance
     * 3. Voor elke vertex, relax alle uitgaande edges
     * 4. Update distances als korter pad gevonden
     *
     * Vereisten:
     * - Geen negatieve edge weights (anders gebruik Bellman-Ford)
     * - Werkt met zowel directed als undirected graphs
     *
     * @param mixed $source Source vertex
     * @return array ['distances' => array, 'previous' => array]
     */
    public function dijkstra($source): array
    {
        $sourceKey = $this->vertexKey($source);

        if (!isset($this->adjacencyList[$sourceKey])) {
            return ['distances' => [], 'previous' => []];
        }

        // Initialiseer distances en previous
        $distances = [];
        $previous = [];
        $visited = [];

        foreach ($this->adjacencyList as $key => $edges) {
            $distances[$key] = PHP_FLOAT_MAX;
            $previous[$key] = null;
            $visited[$key] = false;
        }

        $distances[$sourceKey] = 0;

        // Priority queue op basis van distance (min-heap)
        // Gebruik een wrapper array [vertex, distance] om distance mee te geven
        $pq = new PriorityQueue(function($a, $b) {
            // $a en $b zijn nu [vertex, distance] arrays
            $distA = $a[1];
            $distB = $b[1];

            if ($distA < $distB) return -1;
            if ($distA > $distB) return 1;
            return 0;
        });

        $pq->enqueue([$source, 0]);

        while (!$pq->isEmpty()) {
            $item = $pq->dequeue();
            $current = $item[0]; // Extract vertex from [vertex, distance]
            $currentDist = $item[1];
            $currentKey = $this->vertexKey($current);

            // Skip als al bezocht
            if ($visited[$currentKey]) {
                continue;
            }

            // Skip als we een oude distance hebben (vertex was al updated)
            if ($currentDist > $distances[$currentKey]) {
                continue;
            }

            $visited[$currentKey] = true;

            // Relax alle uitgaande edges
            foreach ($this->adjacencyList[$currentKey] as $edge) {
                $neighborKey = $this->vertexKey($edge->destination);

                if ($visited[$neighborKey]) {
                    continue;
                }

                $newDistance = $distances[$currentKey] + $edge->weight;

                // Als korter pad gevonden, update
                if ($newDistance < $distances[$neighborKey]) {
                    $distances[$neighborKey] = $newDistance;
                    $previous[$neighborKey] = $current;
                    $pq->enqueue([$edge->destination, $newDistance]);
                }
            }
        }

        // Converteer keys terug naar vertices voor output
        $vertexDistances = [];
        $vertexPrevious = [];

        foreach ($distances as $key => $distance) {
            $vertex = $this->keyToVertex($key);
            $vertexDistances[$key] = $distance;
            $vertexPrevious[$key] = $previous[$key];
        }

        return [
            'distances' => $vertexDistances,
            'previous' => $vertexPrevious
        ];
    }

    /**
     * Reconstrueer pad van source naar destination via Dijkstra result
     *
     * Time Complexity: O(V) worst case - moet hele pad volgen
     *
     * @param mixed $destination Destination vertex
     * @param array $previous Previous array van dijkstra()
     * @return array|null Pad als array van vertices, of null als geen pad
     */
    public function getPath($destination, array $previous): ?array
    {
        $destKey = $this->vertexKey($destination);

        if (!isset($previous[$destKey])) {
            return null;
        }

        if ($previous[$destKey] === null) {
            return null; // Geen pad
        }

        $path = [];
        $current = $destination;

        while ($current !== null) {
            array_unshift($path, $current);
            $currentKey = $this->vertexKey($current);
            $current = $previous[$currentKey] ?? null;
        }

        return $path;
    }

    /**
     * Converteer vertex naar string key voor array indexing
     *
     * @param mixed $vertex De vertex
     * @return string Key
     */
    private function vertexKey($vertex): string
    {
        if (is_string($vertex) || is_int($vertex)) {
            return (string)$vertex;
        } elseif (is_object($vertex)) {
            return spl_object_hash($vertex);
        } else {
            return serialize($vertex);
        }
    }

    /**
     * Probeer key terug te converteren naar vertex
     * (voor simple types zoals string/int)
     *
     * @param string $key De key
     * @return mixed Vertex
     */
    private function keyToVertex(string $key)
    {
        // Voor nu simpel: return de key zelf
        // In complexe scenario's zou je een mapping bijhouden
        return $key;
    }
}
