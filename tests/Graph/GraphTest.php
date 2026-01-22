<?php

namespace Wuppo\ADP\Tests\Graph;

use PHPUnit\Framework\TestCase;
use Wuppo\ADP\Graph\Graph;

/**
 * Test suite voor Graph en Dijkstra's algoritme
 *
 * Test correctheid van graph operaties en shortest path
 */
class GraphTest extends TestCase
{
    public function testNewGraphIsEmpty(): void
    {
        $graph = new Graph();

        $this->assertEquals(0, $graph->getVertexCount());
        $this->assertEquals(0, $graph->getEdgeCount());
    }

    public function testAddVertex(): void
    {
        $graph = new Graph();
        $graph->addVertex("A");
        $graph->addVertex("B");

        $this->assertEquals(2, $graph->getVertexCount());
        $this->assertTrue($graph->hasVertex("A"));
        $this->assertTrue($graph->hasVertex("B"));
        $this->assertFalse($graph->hasVertex("C"));
    }

    public function testAddEdgeDirected(): void
    {
        $graph = new Graph(true); // Directed
        $graph->addEdge("A", "B", 5.0);

        $this->assertEquals(2, $graph->getVertexCount());
        $this->assertEquals(1, $graph->getEdgeCount());
        $this->assertTrue($graph->hasEdge("A", "B"));
        $this->assertFalse($graph->hasEdge("B", "A")); // Directed!
    }

    public function testAddEdgeUndirected(): void
    {
        $graph = new Graph(false); // Undirected
        $graph->addEdge("A", "B", 5.0);

        $this->assertEquals(2, $graph->getVertexCount());
        $this->assertEquals(1, $graph->getEdgeCount());
        $this->assertTrue($graph->hasEdge("A", "B"));
        $this->assertTrue($graph->hasEdge("B", "A")); // Undirected!
    }

    public function testGetNeighbors(): void
    {
        $graph = new Graph(true);
        $graph->addEdge("A", "B", 1.0);
        $graph->addEdge("A", "C", 2.0);
        $graph->addEdge("B", "C", 3.0);

        $neighbors = $graph->getNeighbors("A");

        $this->assertCount(2, $neighbors);
        $this->assertEquals("B", $neighbors[0]->destination);
        $this->assertEquals(1.0, $neighbors[0]->weight);
        $this->assertEquals("C", $neighbors[1]->destination);
        $this->assertEquals(2.0, $neighbors[1]->weight);
    }

    public function testGetNeighborsNonExistentVertex(): void
    {
        $graph = new Graph();
        $neighbors = $graph->getNeighbors("Z");

        $this->assertEmpty($neighbors);
    }

    public function testDijkstraSimplePath(): void
    {
        $graph = new Graph(true);

        // A -> B (weight 1)
        // A -> C (weight 4)
        // B -> C (weight 2)
        // C -> D (weight 1)
        $graph->addEdge("A", "B", 1.0);
        $graph->addEdge("A", "C", 4.0);
        $graph->addEdge("B", "C", 2.0);
        $graph->addEdge("C", "D", 1.0);

        $result = $graph->dijkstra("A");
        $distances = $result['distances'];

        // Check distances
        $this->assertEquals(0, $distances["A"]);
        $this->assertEquals(1, $distances["B"]);
        $this->assertEquals(3, $distances["C"]); // Via B: 1 + 2 = 3
        $this->assertEquals(4, $distances["D"]); // Via B-C: 3 + 1 = 4
    }

    public function testDijkstraPath(): void
    {
        $graph = new Graph(true);

        $graph->addEdge("A", "B", 1.0);
        $graph->addEdge("B", "C", 2.0);
        $graph->addEdge("C", "D", 1.0);

        $result = $graph->dijkstra("A");
        $path = $graph->getPath("D", $result['previous']);

        $this->assertEquals(["A", "B", "C", "D"], $path);
    }

    public function testDijkstraShortestPath(): void
    {
        $graph = new Graph(true);

        // Two paths from A to D:
        // A -> B -> D (weight 1 + 1 = 2) [shortest]
        // A -> C -> D (weight 1 + 5 = 6)
        $graph->addEdge("A", "B", 1.0);
        $graph->addEdge("A", "C", 1.0);
        $graph->addEdge("B", "D", 1.0);
        $graph->addEdge("C", "D", 5.0);

        $result = $graph->dijkstra("A");
        $distances = $result['distances'];
        $path = $graph->getPath("D", $result['previous']);

        $this->assertEquals(2.0, $distances["D"]);
        $this->assertEquals(["A", "B", "D"], $path);
    }

    public function testDijkstraDisconnectedGraph(): void
    {
        $graph = new Graph(true);

        $graph->addEdge("A", "B", 1.0);
        $graph->addVertex("C"); // Disconnected

        $result = $graph->dijkstra("A");
        $distances = $result['distances'];

        $this->assertEquals(0, $distances["A"]);
        $this->assertEquals(1, $distances["B"]);
        $this->assertEquals(PHP_FLOAT_MAX, $distances["C"]); // Unreachable
    }

