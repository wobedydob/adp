<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use Wuppo\ADP\Graph\Graph;
use Wuppo\ADP\BenchmarkHelper;

echo "=== Graph & Dijkstra Benchmark ===\n\n";
echo "Adjacency List implementatie + Dijkstra's shortest path\n\n";

$sizes = [50, 100, 500];

foreach ($sizes as $size) {
    echo "--- Graph size: $size vertices ---\n\n";

    // Benchmark 1: Graph construction
    echo "1. Graph construction:\n";
    benchmarkGraphConstruction($size);
    echo "\n";

    // Benchmark 2: Dijkstra (sparse graph)
    echo "2. Dijkstra on sparse graph (avg degree ~3):\n";
    benchmarkDijkstraSparse($size);
    echo "\n";

    // Benchmark 3: Dijkstra (dense graph)
    echo "3. Dijkstra on dense graph (avg degree ~" . (int)($size/2) . "):\n";
    benchmarkDijkstraDense($size);
    echo "\n";

    // Benchmark 4: Path reconstruction
    echo "4. Path reconstruction:\n";
    benchmarkPathReconstruction($size);
    echo "\n";

    echo str_repeat("-", 70) . "\n\n";
}

echo "=== Performance Analyse ===\n\n";

echo "GRAPH IMPLEMENTATIE:\n\n";

echo "Representatie: Adjacency List\n";
echo "  - Array van vertices → array van edges\n";
echo "  - Space: O(V + E)\n";
echo "  - Efficient voor sparse graphs\n\n";

echo "Time Complexity - Graph operaties:\n";
echo "  - addVertex:    O(1)\n";
echo "  - addEdge:      O(1)\n";
echo "  - getNeighbors: O(1) - return edge array\n";
echo "  - hasEdge:      O(degree) - doorloop edges\n\n";

echo "Adjacency List vs Adjacency Matrix:\n";
echo "  Adjacency List:\n";
echo "    + Space: O(V + E) - efficient voor sparse graphs\n";
echo "    + Fast edge iteration: O(degree)\n";
echo "    - Edge lookup: O(degree)\n";
echo "  Adjacency Matrix:\n";
echo "    + Edge lookup: O(1)\n";
echo "    - Space: O(V²) - wasteful voor sparse graphs\n";
echo "    - Edge iteration: O(V)\n\n";

echo "DIJKSTRA'S ALGORITME:\n\n";

echo "Time Complexity: O((V + E) log V)\n";
echo "  - V vertices processed: O(V log V)\n";
echo "  - E edges relaxed: O(E log V)\n";
echo "  - Using binary heap priority queue\n\n";

echo "Space Complexity: O(V)\n";
echo "  - distances array: O(V)\n";
echo "  - previous array: O(V)\n";
echo "  - priority queue: O(V)\n\n";

echo "Werking Dijkstra:\n";
echo "  1. Initialiseer: distance[source] = 0, rest = infinity\n";
echo "  2. Priority queue op basis van distance\n";
echo "  3. Voor elke vertex:\n";
echo "     a. Dequeue vertex met kleinste distance\n";
echo "     b. Relax alle uitgaande edges\n";
echo "     c. Update distances als korter pad gevonden\n";
echo "  4. Repeat tot queue leeg\n\n";

echo "Best Case scenarios:\n";
echo "  - Sparse graph (E ≈ V): O(V log V)\n";
echo "  - Destination dichtbij source: early termination mogelijk\n";
echo "  - Graph zonder cycles: minder updates\n\n";

echo "Worst Case scenarios:\n";
echo "  - Dense graph (E ≈ V²): O(V² log V)\n";
echo "  - Destination ver van source: moet hele graph doorlopen\n";
echo "  - Veel gelijke weights: veel priority queue updates\n\n";

echo "Vereisten Dijkstra:\n";
echo "  ✓ Geen negatieve edge weights\n";
echo "  ✓ Werkt met directed en undirected graphs\n";
echo "  ✓ Vindt shortest path van source naar alle vertices\n";
echo "  ✗ Negatieve weights? Gebruik Bellman-Ford\n";
echo "  ✗ All-pairs shortest path? Gebruik Floyd-Warshall\n\n";

echo "Dijkstra vs Alternatieven:\n\n";

echo "Dijkstra vs Bellman-Ford:\n";
echo "  Dijkstra:\n";
echo "    + Sneller: O((V+E) log V)\n";
echo "    + Gebruikt priority queue\n";
echo "    - Geen negatieve weights\n";
echo "  Bellman-Ford:\n";
echo "    + Werkt met negatieve weights\n";
echo "    + Detecteert negative cycles\n";
echo "    - Trager: O(VE)\n\n";

echo "Dijkstra vs A* (A-star):\n";
echo "  Dijkstra:\n";
echo "    + Vindt shortest path naar alle vertices\n";
echo "    + Geen heuristic nodig\n";
echo "    - Kan langzamer zijn voor single target\n";
echo "  A*:\n";
echo "    + Sneller voor single target (met goede heuristic)\n";
echo "    + Guided search\n";
echo "    - Requires heuristic functie\n\n";

