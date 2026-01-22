<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use Wuppo\ADP\Search\BinarySearchTree;
use Wuppo\ADP\BenchmarkHelper;

echo "=== Binary Search Tree Benchmark ===\n\n";

$sizes = [100, 1000, 5000];

foreach ($sizes as $size) {
    echo "--- Dataset size: $size ---\n\n";

    // Benchmark 1: Insert (random order)
    echo "1. Insert operations (random order):\n";
    benchmarkInsert($size, 'random');
    echo "\n";

    // Benchmark 2: Insert (sorted order - worst case!)
    echo "2. Insert operations (sorted order - degenerate tree):\n";
    if ($size <= 100) {
        benchmarkInsert($size, 'sorted');
    } else {
        echo "  Skipped for size > 100 (would cause stack overflow in recursion)\n";
        echo "  This demonstrates BST worst-case: O(n) with sorted input!\n";
    }
    echo "\n";

    // Benchmark 3: Search operations
    echo "3. Search operations:\n";
    benchmarkSearch($size);
    echo "\n";

    // Benchmark 4: Delete operations
    echo "4. Delete operations:\n";
    benchmarkDelete($size);
    echo "\n";

    // Benchmark 5: Traversals
    echo "5. Inorder traversal (get sorted output):\n";
    benchmarkTraversal($size);
    echo "\n";

    echo str_repeat("-", 70) . "\n\n";
}

echo "=== Performance Analyse ===\n\n";

echo "BINARY SEARCH TREE (BST):\n\n";

echo "BST Property:\n";
echo "  - Voor elke node: left < node < right\n";
echo "  - Inorder traversal geeft gesorteerde volgorde\n";
echo "  - Recursieve datastructuur\n\n";

echo "Time Complexity:\n";
echo "  Balanced Tree (best case):\n";
echo "    - insert:   O(log n) - volg pad van root naar leaf\n";
echo "    - search:   O(log n) - binary search door tree\n";
echo "    - delete:   O(log n) - zoek + verwijder\n";
echo "    - findMin:  O(log n) - ga naar links tot leaf\n";
echo "    - findMax:  O(log n) - ga naar rechts tot leaf\n";
echo "    - traverse: O(n)     - bezoek elke node\n\n";

echo "  Degenerate Tree (worst case - linked list):\n";
echo "    - insert:   O(n) - moet hele lijst doorlopen\n";
echo "    - search:   O(n) - lineaire zoektocht\n";
echo "    - delete:   O(n) - zoek + verwijder\n";
echo "    - findMin:  O(n) - ga naar links tot leaf\n";
echo "    - findMax:  O(n) - ga naar rechts tot leaf\n\n";

echo "Space Complexity:\n";
echo "  - Nodes: O(n)\n";
echo "  - Recursie stack: O(h) waar h = height\n";
echo "    * Balanced: O(log n)\n";
echo "    * Degenerate: O(n)\n\n";

echo "Best Case scenarios:\n";
echo "  - Perfectly balanced tree\n";
echo "  - Height = log n\n";
echo "  - All operations O(log n)\n";
echo "  - Achieved door balanced insert order\n\n";

echo "Worst Case scenarios:\n";
echo "  - Degenerate tree (linked list)\n";
echo "  - Height = n\n";
echo "  - All operations O(n)\n";
echo "  - Caused door sorted/reverse sorted insertion\n\n";

echo "Voordelen van BST:\n";
echo "  + O(log n) operaties in balanced tree\n";
echo "  + Natuurlijke sortering (inorder traversal)\n";
echo "  + Dynamic: efficient insert/delete\n";
echo "  + Range queries mogelijk (findMin, findMax)\n";
echo "  + Geen extra geheugen voor sorting\n";
echo "  + Simpeler dan balanced trees (AVL, Red-Black)\n\n";

echo "Nadelen van BST:\n";
echo "  - Kan unbalanced worden → O(n) worst case\n";
echo "  - Geen guaranteed O(log n) zoals balanced trees\n";
echo "  - Slechter dan hash table voor pure lookup (O(1) vs O(log n))\n";
echo "  - Requires comparator functie\n\n";

echo "Wanneer te gebruiken:\n";
echo "  ✓ Je hebt ordered data nodig\n";
echo "  ✓ Range queries (min, max, range search)\n";
echo "  ✓ Inorder traversal voor sorted output\n";
echo "  ✓ Dynamic dataset (veel insert/delete)\n";
echo "  ✗ Pure lookups zonder order (use hash table)\n";
echo "  ✗ Need guaranteed O(log n) (use AVL/Red-Black tree)\n\n";

echo "BST vs Alternatieven:\n\n";

echo "BST vs Hash Table:\n";
echo "  BST:\n";
echo "    + Ordered data\n";
echo "    + Range queries\n";
echo "    + Sorted traversal\n";
echo "    - O(log n) search vs O(1)\n";
echo "  Hash Table:\n";
echo "    + O(1) lookup\n";
echo "    - No ordering\n";
echo "    - No range queries\n\n";