    public function testDijkstraUndirectedGraph(): void
    {
        $graph = new Graph(false); // Undirected

        $graph->addEdge("A", "B", 1.0);
        $graph->addEdge("B", "C", 2.0);

        $result = $graph->dijkstra("C");
        $distances = $result['distances'];

        // Should be able to reach A from C in undirected graph
        $this->assertEquals(0, $distances["C"]);
        $this->assertEquals(2, $distances["B"]);
        $this->assertEquals(3, $distances["A"]);
    }

    public function testDijkstraComplexGraph(): void
    {
        $graph = new Graph(true);

        // More complex graph
        $graph->addEdge("A", "B", 4.0);
        $graph->addEdge("A", "C", 2.0);
        $graph->addEdge("B", "D", 5.0);
        $graph->addEdge("C", "B", 1.0);
        $graph->addEdge("C", "D", 8.0);
        $graph->addEdge("C", "E", 10.0);
        $graph->addEdge("D", "E", 2.0);

        $result = $graph->dijkstra("A");
        $distances = $result['distances'];

        $this->assertEquals(0, $distances["A"]);
        $this->assertEquals(3, $distances["B"]); // Via C: 2 + 1 = 3
        $this->assertEquals(2, $distances["C"]);
        $this->assertEquals(8, $distances["D"]); // Via C->B: 2 + 1 + 5 = 8
        $this->assertEquals(10, $distances["E"]); // Via C->B->D: 8 + 2 = 10
    }

    public function testDijkstraWithCycle(): void
    {
        $graph = new Graph(true);

        // Graph with cycle
        $graph->addEdge("A", "B", 1.0);
        $graph->addEdge("B", "C", 1.0);
        $graph->addEdge("C", "A", 1.0); // Cycle
        $graph->addEdge("B", "D", 1.0);

        $result = $graph->dijkstra("A");
        $distances = $result['distances'];

        // Should still find shortest paths despite cycle
        $this->assertEquals(0, $distances["A"]);
        $this->assertEquals(1, $distances["B"]);
        $this->assertEquals(2, $distances["C"]);
        $this->assertEquals(2, $distances["D"]);
    }

    public function testIntegerVertices(): void
    {
        $graph = new Graph(true);

        $graph->addEdge(1, 2, 1.0);
        $graph->addEdge(2, 3, 2.0);
        $graph->addEdge(3, 4, 1.0);

        $result = $graph->dijkstra(1);
        $distances = $result['distances'];

        $this->assertEquals(0, $distances["1"]);
        $this->assertEquals(1, $distances["2"]);
        $this->assertEquals(3, $distances["3"]);
        $this->assertEquals(4, $distances["4"]);
    }

    public function testGetVertices(): void
    {
        $graph = new Graph();

        $graph->addVertex("A");
        $graph->addVertex("B");
        $graph->addVertex("C");

        $vertices = $graph->getVertices();

        $this->assertCount(3, $vertices);
        $this->assertContains("A", $vertices);
        $this->assertContains("B", $vertices);
        $this->assertContains("C", $vertices);
    }

    public function testIsDirected(): void
    {
        $directedGraph = new Graph(true);
        $undirectedGraph = new Graph(false);

        $this->assertTrue($directedGraph->isDirected());
        $this->assertFalse($undirectedGraph->isDirected());
    }

    public function testLargeGraph(): void
    {
        $graph = new Graph(true);

        // Create chain: 0 -> 1 -> 2 -> ... -> 99
        for ($i = 0; $i < 100; $i++) {
            $graph->addEdge($i, $i + 1, 1.0);
        }

        $result = $graph->dijkstra(0);
        $distances = $result['distances'];

        // Distance to vertex 100 should be 100
        $this->assertEquals(100, $distances["100"]);
    }

    public function testDijkstraNoPath(): void
    {
        $graph = new Graph(true);

        $graph->addEdge("A", "B", 1.0);
        $graph->addVertex("C"); // Isolated

        $result = $graph->dijkstra("A");
        $path = $graph->getPath("C", $result['previous']);

        $this->assertNull($path); // No path to C
    }

    public function testWeightedEdges(): void
    {
        $graph = new Graph(true);

        $graph->addEdge("A", "B", 10.0);
        $graph->addEdge("A", "C", 3.0);
        $graph->addEdge("C", "B", 1.0);

        $result = $graph->dijkstra("A");
        $distances = $result['distances'];

        // Shortest path A->B is via C (3 + 1 = 4), not direct (10)
        $this->assertEquals(4.0, $distances["B"]);
    }

    public function testSingleVertex(): void
    {
        $graph = new Graph();
        $graph->addVertex("A");

        $result = $graph->dijkstra("A");
        $distances = $result['distances'];

        $this->assertEquals(0, $distances["A"]);
    }

    public function testMultipleEdgesSameVertices(): void
    {
        $graph = new Graph(true);

        $graph->addEdge("A", "B", 5.0);
        $graph->addEdge("A", "B", 3.0); // Tweede edge

        $neighbors = $graph->getNeighbors("A");

        // Beide edges worden toegevoegd
        $this->assertCount(2, $neighbors);
    }
}