echo "Dijkstra vs BFS (onweighted):\n";
echo "  Voor unweighted graphs (alle weights = 1):\n";
echo "    - BFS is sneller: O(V + E) vs O((V+E) log V)\n";
echo "    - BFS simpeler, geen priority queue\n";
echo "  Voor weighted graphs:\n";
echo "    - Dijkstra is nodig voor correct shortest path\n\n";

echo "Performance Hotspots & Optimalisaties:\n\n";

echo "1. Priority Queue (critical!):\n";
echo "   - Huidige: Binary Heap - O(log V) operations\n";
echo "   - Optimalisatie 1: Fibonacci Heap\n";
echo "     + O(1) amortized decrease-key\n";
echo "     + Theoretisch O((V + E) + V log V)\n";
echo "     - Complex, praktisch niet altijd sneller\n";
echo "   - Optimalisatie 2: Dial's algoritme (integer weights)\n";
echo "     + O(E + WV) waar W = max weight\n";
echo "     + Goed voor kleine integer weights\n\n";

echo "2. Early Termination:\n";
echo "   - Stop zodra destination bereikt\n";
echo "   - Vooral nuttig voor single-target queries\n";
echo "   - Bespaart processing van irrelevante vertices\n\n";

echo "3. Bidirectional Search:\n";
echo "   - Zoek vanuit source én destination\n";
echo "   - Stop wanneer searches elkaar ontmoeten\n";
echo "   - Kan aanzienlijk sneller zijn\n\n";

echo "4. Graph Representation:\n";
echo "   - Huidige: Adjacency List (goed voor sparse)\n";
echo "   - Voor dense graphs: overweeg Adjacency Matrix\n";
echo "   - Trade-off tussen space en edge lookup speed\n\n";

echo "Use Cases Dijkstra:\n";
echo "  ✓ GPS navigatie (shortest route)\n";
echo "  ✓ Network routing (OSPF protocol)\n";
echo "  ✓ Game pathfinding (met A* heuristic)\n";
echo "  ✓ Social networks (degrees of separation)\n";
echo "  ✓ Flight connections (cheapest route)\n\n";

/**
 * Benchmark graph constructie
 */
function benchmarkGraphConstruction(int $size): void
{
    $results = BenchmarkHelper::measure(function() use ($size) {
        $graph = new Graph(true);

        // Create chain graph
        for ($i = 0; $i < $size; $i++) {
            $graph->addEdge($i, $i + 1, 1.0);
        }
    }, 10);

    echo "  " . BenchmarkHelper::formatResults("Build graph ($size vertices, $size edges)", $results);
}

/**
 * Benchmark Dijkstra op sparse graph
 */
function benchmarkDijkstraSparse(int $size): void
{
    // Sparse graph: elke vertex heeft ~3 uitgaande edges
    $graph = new Graph(true);

    for ($i = 0; $i < $size; $i++) {
        // Add edges to create sparse graph
        if ($i + 1 < $size) {
            $graph->addEdge($i, $i + 1, mt_rand(1, 10));
        }
        if ($i + 2 < $size) {
            $graph->addEdge($i, $i + 2, mt_rand(1, 10));
        }
        if ($i % 10 === 0 && $i + 10 < $size) {
            $graph->addEdge($i, $i + 10, mt_rand(5, 15));
        }
    }

    $edgeCount = $graph->getEdgeCount();

    $results = BenchmarkHelper::measure(function() use ($graph) {
        $graph->dijkstra(0);
    }, 10);

    echo "  " . BenchmarkHelper::formatResults("Dijkstra ($size vertices, $edgeCount edges)", $results);
}

/**
 * Benchmark Dijkstra op dense graph
 */
function benchmarkDijkstraDense(int $size): void
{
    // Dense graph: elke vertex connected naar ~50% van andere vertices
    $graph = new Graph(true);

    mt_srand(42);
    for ($i = 0; $i < $size; $i++) {
        // Connect to roughly half of all vertices
        for ($j = 0; $j < $size; $j++) {
            if ($i !== $j && mt_rand(0, 1) === 0) {
                $graph->addEdge($i, $j, mt_rand(1, 10));
            }
        }
    }

    $edgeCount = $graph->getEdgeCount();

    // Voor grote dense graphs alleen enkele runs
    $iterations = $size < 100 ? 10 : 3;

    $results = BenchmarkHelper::measure(function() use ($graph) {
        $graph->dijkstra(0);
    }, $iterations);

    echo "  " . BenchmarkHelper::formatResults("Dijkstra ($size vertices, $edgeCount edges)", $results);
}

/**
 * Benchmark path reconstructie
 */
function benchmarkPathReconstruction(int $size): void
{
    // Create chain graph
    $graph = new Graph(true);
    for ($i = 0; $i < $size; $i++) {
        $graph->addEdge($i, $i + 1, 1.0);
    }

    $result = $graph->dijkstra(0);

    $results = BenchmarkHelper::measure(function() use ($graph, $result, $size) {
        $graph->getPath($size, $result['previous']);
    }, 100);

    echo "  " . BenchmarkHelper::formatResults("Reconstruct path (length $size)", $results);
}