echo "BST vs AVL Tree:\n";
echo "  BST:\n";
echo "    + Simpeler implementatie\n";
echo "    + Sneller insert (geen rebalancing)\n";
echo "    - Kan degenerate worden\n";
echo "    - No worst-case guarantee\n";
echo "  AVL:\n";
echo "    + Guaranteed O(log n)\n";
echo "    + Always balanced\n";
echo "    - Complexer\n";
echo "    - Slower insert (rebalancing overhead)\n\n";

echo "BST vs Sorted Array:\n";
echo "  BST:\n";
echo "    + O(log n) insert\n";
echo "    + O(log n) delete\n";
echo "    - O(log n) search\n";
echo "  Sorted Array:\n";
echo "    + O(log n) search (binary search)\n";
echo "    - O(n) insert (shifting)\n";
echo "    - O(n) delete (shifting)\n\n";

echo "Performance Hotspots & Optimalisaties:\n\n";

echo "1. Balancing (critical!):\n";
echo "   - Probleem: Degenerate tree bij sorted input\n";
echo "   - Oplossing 1: Random insertion order\n";
echo "   - Oplossing 2: Self-balancing tree (AVL, Red-Black)\n";
echo "   - Oplossing 3: Randomized BST (Treap)\n\n";

echo "2. Recursion vs Iteration:\n";
echo "   - Huidige: Recursieve implementatie (clean code)\n";
echo "   - Alternatief: Iteratieve versie\n";
echo "     + Geen stack overflow risk\n";
echo "     + Mogelijk sneller (geen function call overhead)\n";
echo "     - Minder leesbare code\n\n";

echo "3. Node Storage:\n";
echo "   - Huidige: Object per node\n";
echo "   - Optimalisatie: Array-based storage\n";
echo "     + Betere cache locality\n";
echo "     - Complexer te implementeren\n\n";

echo "4. Delete Optimization:\n";
echo "   - Huidige: Inorder successor voor 2 children\n";
echo "   - Alternatief: Lazy deletion (mark as deleted)\n";
echo "     + O(1) delete\n";
echo "     - Moet periodiek cleanup\n\n";

/**
 * Benchmark insert operaties
 */
function benchmarkInsert(int $size, string $order): void
{
    $data = [];
    if ($order === 'random') {
        $data = BenchmarkHelper::generateRandomData($size, 42);
    } else {
        $data = range(1, $size);
    }

    $results = BenchmarkHelper::measure(function() use ($data) {
        $bst = new BinarySearchTree();
        foreach ($data as $value) {
            $bst->insert($value);
        }
    }, 10);

    $label = $order === 'random' ? 'Random order' : 'Sorted order (worst case)';
    echo "  " . BenchmarkHelper::formatResults($label, $results);

    // Show tree height
    $bst = new BinarySearchTree();
    foreach ($data as $value) {
        $bst->insert($value);
    }
    echo "  Tree height: " . $bst->height() . " (optimal: ~" . (int)log($size, 2) . ")\n";
}

/**
 * Benchmark search operaties
 */
function benchmarkSearch(int $size): void
{
    // Prepareer tree met random data
    $data = BenchmarkHelper::generateRandomData($size, 42);
    $bst = new BinarySearchTree();
    foreach ($data as $value) {
        $bst->insert($value);
    }

    $results = BenchmarkHelper::measure(function() use ($bst, $data) {
        foreach ($data as $value) {
            $bst->search($value);
        }
    }, 10);

    echo "  " . BenchmarkHelper::formatResults("Search $size elements", $results);
}

/**
 * Benchmark delete operaties
 */
function benchmarkDelete(int $size): void
{
    $data = BenchmarkHelper::generateRandomData($size, 42);

    $results = BenchmarkHelper::measure(function() use ($data) {
        $bst = new BinarySearchTree();

        // Insert
        foreach ($data as $value) {
            $bst->insert($value);
        }

        // Delete half
        for ($i = 0; $i < count($data) / 2; $i++) {
            $bst->delete($data[$i]);
        }
    }, 5);

    echo "  " . BenchmarkHelper::formatResults("Delete " . (int)($size/2) . " elements", $results);
}

/**
 * Benchmark traversal
 */
function benchmarkTraversal(int $size): void
{
    // Prepareer tree met random data
    $data = BenchmarkHelper::generateRandomData($size, 42);
    $bst = new BinarySearchTree();
    foreach ($data as $value) {
        $bst->insert($value);
    }

    $results = BenchmarkHelper::measure(function() use ($bst) {
        $bst->inorderTraversal();
    }, 10);

    echo "  " . BenchmarkHelper::formatResults("Inorder traversal", $results);
}
